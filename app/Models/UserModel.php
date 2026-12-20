<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['nama', 'email', 'no_hp', 'alamat', 'password', 'role', 'created_at'];
    protected $useTimestamps = false;
}
