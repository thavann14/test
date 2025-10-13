<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('storages')->truncate();
        DB::table('locations')->truncate();
        DB::table('categories')->truncate();
        DB::table('items')->truncate();
        DB::table('item_storage')->truncate();

        $locations = [

            [
                'name' => 'Warehouse A',
                'latitude' => '34.0522 N',
                'longitude' => '118.2437 W',
            ],
            [
                'name' => 'Warehouse B',
                'latitude' => '40.7128 N',
                'longitude' => '74.0060 W',
            ],
            [
                'name' => 'Warehouse C',
                'latitude' => '37.7749 N',
                'longitude' => '122.4194 W',
            ],
             [
                'name' => 'Warehouse D',
                'latitude' => '37.7749 N',
                'longitude' => '122.4194 W',
            ],

        ];
        DB::table('locations')->insert($locations);
        // dd(DB::table('locations')->get());

        // storages
        $storages = [
            [
                'location_name' => 'Warehouse A',
                'type' => 'Refrigerated',
                'capacity' => '1000',
            ],
            [
                'location_name' => 'Warehouse B',
                'type' => 'Dry Goods',
                'capacity' => '2000',
            ],
            [
                'location_name' => 'Warehouse C',
                'type' => 'Cold Storage',
                'capacity' => '1500',
            ],
            [
                'location_name' => 'Warehouse A',
                'type' => 'Cold Storage',
                'capacity' => '1500',
            ],
        ];

        // Insert storages with proper location_id
        foreach ($storages as $storage) {
            $location = DB::table('locations')
                ->where('name', $storage['location_name'])
                ->first();

            DB::table('storages')->insert([
                'location_id' => $location->id,
                'type' => $storage['type'],
                'capacity' => $storage['capacity'],
            ]);
        }

        // Join storages with locations to check data
        $joinedData = DB::table('storages')
            ->join('locations', 'storages.location_id', 'locations.id')
            ->select('storages.*', 'locations.name as location_name')
            ->get();

        // Output result
        // dd($joinedData);

        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Gadgets and devices',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Home and office furniture',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and accessories',
            ],
        ];
        DB::table('categories')->insert($categories);
        // dd(DB::table('categories')->get());
        
        $items = [
            [
                'category_name' => 'Electronics',
                'name' => 'Smartphone',
                'description' => 'Latest model smartphone',
                'price' => 699.99,
            ],
            [
                'category_name' => 'Furniture',
                'name' => 'Office Chair',
                'description' => 'Ergonomic office chair',
                'price' => 149.99,
            ],
            [
                'category_name' => 'Clothing',
                'name' => 'Jeans',
                'description' => 'Comfortable blue jeans',
                'price' => 49.99,
            ],
        ];
        // Insert items with proper category_id
        foreach ($items as $item) {
            $category = DB::table('categories')
                ->where('name', $item['category_name'])
                ->first();      
        

            DB::table('items')->insert([
                'category_id' => $category->id,
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
            ]);
        }

        // Join items with categories to check data
        $joinedItems = DB::table('items')
            ->join('categories', 'items.category_id', 'categories.id')
            ->select('items.*', 'categories.name as category_name')
            ->get();
   
        // Output result
        // dd($joinedItems);

        $itemStorage = [
            [
                'item_name' => 'Smartphone',
                'storage_type' => 'Refrigerated',
                'quantity' => 50,
            ],
            [
                'item_name' => 'Office Chair',
                'storage_type' => 'Dry Goods',
                'quantity' => 20,
            ],
            [
                'item_name' => 'Jeans',
                'storage_type' => 'Cold Storage',
                'quantity' => 100,
            ],
        ];
        // Insert item_storage with proper item_id and storage_id
        foreach ($itemStorage as $entry) {
            $item = DB::table('items')
                ->where('name', $entry['item_name'])
                ->first();      

            $storage = DB::table('storages')
                ->where('type', $entry['storage_type'])
                ->first();  
            DB::table('item_storage')->insert([
                'item_id' => $item->id,
                'storage_id' => $storage->id,
                'quantity' => $entry['quantity'],
            ]);

    }
        // Join item_storage with items and storages to check data
        $joinedItemStorage = DB::table('item_storage')
            ->join('items', 'item_storage.item_id', 'items.id')
            ->join('storages', 'item_storage.storage_id', 'storages.id')
            ->select('item_storage.*', 'items.name as item_name', 'storages.type as storage_type')
            ->get();
   
        // Output result
        dd($joinedItemStorage);
    }
}