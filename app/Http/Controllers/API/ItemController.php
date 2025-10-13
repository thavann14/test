<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\ItemService;

class ItemController extends Controller
{


    private $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

    // // READ all (for current account)
    // public function index(\Illuminate\Http\Request $request)
    // {
    //     $data = $this->itemService->getItems($request);

    //     return response()->json(['items' => $data]);
    // }
    //     public function getStorages()
    //     {
    //         $data = $this->itemService->getStorages();
    
    //         return response()->json(['storages' => $data]);
    //     }
}
