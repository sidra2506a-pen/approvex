<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'status'];
    protected $hidden = ['password', 'remember_token'];

    public function testRecords()
    {
        return $this->hasMany(TestRecord::class, 'engineer_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
