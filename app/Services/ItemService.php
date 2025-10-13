<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemService
{

    // READ all items for the current account
    public function getItems(Request $request)
    {
        $accountId = $request->attributes->get('account_id');
        if (! $accountId) {
            $accountId = $request->header('X-Account-ID');
        }

        if (! $accountId) {
            return collect([]);
        }

        $items = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.id')
            ->where('items.accounts_id', $accountId)
            ->select('items.*', 'categories.name as category_name')
            ->get();

        return $items;
    }


    

    // CREATE item

public function createItem($request)
{
    $itemData = $request->only(['name', 'description', 'price']);

    $categoryId = DB::table('categories')
        ->where('name', $request->input('category_name'))
        ->value('id');

    if (!$categoryId) {
        throw new \Exception('Category not found');
    }

    $itemData['category_id'] = $categoryId;

    // Attach account id to the item (from middleware or header)
    $accountId = $request->attributes->get('account_id') ?? $request->header('X-Account-ID');
    if ($accountId) {
        $itemData['accounts_id'] = $accountId;
    }

    $itemId = DB::table('items')->insertGetId($itemData);

    $storages = $request->input('storages', []);
    foreach ($storages as $storage) {
        $storageId = DB::table('storages')
            ->where('type', $storage['type'])
            ->value('id');

        if (!$storageId) {
            throw new \Exception("Storage '{$storage['type']}' not found");
        }

        DB::table('item_storage')->insert([
            'item_id' => $itemId,
            'storage_id' => $storageId,
            'quantity' => $storage['quantity'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    $item = DB::table('items')->where('id', $itemId)->first();
    $item->storages = DB::table('item_storage')
        ->join('storages', 'item_storage.storage_id', '=', 'storages.id')
        ->where('item_storage.item_id', $itemId)
        ->select('storages.id', 'storages.type', 'item_storage.quantity')
        ->get();

    return $item;
}








// // CREATE item
// public function createItem($request)
// {
//     $data = $request->only(['name', 'description', 'price']); 
//     $categoryId = DB::table('categories')
//         ->where('name', $request->input('category_name'))
//         ->value('id');
//     if (!$categoryId) {
//         throw new \Exception('Category not found');
//     }
//     $data['category_id'] = $categoryId;
//     DB::table('items')->insert($data);

//     return $data;
// }


//DELETE item
public function deleteItem($id)
{
    // Only delete if the item belongs to the current account (if available)
    $accountId = request()->attributes->get('account_id') ?? request()->header('X-Account-ID');

    if ($accountId) {
        $deleted = DB::table('items')
            ->where('id', $id)
            ->where('accounts_id', $accountId)
            ->delete();
    } else {
        // Fallback: delete without account constraint (not recommended)
        $deleted = DB::table('items')->where('id', $id)->delete();
    }

    return (bool) $deleted;
}


//Update item
public function updateItem($id, $request)
{
    $data = $request->only(['name', 'description', 'price']); 
    if ($request->has('category_name')) {
        $categoryId = DB::table('categories')
            ->where('name', $request->input('category_name'))
            ->value('id');
        if (!$categoryId) {
            throw new \Exception('Category not found');
        }
        $data['category_id'] = $categoryId;
    }
    // Ensure update only affects items for the current account (if available)
    $accountId = $request->attributes->get('account_id') ?? $request->header('X-Account-ID');
    if ($accountId) {
        DB::table('items')
            ->where('id', $id)
            ->where('accounts_id', $accountId)
            ->update($data);
    } else {
        DB::table('items')->where('id', $id)->update($data);
    }

    return $data;
}

    // READ all storages

    // public function getStorages()
    // {
    //     $storages = DB::table('storages')
    //         ->join('locations', 'storages.location_id', '=', 'locations.id')
    //         ->select('storages.*', 'locations.name as location_name')
    //         ->get();

    //     return $storages;
    // }
}
