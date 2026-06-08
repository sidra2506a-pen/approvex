<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingType extends Model
{
    protected $fillable = ['name', 'description', 'cpri_required'];

    public function testRecords()
    {
        return $this->hasMany(TestRecord::class);
    }
}
