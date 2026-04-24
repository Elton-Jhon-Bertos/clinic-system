<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $allowedFields = [
        'fullname',
        'email',
        'password',
        'role',
        'email_verified',
        'verification_token',
        'token_expires',
        'created_at'
    ];

    protected $useTimestamps = false;
}
