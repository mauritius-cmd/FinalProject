<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakturItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'faktur_id',
        'product_id',
        'kuantitas',
        'subtotal',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }
}