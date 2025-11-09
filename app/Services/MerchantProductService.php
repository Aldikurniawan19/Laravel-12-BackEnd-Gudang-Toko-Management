<?php

namespace App\Services;

use App\Models\Merchant;
use App\Repositories\MerchantProductRepository;
use App\Repositories\MerchantRepository;
use App\Repositories\WarehouseProductRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MerchantProductService
{
    private MerchantRepository $merchantRepository;
    private MerchantProductRepository $merchantProductRepository;
    private WarehouseProductRepository $warehouseProductRepository;

    public function __construct(
        MerchantRepository $merchantRepository,
        MerchantProductRepository $merchantProductRepository,
        WarehouseProductRepository $warehouseProductRepository
    ){
        $this->merchantRepository = $merchantRepository;
        $this->merchantProductRepository = $merchantProductRepository;
        $this->warehouseProductRepository = $warehouseProductRepository;

    }

    public function assignProductToMerchant(array $data){
        return DB::transaction(function () use($data){
            $warehouseProduct = $this->warehouseProductRepository->getByWarehouseAndProduct(
                $data['warehouse_id'],
                $data['product_id']
            );
            if (!$warehouseProduct || $warehouseProduct->stock < $data['stock']){
                throw ValidationException::withMessages([
                    'stock' => ['Insufficient stock in warehouse. ']
                ]);
            }

            $existingProduct = $this->merchantProductRepository->getByMerchantAndProduct(
                $data['merchant_id'],
                $data['product_id']
            );
            if(!$existingProduct){
                throw ValidationException::withMessages([
                    'product' => ['product allredy exists in this merchant.']
                ]);
            }
            $this->merchantProductRepository->updateStock(
                $data['warehouse_id'],
                $data['product_id'],
                $warehouseProduct->stock - $data['stock']
            );

            return $this->merchantProductRepository->create(
            [
                'warehouse_id' => $data['warehouse_id'],
                'merchant_id' => $data['merchant_id'],
                'product_id' => $data['product_id'],
                'stock' => $data['stock']
            ]);
        });
    }

    public function updateStock(int $merchantId, int $productId, int $nesStock, ?int $warehouseId){
        return DB::transaction(function () use ($merchantId,  $productId, $nesStock, $warehouseId){
            $existing = $this->merchantProductRepository->getByMerchantAndProduct($merchantId,$productId);

            if(!$existing){
                throw ValidationException::withMessages([
                    'product' => ['product not assigned to this merchant']
                ]);
            }

            if(!$warehouseId){
                 throw ValidationException::withMessages([
                    'warehouse_id' => ['warehouse ID is required when increasing stock.']
                ]);
            }
            $currentStock = $existing->stock;

            if ($nesStock > $currentStock){
                $diff = $nesStock - $currentStock;

                $warehouseProduct = $this->warehouseProductRepository->getByWarehouseAndProduct($warehouseId, $productId);
                if (! $warehouseProduct || $warehouseProduct->stock < $diff ){
                    throw ValidationException::withMessages([
                    'stock' => ['insufficient stock in warehouse.']
                    ]);
                }
                $this->warehouseProductRepository->updateStock(
                    $warehouseId,
                    $productId,
                    $warehouseProduct->stock - $diff
                );
            }
            if ($nesStock < $currentStock){
                $diff = $currentStock - $nesStock;

                 $warehouseProduct = $this->warehouseProductRepository->getByWarehouseAndProduct($warehouseId, $productId);
                if (! $warehouseProduct ){
                    throw ValidationException::withMessages([
                    'warehouse' => ['product not found in warehouse.']
                    ]);
                 }
                $this->warehouseProductRepository->updateStock(
                    $warehouseId,
                    $productId,
                    $warehouseProduct->stock + $diff
                );

            }
             
            return $this->merchantProductRepository->updateStock($merchantId, $productId, $nesStock);
        });
    }

    public function removeProductFromMerchant(int $merchantId, int $productId){
        // $merchant = Merchant::findOrFail($merchantId);

        $merchant = $this->merchantRepository->getById($merchantId, $fields ?? ['*']);
        if(!$merchant){
            throw ValidationException::withMessages([
                'product' => ['merchant not found']
            ]);
        }

        $exists = $this->merchantProductRepository->getByMerchantAndProduct($merchantId, $productId);

        if(!$exists){
            throw ValidationException::withMessages([
                'product' => ['product not assigned to this merchant']
            ]);
        }

        $merchant->products()->detach($merchantId);
    }
}