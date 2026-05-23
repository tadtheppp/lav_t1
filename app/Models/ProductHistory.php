<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model
{
    protected $fillable = ['product_id', 'field_name', 'old_value', 'new_value'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
