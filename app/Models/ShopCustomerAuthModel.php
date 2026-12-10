<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopCustomerAuthModel extends Model
{
    protected $table = 'shop_customer_auth';
    protected $primaryKey = 'auth_id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'customer_id',
        'mobile',
        'email',
        'password_hash',
        'google_id',
        'facebook_id',
        'mobile_verified',
        'email_verified',
        'status',
        'updated_at'
    ];

    protected $useTimestamps = false;

    public function findByMobile($mobile)
    {
        return $this->where('mobile', $mobile)
                    ->where('mobile_verified', 1)
                    ->where('status', 'active')
                    ->first();
    }

    public function findByEmail($email)
    {
        return $this->where('email', strtolower(trim($email)))
                    ->where('email_verified', 1)
                    ->where('status', 'active')
                    ->first();
    }

    public function findByGoogleId($googleId)
    {
        return $this->where('google_id', $googleId)
                    ->where('status', 'active')
                    ->first();
    }

    public function findByFacebookId($facebookId)
    {
        return $this->where('facebook_id', $facebookId)
                    ->where('status', 'active')
                    ->first();
    }
}
