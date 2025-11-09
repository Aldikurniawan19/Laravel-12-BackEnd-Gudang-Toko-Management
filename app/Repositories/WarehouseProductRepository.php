<?php

namespace App\Repositories;

use App\Models\WarehouseProduct;
use Illuminate\Validation\ValidationException;

class WarehouseProductRepository{
    
    public function getByWarehouseAndProduct (int $warehouseId, int $productId ): ?WarehouseProduct {
        return WarehouseProduct::where('warehouse_id', $warehouseId)
        ->where('product_id', $productId)
        ->first();
    }

    public function updateStock (int $warehouseId, int $productId, int $stock){
        $warehouseProduct = $this->getByWarehouseAndProduct($warehouseId, $productId);

        if(!$warehouseProduct){
            throw ValidationException::withMessages([
                'product_id' => ['Product Not Found for this warehouse']
            ]);
        }
        $warehouseProduct->update(['stock' => $stock]);
        return $warehouseProduct;
    }
}