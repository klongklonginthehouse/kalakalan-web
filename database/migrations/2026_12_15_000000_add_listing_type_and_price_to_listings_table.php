<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            // A listing is either a free donation or something for sale. The
            // default keeps every existing row a donation, so the board keeps
            // working the moment this migration runs.
            $table->string('listing_type', 20)->default('donation')->after('title');
            $table->decimal('price', 10, 2)->nullable()->after('listing_type');

            // The board filters on type and status together.
            $table->index(['listing_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex(['listing_type', 'status']);
            $table->dropColumn(['listing_type', 'price']);
        });
    }
};
