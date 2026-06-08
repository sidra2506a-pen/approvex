<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TestRecord extends Model
{
  protected $fillable = [
    'test_id', 'product_id', 'testing_type_id', 'engineer_id',
    'tester_name', 'result', 'status', 'notes',
    'testing_criteria', 'expected_output', 'test_date', 'rejection_reason'
];

    protected $casts = ['test_date' => 'date'];

protected static function booted()
{
    static::creating(function ($record) {
        if (!$record->test_id) {
            $product = \App\Models\Product::find($record->product_id);
            $productCode = $product?->product_code ?? strtoupper(substr($product?->name ?? 'PRD', 0, 3));
            $testingType = \App\Models\TestingType::find($record->testing_type_id);
            $typeCode = strtoupper(substr($testingType?->name ?? 'TST', 0, 2));
            $roll = str_pad(\App\Models\TestRecord::where('product_id', $record->product_id)->where('testing_type_id', $record->testing_type_id)->count() + 1, 3, '0', STR_PAD_LEFT);
            $record->test_id = $productCode . '-' . $typeCode . '-' . date('ymd') . '-' . $roll;
        }
    });
}

    public function product()     { return $this->belongsTo(Product::class); }
    public function engineer()    { return $this->belongsTo(User::class, 'engineer_id'); }
    public function testingType() { return $this->belongsTo(TestingType::class); }
    public function auditLogs()   { return $this->hasMany(AuditLog::class); }
}
