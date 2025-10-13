<?php

namespace App\Http\Controllers;

use App\Services\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller

{


    private $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }


    // READ all items
    public function index(Request $request)
    {
        // dd( $request->get('account_id') );
        $data = $this->itemService->getItems($request);

        return response()->json(['items' => $data]);
    }


    // CREATE item
    
    public function store(Request $request)
    {
        $data = $this->itemService->createItem($request);

        return response()->json(['message' => 'Item created successfully']);
    }


    // DELETE item
    public function destroy($id)
    {
        $this->itemService->deleteItem($id);

        return response()->json(['message' => 'Item deleted successfully']);
    }
    // UPDATE item
    public function update(Request $request, $id)
    {
        $data = $this->itemService->updateItem($id, $request);  
        return response()->json(['message' => 'Item updated successfully']);
    }




    // // READ all storages
    // public function getStorages()
    // {
    //     $data = $this->itemService->getStorages();

    //     return response()->json(['storages' => $data]);
    // }
}
