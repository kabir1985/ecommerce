<?php
namespace App\Controllers;
use App\Models\ShopCustomerAuthModel;
use App\Models\ShopLoginOtpModel;
use App\Libraries\Sms\HttpSmsGateway;
use CodeIgniter\Controller;

class ShopAuthController extends Controller
{
    protected $authModel;
    protected $otpModel;
    protected $db;

    private const OTP_EXPIRE_SECONDS = 300;
    private const OTP_RESEND_SECONDS = 60;
    private const OTP_MAX_PER_HOUR = 5;
    private const OTP_MAX_ATTEMPTS = 5;

    public function __construct()
    {
        $this->authModel = new ShopCustomerAuthModel();
        $this->otpModel  = new ShopLoginOtpModel();
        $this->db        = \Config\Database::connect();
    }

    // ========================================
    // JSON RESPONSE
    // ========================================

    private function jsonResponse($status, $message, $extra = [])
    {
        return $this->response->setJSON(array_merge([
            'status'  => (bool) $status,
            'message' => $message,
            'csrfHash' => csrf_hash()
        ], $extra));
    }

    // ========================================
    // MOBILE NORMALIZATION
    // ========================================

    private function normalizeMobile($mobile)
    {
        $mobile = preg_replace('/[\s\-]/', '', (string) $mobile);

        if (preg_match('/^01[3-9][0-9]{8}$/', $mobile)) {
            return '88' . $mobile;
        }

        if (preg_match('/^8801[3-9][0-9]{8}$/', $mobile)) {
            return $mobile;
        }

        if (preg_match('/^\+8801[3-9][0-9]{8}$/', $mobile)) {
            return substr($mobile, 1);
        }

        return false;
    }

    // ========================================
    // EMAIL NORMALIZATION
    // ========================================

    private function normalizeEmail($email)
    {
        $email = strtolower(trim((string) $email));

        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return false;
        }

