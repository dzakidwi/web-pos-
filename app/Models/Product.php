<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function transactionItems()
{
    return $this->hasMany(TransactionItem::class);
}
    protected $fillable = [
    'name',
    'price',
    'stock',
    'image'
];
}

