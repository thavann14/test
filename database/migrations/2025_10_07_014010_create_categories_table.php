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
    // Locations table
Schema::create('locations', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('latitude', 20)->nullable();
    $table->string('longitude', 20)->nullable();
    $table->timestamps();
});

// Storages table
Schema::create('storages', function (Blueprint $table) {
    $table->id();
    $table->foreignId('location_id')->constrained()->onDelete('cascade'); 
    $table->string('type', 50);
    $table->string('capacity', 50);
    $table->timestamps();
});

// Categories table
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('description',200);
    $table->timestamps();
});

// Items table
Schema::create('items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained()->onDelete('cascade'); 
    $table->string('name');
    $table->string('description', 500);
    $table->decimal('price', 8, 2);
    $table->timestamps();
});
Schema::create('item_storage', function (Blueprint $table) {
    $table->id();
    $table->foreignId('item_id')->constrained()->onDelete('cascade');
    $table->foreignId('storage_id')->constrained()->onDelete('cascade');
    $table->integer('quantity')->default(0);
    $table->timestamps();
});

      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};