        return $email;
    }

    // ========================================
    // LOGIN PAGE
    // ========================================

    public function login()
    {
        if (session()->get('shop_customer_logged_in')) {
            return redirect()->to(site_url());
        }

        return view('shop/auth/login');
    }

    // ========================================
    // SEND OTP - COMMON
    // ========================================

    // private function sendOtp($type, $destination)
    // {
    //     $type = ($type === 'email') ? 'email' : 'mobile';

    //     $column = $type;

    //     // Latest OTP
    //     $last = $this->otpModel
    //         ->where($column, $destination)
    //         ->where('purpose', 'login')
    //         ->orderBy('otp_id', 'DESC')
    //         ->first();

    //     if ($last) {
    //         $elapsed = time() - strtotime($last['created_at']);

    //         if ($elapsed < self::OTP_RESEND_SECONDS) {
    //             return [
    //                 'status' => false,
    //                 'message' => '৬০ সেকেন্ড পর আবার চেষ্টা করুন।'
    //             ];
    //         }
    //     }

    //     // Maximum requests per hour
    //     $count = $this->otpModel
    //         ->where($column, $destination)
    //         ->where('purpose', 'login')
    //         ->where(
    //             'created_at >=',
    //             date('Y-m-d H:i:s', time() - 3600)
    //         )
    //         ->countAllResults();

    //     if ($count >= self::OTP_MAX_PER_HOUR) {
    //         return [
    //             'status' => false,
    //             'message' => 'OTP Request Limit শেষ হয়েছে। পরে চেষ্টা করুন।'
    //         ];
    //     }

    //     // Invalidate previous unverified OTP
    //     $this->otpModel
    //         ->where($column, $destination)
    //         ->where('purpose', 'login')
    //         ->where('verified_at', null)
    //         ->delete();

    //     $otp = (string) random_int(100000, 999999);

    //     $data = [
    //         'mobile' => $type === 'mobile' ? $destination : null,
    //         'email' => $type === 'email' ? $destination : null,
    //         'otp_hash' => password_hash($otp, PASSWORD_DEFAULT),
    //         'purpose' => 'login',
    //         'expires_at' => date(
    //             'Y-m-d H:i:s',
    //             time() + self::OTP_EXPIRE_SECONDS
    //         ),
    //         'attempts' => 0
    //     ];

    //     $inserted = $this->otpModel->insert($data);

    //     if (!$inserted) {
    //         log_message('error', 'Shop OTP insert failed: ' . json_encode($this->otpModel->errors()));

    //         return [
    //             'status' => false,
    //             'message' => 'OTP তৈরি করা যায়নি।'
    //         ];
    //     }

    //     $otpId = $this->otpModel->getInsertID();

    //     $message = "Your GHOR SAJI verification code is {$otp}. Valid for 5 minutes.";

    //     if ($type === 'mobile') {
    //         $sms = new HttpSmsGateway();
    //         $sent = $sms->send($destination, $message);
    //     } else {
    //         $emailService = service('email');

    //         $emailService->setTo($destination);
    //         $emailService->setFrom(
    //             config('Email')->fromEmail,
    //             'GHOR SAJI'
    //         );
    //         $emailService->setSubject('GHOR SAJI Login Verification Code');
    //         $emailService->setMailType('html');
    //         $emailService->setMessage(
    //             '<div style="font-family:Arial,sans-serif;padding:20px;">'
    //             . '<h2>GHOR SAJI</h2>'
    //             . '<p>Your login verification code is:</p>'
    //             . '<h1 style="letter-spacing:6px;">' . esc($otp) . '</h1>'
    //             . '<p>This code will expire in 5 minutes.</p>'
    //             . '<p>If you did not request this code, please ignore this email.</p>'
    //             . '</div>'
    //         );

    //         $sent = $emailService->send();
    //     }

    //     if (!$sent) {
    //         $this->otpModel->delete($otpId);

    //         log_message(
    //             'error',
    //             'Shop OTP delivery failed. Type: ' . $type
    //         );

    //         return [
    //             'status' => false,
    //             'message' => $type === 'mobile'
    //                 ? 'SMS পাঠানো যায়নি। আবার চেষ্টা করুন।'
    //                 : 'Email পাঠানো যায়নি। আবার চেষ্টা করুন।'
    //         ];
    //     }

    //     return [
    //         'status' => true,
    //         'message' => 'OTP পাঠানো হয়েছে।'
    //     ];
    // }




    private function sendOtp($type, $destination)
    {
        $type = ($type === 'email') ? 'email' : 'mobile';
        $column = $type;
    
        // Latest UNVERIFIED OTP only
        $last = $this->otpModel
            ->where($column, $destination)
            ->where('purpose', 'login')
            ->where('verified_at', null)
            ->orderBy('otp_id', 'DESC')
            ->first();
    
        // Apply 60-second cooldown only to unverified OTP
        if ($last) {
            $elapsed = time() - strtotime($last['created_at']);
    
            if ($elapsed < self::OTP_RESEND_SECONDS) {
                $remaining = self::OTP_RESEND_SECONDS - $elapsed;
    
                return [
                    'status' => false,
                    'message' => $remaining . ' সেকেন্ড পর আবার চেষ্টা করুন।'
                ];
            }
        }
    
        // Maximum 5 requests per hour
        // Count both verified and unverified OTP requests
        $count = $this->otpModel
            ->where($column, $destination)
            ->where('purpose', 'login')
            ->where(
                'created_at >=',
                date('Y-m-d H:i:s', time() - 3600)
            )
            ->countAllResults();
    
        if ($count >= self::OTP_MAX_PER_HOUR) {
            return [
                'status' => false,
                'message' => 'OTP Request Limit শেষ হয়েছে। পরে চেষ্টা করুন।'
            ];
        }
    
        // Invalidate previous unverified OTP
        $this->otpModel
            ->where($column, $destination)
            ->where('purpose', 'login')
            ->where('verified_at', null)
            ->delete();
    
        $otp = (string) random_int(100000, 999999);
    
        $data = [
            'mobile' => $type === 'mobile' ? $destination : null,
            'email' => $type === 'email' ? $destination : null,
            'otp_hash' => password_hash($otp, PASSWORD_DEFAULT),
            'purpose' => 'login',
            'expires_at' => date(
                'Y-m-d H:i:s',
                time() + self::OTP_EXPIRE_SECONDS
            ),
            'attempts' => 0
        ];
    
        $inserted = $this->otpModel->insert($data);
    
        if (!$inserted) {
            log_message(
                'error',
                'Shop OTP insert failed: ' . json_encode($this->otpModel->errors())
            );
    
            return [
                'status' => false,
                'message' => 'OTP তৈরি করা যায়নি।'
            ];
        }
    
        $otpId = $this->otpModel->getInsertID();
    
        $message = "Your GHOR SAJI verification code is {$otp}. Valid for 5 minutes.";
    
        if ($type === 'mobile') {
            $sms = new HttpSmsGateway();
            $sent = $sms->send($destination, $message);
        } else {
            $emailService = service('email');
    
            $emailService->setTo($destination);
            $emailService->setFrom(
                config('Email')->fromEmail,
                'GHOR SAJI'
            );
            $emailService->setSubject(
                'GHOR SAJI Login Verification Code'
            );
            $emailService->setMailType('html');
    
            $emailService->setMessage(
                '<div style="font-family:Arial,sans-serif;padding:20px;">'
                . '<h2>GHOR SAJI</h2>'
                . '<p>Your login verification code is:</p>'
                . '<h1 style="letter-spacing:6px;">' . esc($otp) . '</h1>'
                . '<p>This code will expire in 5 minutes.</p>'
                . '<p>If you did not request this code, please ignore this email.</p>'
                . '</div>'
            );
    
            $sent = $emailService->send();
        }
    
        if (!$sent) {
            $this->otpModel->delete($otpId);
    
            log_message(
                'error',
                'Shop OTP delivery failed. Type: ' . $type
            );
    
            return [
                'status' => false,
                'message' => $type === 'mobile'
                    ? 'SMS পাঠানো যায়নি। আবার চেষ্টা করুন।'
                    : 'Email পাঠানো যায়নি। আবার চেষ্টা করুন।'
            ];
        }
    
        return [
            'status' => true,
            'message' => 'OTP পাঠানো হয়েছে।'
        ];
    }
    





    // ========================================
    // SEND MOBILE OTP
    // Existing Account OR First-time Account
    // ========================================

    public function sendLoginOtp()
    {
        $mobile = $this->normalizeMobile(
            $this->request->getPost('mobile')
        );

        if (!$mobile) {
            return $this->jsonResponse(
                false,
                'সঠিক মোবাইল নম্বর দিন।'
            );
        }

        session()->set('shop_pending_login', [
            'type' => 'mobile',
            'destination' => $mobile
        ]);

        $result = $this->sendOtp('mobile', $mobile);

        if (!$result['status']) {
            session()->remove('shop_pending_login');
        }

        return $this->jsonResponse(
            $result['status'],
            $result['message']
        );
    }

    // ========================================
    // SEND EMAIL OTP
    // Existing Account OR First-time Account
    // ========================================

    public function sendEmailOtp()
    {
        $email = $this->normalizeEmail(
            $this->request->getPost('email')
        );

        if (!$email) {
            return $this->jsonResponse(
                false,
                'সঠিক Email Address দিন।'
            );
        }

        session()->set('shop_pending_login', [
            'type' => 'email',
            'destination' => $email
        ]);

        $result = $this->sendOtp('email', $email);

        if (!$result['status']) {
            session()->remove('shop_pending_login');
        }

        return $this->jsonResponse(
            $result['status'],
            $result['message']
        );
    }

    // ========================================
    // VERIFY OTP - COMMON
    // ========================================

    private function verifyOtp($type, $destination, $otp)
    {
        $column = $type === 'email' ? 'email' : 'mobile';

        if (!preg_match('/^[0-9]{6}$/', $otp)) {
            return [
                'status' => false,
                'message' => '৬ সংখ্যার সঠিক OTP দিন।'
            ];
        }

        $record = $this->otpModel
            ->where($column, $destination)
            ->where('purpose', 'login')
            ->orderBy('otp_id', 'DESC')
            ->first();

        if (!$record) {
            return [
                'status' => false,
                'message' => 'OTP পাওয়া যায়নি। নতুন OTP নিন।'
            ];
        }

        if (!empty($record['verified_at'])) {
            return [
                'status' => false,
                'message' => 'এই OTP ইতোমধ্যে ব্যবহার করা হয়েছে।'
            ];
        }

        if (strtotime($record['expires_at']) < time()) {
            return [
                'status' => false,
                'message' => 'OTP-এর মেয়াদ শেষ হয়েছে। নতুন OTP নিন।'
            ];
        }

        if ((int) $record['attempts'] >= self::OTP_MAX_ATTEMPTS) {
            return [
                'status' => false,
                'message' => 'সর্বোচ্চ OTP Attempt শেষ হয়েছে।'
            ];
        }

        if (!password_verify($otp, $record['otp_hash'])) {
            $this->otpModel->update(
                $record['otp_id'],
                [
                    'attempts' => (int) $record['attempts'] + 1
                ]
            );

            return [
                'status' => false,
                'message' => 'OTP সঠিক নয়।'
            ];
        }

        return [
            'status' => true,
            'record' => $record
        ];
    }

    // ========================================
    // VERIFY MOBILE OTP
    // AUTO CREATE CUSTOMER IF FIRST LOGIN
    // ========================================

    public function verifyLoginOtp()
    {
        return $this->completeOtpLogin('mobile');
    }

    // ========================================
    // VERIFY EMAIL OTP
    // AUTO CREATE CUSTOMER IF FIRST LOGIN
    // ========================================

    public function verifyEmailOtp()
    {
        return $this->completeOtpLogin('email');
    }

    // ========================================
    // COMPLETE OTP LOGIN
    // ========================================

    private function completeOtpLogin($expectedType)
    {
        $pending = session()->get('shop_pending_login');

        $otp = trim((string) $this->request->getPost('otp'));

        if (
            !$pending ||
            empty($pending['type']) ||
            empty($pending['destination']) ||
            $pending['type'] !== $expectedType
        ) {
            return $this->jsonResponse(
                false,
                'Login Session পাওয়া যায়নি। আবার OTP নিন।'
            );
        }

        $type = $pending['type'];
        $destination = $pending['destination'];

        $verification = $this->verifyOtp(
            $type,
            $destination,
            $otp
        );

        if (!$verification['status']) {
            return $this->jsonResponse(
                false,
                $verification['message']
            );
        }

        $record = $verification['record'];

        $this->db->transBegin();

        try {
            // Lock and consume OTP only once.
            $updated = $this->db->table('shop_login_otps')
                ->where('otp_id', $record['otp_id'])
                ->where('verified_at', null)
                ->where('expires_at >', date('Y-m-d H:i:s'))
                ->update([
                    'verified_at' => date('Y-m-d H:i:s')
                ]);

            if (!$updated || $this->db->affectedRows() !== 1) {
                throw new \RuntimeException(
                    'OTP already used or expired.'
                );
            }

            // Find only online authentication identity.
            // Never search or link existing POS customers.
            if ($type === 'mobile') {
                $auth = $this->authModel->findByMobile($destination);
            } else {
                $auth = $this->authModel->findByEmail($destination);
            }

            if ($auth) {
                if (($auth['status'] ?? '') !== 'active') {
                    throw new \RuntimeException(
                        'Online account is inactive.'
                    );
                }

                $customerId = $auth['customer_id'];
                $authId = $auth['auth_id'];

                // Mark the verified identity.
                $verifiedFields = [];

                if ($type === 'mobile') {
                    $verifiedFields['mobile_verified'] = 1;
                } else {
                    $verifiedFields['email_verified'] = 1;
                }

                $this->authModel->update($authId, $verifiedFields);

            } else {
                // First-time verified identity:
                // create a completely new customer.
                $customerData = [
                    'customer_group_id' => null,
                    'customer_name' => 'GHOR SAJI Customer',
                    'phone' => $type === 'mobile'
                        ? substr($destination, 2)
                        : null,
                    'address' => null,
                    'status' => 1
                ];

                $this->db->table('customer')->insert($customerData);

                $customerId = $this->db->insertID();

                if (!$customerId) {
                    throw new \RuntimeException(
                        'Customer creation failed.'
                    );
                }

                $authData = [
                    'customer_id' => $customerId,
                    'mobile' => $type === 'mobile'
                        ? $destination
                        : null,
                    'email' => $type === 'email'
                        ? $destination
                        : null,
                    'password_hash' => null,
                    'mobile_verified' => $type === 'mobile' ? 1 : 0,
                    'email_verified' => $type === 'email' ? 1 : 0,
                    'status' => 'active'
                ];

                if (!$this->authModel->insert($authData)) {
                    throw new \RuntimeException(
                        'Online authentication account creation failed.'
                    );
                }

                $authId = $this->authModel->getInsertID();

                if (!$authId) {
                    throw new \RuntimeException(
                        'Authentication ID not generated.'
                    );
                }
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $this->db->transCommit();

            // Login session only after successful commit.
            session()->regenerate(true);

            session()->set([
                'shop_customer_logged_in' => true,
                'shop_customer_id' => $customerId,
                'shop_auth_id' => $authId,
                'shop_login_method' => $type
            ]);

            session()->remove('shop_pending_login');

            $redirectUrl = $this->getLoginRedirect();

            return $this->jsonResponse(
                true,
                'Login Successful!',
                [
                    'redirect' => $redirectUrl
                ]
            );

        } catch (\Throwable $e) {
            $this->db->transRollback();

            log_message(
                'error',
                'Shop OTP Login Error: ' . $e->getMessage()
            );

            return $this->jsonResponse(
                false,
                'Login সম্পন্ন হয়নি। আবার চেষ্টা করুন।'
            );
        }
    }

    // ========================================
    // SAFE LOGIN REDIRECT
    // ========================================

    private function getLoginRedirect()
    {
        $url = session()->get('shop_redirect_after_login');

        session()->remove('shop_redirect_after_login');

        $defaultUrl = site_url();

        if (empty($url) || !is_string($url)) {
            return $defaultUrl;
        }

        $url = trim($url);

        if (
            str_starts_with($url, '//') ||
            str_contains($url, '\\') ||
            preg_match('/[\r\n]/', $url)
        ) {
            return $defaultUrl;
        }

        $parsed = parse_url($url);

        if ($parsed === false) {
            return $defaultUrl;
        }

        // Reject credentials and non-HTTP schemes.
        if (
            isset($parsed['user']) ||
            isset($parsed['pass']) ||
            (
                isset($parsed['scheme']) &&
                !in_array(strtolower($parsed['scheme']), ['http', 'https'], true)
            )
        ) {
            return $defaultUrl;
        }

        // Absolute URLs must match configured host and port.
        if (isset($parsed['host'])) {
            $base = parse_url(base_url());

            if (
                strtolower($parsed['host']) !== strtolower($base['host'] ?? '') ||
                strtolower($parsed['scheme'] ?? '') !== strtolower($base['scheme'] ?? '') ||
                (int) ($parsed['port'] ?? 0) !== (int) ($base['port'] ?? 0)
            ) {
                return $defaultUrl;
            }

            return $url;
        }

        // Only local absolute paths are allowed.
        if (
            empty($parsed['path']) ||
            !str_starts_with($parsed['path'], '/') ||
            str_starts_with($parsed['path'], '//')
        ) {
            return $defaultUrl;
        }

        return $url;
    }

    // ========================================
    // LOGOUT
    // Use POST Route
    // ========================================

    public function logout()
    {
        // Remove customer authentication session
        session()->remove([
            'shop_customer_logged_in',
            'shop_customer_id',
            'shop_auth_id',
            'shop_login_method',
            'shop_pending_login',
            'shop_redirect_after_login'
        ]);
    
        // Regenerate session ID
        session()->regenerate(true);
    
        return redirect()
            ->to(site_url('shop/login'))
            ->with('success', 'You have been logged out successfully.');
    }




}
