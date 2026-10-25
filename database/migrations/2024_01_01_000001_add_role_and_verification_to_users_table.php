<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['resident', 'junk_shop', 'school_ngo', 'admin'])
                ->default('resident')
                ->after('email');
            $table->string('location')->nullable()->after('role');
            $table->boolean('is_verified')->default(false)->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'location', 'is_verified']);
        });
    }
};
