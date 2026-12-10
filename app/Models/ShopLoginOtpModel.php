<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopLoginOtpModel extends Model
{
    protected $table = 'shop_login_otps';
    protected $primaryKey = 'otp_id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'mobile',
        'email',
        'otp_hash',
        'purpose',
        'expires_at',
        'attempts',
        'verified_at',
        'created_at'
    ];

    protected $useTimestamps = false;

    // ========================================
    // LATEST MOBILE OTP
    // ========================================

    public function latestMobileOtp($mobile, $purpose = 'login')
    {
        return $this->where('mobile', $mobile)
                    ->where('purpose', $purpose)
                    ->orderBy('otp_id', 'DESC')
                    ->first();
    }

    // ========================================
    // LATEST EMAIL OTP
    // ========================================

    public function latestEmailOtp($email, $purpose = 'login')
    {
        return $this->where('email', strtolower(trim($email)))
                    ->where('purpose', $purpose)
                    ->orderBy('otp_id', 'DESC')
                    ->first();
    }

    // ========================================
    // INVALIDATE MOBILE OTP
    // ========================================

    public function invalidateMobileOtps($mobile, $purpose = 'login')
    {
        return $this->where('mobile', $mobile)
                    ->where('purpose', $purpose)
                    ->where('verified_at', null)
                    ->delete();
    }

    // ========================================
    // INVALIDATE EMAIL OTP
    // ========================================

    public function invalidateEmailOtps($email, $purpose = 'login')
    {
        return $this->where('email', strtolower(trim($email)))
                    ->where('purpose', $purpose)
                    ->where('verified_at', null)
                    ->delete();
    }

    // ========================================
    // COUNT OTP REQUESTS IN LAST HOUR
    // ========================================

    public function countRecentRequests($column, $destination, $purpose = 'login')
    {
        if (!in_array($column, ['mobile', 'email'], true)) {
            return 0;
        }

        return $this->where($column, $destination)
                    ->where('purpose', $purpose)
                    ->where(
                        'created_at >=',
                        date('Y-m-d H:i:s', time() - 3600)
                    )
                    ->countAllResults();
    }

    // ========================================
    // INCREMENT ATTEMPTS AT DATABASE LEVEL
    // ========================================

    public function incrementAttempts($otpId, $maxAttempts = 5)
    {
        $builder = $this->builder();

        $builder->set('attempts', 'attempts + 1', false);
        $builder->where('otp_id', $otpId);
        $builder->where('verified_at', null);
        $builder->where('attempts <', $maxAttempts);

        $builder->update();

        return $this->db->affectedRows() === 1;
    }

    // ========================================
    // CONSUME OTP ONLY ONCE
    // ========================================

    public function consumeOtp($otpId, $maxAttempts = 5)
    {
        $builder = $this->builder();

        $builder->where('otp_id', $otpId);
        $builder->where('verified_at', null);
        $builder->where('expires_at >', date('Y-m-d H:i:s'));
        $builder->where('attempts <', $maxAttempts);

        $builder->update([
            'verified_at' => date('Y-m-d H:i:s')
        ]);

        return $this->db->affectedRows() === 1;
    }
}