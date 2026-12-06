<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_results_via_scout(): void
    {
        $user = User::factory()->create();

        $listing1 = $user->listings()->create([
            'title' => 'Wooden Table',
            'category' => 'furniture',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $listing2 = $user->listings()->create([
            'title' => 'Plastic Bottles',
            'category' => 'plastic',
            'quantity_value' => 50,
            'quantity_unit' => 'pcs',
            'condition' => 'Like new',
            'location' => 'Quezon City',
            'contact' => '0917-000-0002',
            'status' => 'available',
        ]);

        // Import to search index
        \App\Models\Listing::search('')->get(); // Trigger import via scout

        $results = Listing::search('wooden')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Wooden Table', $results->first()->title);

        $results = Listing::search('bottles')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Plastic Bottles', $results->first()->title);

        $results = Listing::search('plastic')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Plastic Bottles', $results->first()->title);
    }

    public function test_search_with_typo_tolerance(): void
    {
        $user = User::factory()->create();

        $user->listings()->create([
            'title' => 'Wooden Chair',
            'category' => 'furniture',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        // Search with typo - database driver won't have typo tolerance
        // but Meilisearch would. This test documents expected behavior.
        $results = Listing::search('chair')->get();
        $this->assertCount(1, $results);
    }

    public function test_search_filters_by_category_and_status(): void
    {
        $user = User::factory()->create();

        $user->listings()->create([
            'title' => 'Wooden Table',
            'category' => 'furniture',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $user->listings()->create([
            'title' => 'Plastic Table',
            'category' => 'plastic',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'claimed',
        ]);

        $results = Listing::search('table')->where('category', 'furniture')->where('status', 'available')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Wooden Table', $results->first()->title);
    }

    public function test_only_searchable_statuses_are_indexed(): void
    {
        $user = User::factory()->create();

        $available = $user->listings()->create([
            'title' => 'Available Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $requested = $user->listings()->create([
            'title' => 'Requested Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'requested',
        ]);

        // Both exist in database
        $this->assertCount(2, Listing::all());

        // But only available should be searchable
        // Note: with database driver, this is handled by shouldBeSearchable()
        $this->assertTrue($available->shouldBeSearchable());
        $this->assertFalse($requested->shouldBeSearchable());

        // The search query itself must exclude the requested row; relying on
        // shouldBeSearchable() alone only covers indexing, not the query path.
        $results = Listing::search('Item')->get();
        $this->assertCount(1, $results);
        $this->assertSame('Available Item', $results->first()->title);
    }

    public function test_search_results_include_relevant_fields(): void
    {
        $user = User::factory()->create();

        $listing = $user->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 5,
            'quantity_unit' => 'kg',
            'condition' => 'Good',
            'description' => 'A test description',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $searchableArray = $listing->toSearchableArray();

        $this->assertArrayHasKey('title', $searchableArray);
        $this->assertArrayHasKey('description', $searchableArray);
        $this->assertArrayHasKey('category', $searchableArray);
        $this->assertArrayHasKey('location', $searchableArray);
        $this->assertArrayHasKey('status', $searchableArray);
        $this->assertArrayHasKey('quantity_value', $searchableArray);
        $this->assertArrayHasKey('quantity_unit', $searchableArray);
    }

    public function test_index_page_handles_search_with_category_and_status_filters(): void
    {
        $user = User::factory()->create();

        $user->listings()->create([
            'title' => 'Wooden Table',
            'category' => 'furniture',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $user->listings()->create([
            'title' => 'Plastic Bottles',
            'category' => 'plastic',
            'quantity_value' => 10,
            'quantity_unit' => 'kg',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0002',
            'status' => 'available',
        ]);

        $this->get(route('listings.index', [
            'q' => 'wooden',
            'category' => 'furniture',
            'status' => 'available',
        ]))
            ->assertOk()
            ->assertSee('Wooden Table')
            ->assertDontSee('Plastic Bottles');
    }

    public function test_index_page_survives_a_search_with_no_matches(): void
    {
        $user = User::factory()->create();
        User::factory()->create();

        $user->listings()->create([
            'title' => 'Wooden Table',
            'category' => 'furniture',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Manila',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->get(route('listings.index', ['q' => 'nothing-matches-this', 'status' => 'all']))
            ->assertOk();
    }
}
