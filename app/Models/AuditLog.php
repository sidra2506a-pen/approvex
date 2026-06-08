<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'test_record_id', 'action', 'details', 'ip_address', 'created_at'];

    public function user()       { return $this->belongsTo(User::class); }
    public function testRecord() { return $this->belongsTo(TestRecord::class); }
}
