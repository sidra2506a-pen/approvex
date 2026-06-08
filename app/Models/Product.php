<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['product_code', 'name', 'category', 'model_number', 'description'];

    public function testRecords()
    {
        return $this->hasMany(TestRecord::class);
    }
}
