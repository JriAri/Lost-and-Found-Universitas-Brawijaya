<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['fullname', 'email', 'password', 'status', 'created_at', 'is_verified', 'otp_code', 'otp_expiry'];
    protected $useTimestamps = true;

    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
    
    public function getAdmins()
    {
        return $this->where('status', 'admin')->findAll();
    }
}