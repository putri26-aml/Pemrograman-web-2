<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_barang',
        'harga',
        'stock',
        'deskripsi'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}