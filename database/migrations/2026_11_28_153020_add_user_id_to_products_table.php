<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });
        // foreignId('user_id') adds a column that holds a user's ID number.
        // constrained() makes the database check that the user exists. A product can't point to a user who isn't there.
        // cascadeOnDelete() deletes a user's products when the user is deleted
        // nullable() is needed because products created on Day 10 have no owner.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
