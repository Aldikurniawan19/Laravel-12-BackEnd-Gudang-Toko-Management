<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseProductUpdateRequest;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseProductController extends Controller
{
    private WarehouseService $warehouseService;

    public function __construct(WarehouseService $warehouseService){
        $this->warehouseService = $warehouseService;
    }

    public function attach(request $request, int $warehouseId) {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock' => 'required|integer|min:1',
        ]);

        $this->warehouseService->attachProduct(
            $warehouseId,
            $request->input('product_id'),
            $request->input('stock')
        );
        
        return response()->json(['message' => 'product attached succesfully']);
    }

    public function detach (int $warehouseId, int $productId){
        $this->warehouseService->detachProduct($warehouseId, $productId);
        return response()->json(['message' => 'Product Detach Succesfully']);
    }
    public function update(WarehouseProductUpdateRequest $request, int $warehouseId, int $productId){
        $warehouseProduct = $this->warehouseService->updateProductStock(
            $warehouseId,
            $productId,
            $request->validated()['stock']
        );

        return response()->json([
            'message' => 'Stock Update Succesfully',
            'data' => $warehouseProduct,
        ]);
    }
     
}
