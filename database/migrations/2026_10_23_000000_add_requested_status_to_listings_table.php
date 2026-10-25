<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The enum check constraint cannot be altered in place on SQLite; rebuilding
        // the column as a plain string lets "requested" (pending poster approval) in.
        Schema::table('listings', function (Blueprint $table) {
            $table->string('status')->default('available')->change();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->string('status')->default('available')->change();
        });
    }
};
