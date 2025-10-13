<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create accounts table (new table)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        
        // Add accounts_id to items, categories, storages, locations
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('accounts_id')->after('id')->default(1);
            $table->foreign('accounts_id')->references('id')->on('accounts');
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('accounts_id')->after('id')->default(1);
            $table->foreign('accounts_id')->references('id')->on('accounts');
        });
        Schema::table('storages', function (Blueprint $table) {
            $table->unsignedBigInteger('accounts_id')->after('id')->default(1);
            $table->foreign('accounts_id')->references('id')->on('accounts');
        });
        Schema::table('locations', function (Blueprint $table) {
            $table->unsignedBigInteger('accounts_id')->after('id')->default(1);
            $table->foreign('accounts_id')->references('id')->on('accounts');
        });

    }

    public function down(): void
    {

        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['accounts_id']);
            $table->dropColumn('accounts_id');
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['accounts_id']);
            $table->dropColumn('accounts_id');
        });
        Schema::table('storages', function (Blueprint $table) {
            $table->dropForeign(['accounts_id']);
            $table->dropColumn('accounts_id');
        });
        Schema::table('locations', function (Blueprint $table) {
            $table->dropForeign(['accounts_id']);
            $table->dropColumn('accounts_id');
        });

        // Drop accounts table
        Schema::dropIfExists('accounts');
    }
};
