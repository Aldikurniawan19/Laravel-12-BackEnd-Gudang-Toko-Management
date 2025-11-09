<?php

namespace App\Models;

use Illuminate\Container\Attributes\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = ['name','thumbnail', 'about', 'price', 'category_id', 'is_popular'];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function merchants(){
        return $this->belongsToMany(Merchant::class, 'merchant_product')
        ->withPivot('stock')
        ->withTimestamps();
    }

    public function warehouse () {
        return $this->belongsToMany(Warehouse::class, 'warehouse_priduct')
        ->withPivot('stock')
        ->withTimestamps();
    }

    public function transactions(){
        return $this->hasMany(Transaction::class);
    }

    public function getWarehouseProductStock() : int {
        return $this->warehouse()->sum('stock');
    }
    public function getMercahantProductStock() : int {
        return $this->merchants()->sum('stock');
    }

    public function getThumbnailAttribute ($value) {
        if(!$value){
            return null;
        }
            return url(FacadesStorage::url($value));
    }

}
