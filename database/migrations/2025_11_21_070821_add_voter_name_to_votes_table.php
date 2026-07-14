<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            // Drop existing foreign key and unique constraint
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id', 'polling_category_id']);
            
            // Make user_id nullable for general voters
            $table->unsignedBigInteger('user_id')->nullable()->change();
            
            // Add voter_name for general voters (NO unique constraint - bebas)
            $table->string('voter_name')->nullable()->after('user_id');
            
            // Re-add foreign key constraint (nullable) - hanya untuk voters terdaftar
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Add unique constraint HANYA untuk authenticated voters (user_id, polling_category_id)
            // Note: MySQL allows multiple NULL values in unique index, so voters umum bebas
            // Voters umum (user_id = null) tidak terpengaruh unique constraint ini
            $table->unique(['user_id', 'polling_category_id'], 'votes_user_category_unique');
            
            // TIDAK ada unique constraint untuk voter_name - votes umum bebas tanpa validasi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            // Drop new constraints
            $table->dropUnique('votes_user_category_unique');
            $table->dropForeign(['user_id']);
            
            // Remove voter_name
            $table->dropColumn('voter_name');
            
            // Make user_id not nullable again
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            
            // Re-add original foreign key and unique constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['user_id', 'polling_category_id']);
        });
    }
};
