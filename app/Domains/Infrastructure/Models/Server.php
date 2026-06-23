<?php

namespace App\Domains\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'host',
        'ssh_port',
        'ssh_username',
        'auth_type',
        'auth_credential',
        'admin_email',
        'is_active',
    ];

    protected $casts = [
        'ssh_port' => 'integer',
        'is_active' => 'boolean',
    ];
}
