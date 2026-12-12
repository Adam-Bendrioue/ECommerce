<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = ['product_id', 'percent'];

    protected $casts = ['percent' => 'integer'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
