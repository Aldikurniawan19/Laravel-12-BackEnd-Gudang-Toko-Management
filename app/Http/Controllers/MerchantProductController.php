<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantProductRequest;
use App\Http\Requests\MerchantProductUpdateRequest;
use App\Services\MerchantProductService;
use Illuminate\Http\Request;

class MerchantProductController extends Controller
{
    private MerchantProductService $merchantProductService;
    
    public function __construct(MerchantProductService $merchantProductService){
        $this->merchantProductService = $merchantProductService;
    }

    public function store(MerchantProductRequest $requst, int $merchant){
        $validated = $requst->validated();
        $validated[',erchant_id'] = $merchant;

        $merchantProduct = $this->merchantProductService->assignProductToMerchant($validated);

        return response()->json([
            'message' => 'product assigned to merchant succesfully',
            'data' => $merchantProduct,
        ], 201); 
    }

    public function update(MerchantProductUpdateRequest $request, int $merchantId, int $productId){
        $validited = $request->validated();

        $merchantProduct = $this->merchantProductService->updateStock(
            $merchantId,
            $productId,
            $validited['stock'],
            $validited['warehouse_id'] 
        );

        return response()->json([
            'message' => 'stock update succesfully',
            'data' => $merchantProduct,
        ]);
    }

    public function destroy(int $merchant, int $product){
        $this->merchantProductService->removeProductFromMerchant( $merchant, $product);

        return response()->json([
            'message' => 'product detached form merchant succesfully',
        ]);
    }
}
