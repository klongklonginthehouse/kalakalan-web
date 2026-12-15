<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // No hard-coded credentials: set SEED_PASSWORD to reuse a known one,
        // otherwise a fresh random password is generated and printed once.
        $password = env('SEED_PASSWORD') ?: Str::password(20);
        $hashed = Hash::make($password);

        $this->command?->warn("Seeded demo accounts share this password: {$password}");

        $admin = User::firstOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'jave@gmail.com')],
            ['name' => 'Barangay Admin', 'password' => $hashed, 'role' => 'admin', 'location' => 'Barangay Hall', 'is_verified' => true, 'email_verified_at' => now()]
        );

        $nena = User::firstOrCreate(
            ['email' => 'nena@example.com'],
            ['name' => 'Ate Nena', 'password' => $hashed, 'role' => 'resident', 'location' => 'Purok 4', 'is_verified' => true, 'email_verified_at' => now()]
        );
        if (! $nena->hasVerifiedEmail()) {
            $nena->markEmailAsVerified();
        }

        $junkshop = User::firstOrCreate(
            ['email' => 'junkshop@example.com'],
            ['name' => "Mang Ramon's Junk Shop", 'password' => $hashed, 'role' => 'junk_shop', 'location' => 'Poblacion', 'is_verified' => true, 'email_verified_at' => now()]
        );

        $school = User::firstOrCreate(
            ['email' => 'school@example.com'],
            ['name' => 'San Isidro Elementary School', 'password' => $hashed, 'role' => 'school_ngo', 'location' => 'Poblacion', 'is_verified' => true, 'email_verified_at' => now()]
        );

        $listings = [
            [
                'user_id' => $nena->id,
                'title' => 'Flattened cardboard boxes',
                'listing_type' => 'sale',
                'price' => 120,
                'category' => 'paper',
                'quantity_value' => 15,
                'quantity_unit' => 'kg',
                'condition' => 'Good',
                'description' => 'From moving house, mostly appliance and grocery boxes, dry and flattened.',
                'location' => 'Purok 4, near the covered court',
                'contact' => '0917 000 0001',
                'status' => 'available',
            ],
            [
                'user_id' => $nena->id,
                'title' => 'Wooden dining table, seats 4',
                'listing_type' => 'donation',
                'price' => null,
                'category' => 'furniture',
                'quantity_value' => 1,
                'quantity_unit' => 'pcs',
                'condition' => 'Fair / worn',
                'description' => 'One wobbly leg but otherwise solid. Free to whoever can pick it up.',
                'location' => 'Purok 4, near the covered court',
                'contact' => '0917 000 0001',
                'status' => 'claimed',
                'claimed_by' => $junkshop->id,
                'claimed_at' => now()->subDay(),
                'scheduled_pickup_at' => now()->addDay(),
            ],
            [
                'user_id' => $school->id,
                'title' => 'Used textbooks, elementary grade',
                'listing_type' => 'donation',
                'price' => null,
                'category' => 'books',
                'quantity_value' => 3,
                'quantity_unit' => 'box',
                'condition' => 'Good',
                'description' => 'Assorted grade 3 to 4 textbooks, some workbooks already filled in.',
                'location' => 'Poblacion, near the market',
                'contact' => 'Facebook: San Isidro Elementary',
                'status' => 'available',
            ],
            [
                'user_id' => $nena->id,
                'title' => 'Sorted plastic bottles',
                'listing_type' => 'sale',
                'price' => 160,
                'category' => 'plastic',
                'quantity_value' => 8,
                'quantity_unit' => 'kg',
                'condition' => 'Good',
                'description' => 'Rinsed PET bottles, caps removed.',
                'location' => 'Purok 4, near the covered court',
                'contact' => '0917 000 0001',
                'status' => 'completed',
                'claimed_by' => $junkshop->id,
                'claimed_at' => now()->subDays(5),
                'scheduled_pickup_at' => now()->subDays(4),
                'completed_at' => now()->subDays(4),
            ],
        ];

        foreach ($listings as $data) {
            Listing::firstOrCreate(
                ['user_id' => $data['user_id'], 'title' => $data['title']],
                $data
            );
        }
    }
}
