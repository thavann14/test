<?php
// php artisan make:controller ItemController

namespace App\services;
use Illuminate\Support\Facades\DB;

class ItemService
{
    public function getItems()
    {
        $items = DB::table('items')
            // ->join('categories', 'items.category_id', '=', 'categories.id')
            // ->select('items.*')
            ->get('items.*');

        return $items;

    }
     public function getStorages()
    {
        $storages = DB::table('storages')
            // ->join('categories', 'items.category_id', '=', 'categories.id')
            // ->select('items.*')
            ->get('storages.*');

        return $storages;
        
    }
}



