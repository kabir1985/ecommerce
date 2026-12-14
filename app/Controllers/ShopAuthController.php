<?php
namespace App\Controllers;


use Config\Database;
use App\Models\ShopCustomerAuthModel;
use App\Models\ShopLoginOtpModel;
use App\Libraries\Sms\HttpSmsGateway;
use CodeIgniter\Controller;
use Google\Client as GoogleClient;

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
        $this->otpModel = new ShopLoginOtpModel();
        $this->db = \Config\Database::connect();
    }

    // ========================================
    // JSON RESPONSE
    // ========================================

    private function jsonResponse($status, $message, $extra = [])
    {
        return $this->response->setJSON(array_merge([
            'status' => (bool) $status,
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



    public function googleLogin()
    {
        $credential = trim(
            (string) $this->request->getPost('credential')
        );

        if ($credential === '') {
            return $this->jsonResponse(
                false,
                'Google credential পাওয়া যায়নি।'
            );
        }

        $clientId = env('GOOGLE_CLIENT_ID');

        if (empty($clientId)) {
            log_message('error', 'Google Client ID is missing.');

            return $this->jsonResponse(
                false,
                'Google Login configuration পাওয়া যায়নি।'
            );
        }

        try {
            // 1. Verify Google ID Token
            $googleClient = new GoogleClient([
                'client_id' => $clientId
            ]);

            $payload = $googleClient->verifyIdToken($credential);

            if (!$payload) {
                return $this->jsonResponse(
                    false,
                    'Google verification failed। আবার চেষ্টা করুন।'
                );
            }

            $googleId = $payload['sub'] ?? '';
            $email = strtolower(trim($payload['email'] ?? ''));
            $emailVerified = $payload['email_verified'] ?? false;
            $name = trim($payload['name'] ?? '');

            if (
                $googleId === '' ||
                strlen($googleId) > 100 ||
                !$email ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                $emailVerified !== true
            ) {
                return $this->jsonResponse(
                    false,
                    'Google account verified নয়।'
                );
            }

            $this->db->transBegin();

            // 2. Find account using immutable Google ID
            $auth = $this->db->table('shop_customer_auth')
                ->where('google_id', $googleId)
                ->get()
                ->getRowArray();

            if ($auth) {

                if ($auth['status'] !== 'active') {
                    throw new \RuntimeException(
                        'Account inactive.'
                    );
                }

                $customerId = $auth['customer_id'];
                $authId = $auth['auth_id'];

            } else {

                // 3. Check existing account using verified email
                $auth = $this->db->table('shop_customer_auth')
                    ->where('email', $email)
                    ->get()
                    ->getRowArray();

                if ($auth) {

                    if ($auth['status'] !== 'active') {
                        throw new \RuntimeException(
                            'Existing account inactive.'
                        );
                    }

                    // Never silently link an unverified email account
                    if ((int) $auth['email_verified'] !== 1) {
                        throw new \RuntimeException(
                            'EMAIL_NOT_VERIFIED'
                        );
                    }

                    if (
                        !empty($auth['google_id']) &&
                        $auth['google_id'] !== $googleId
                    ) {
                        throw new \RuntimeException(
                            'Another Google account is already linked.'
                        );
                    }

                    // Link Google to existing online account
                    $this->authModel->update(
                        $auth['auth_id'],
                        [
                            'google_id' => $googleId,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );

                    $customerId = $auth['customer_id'];
                    $authId = $auth['auth_id'];

                } else {

                    // 4. Create new online customer
                    $this->db->table('customer')->insert([
                        'customer_group_id' => null,
                        'customer_name' => $name !== ''
                            ? $name
                            : 'GHOR SAJI Customer',
                        'phone' => null,
                        'address' => null,
                        'status' => 1
                    ]);

                    $customerId = $this->db->insertID();

                    if (!$customerId) {
                        throw new \RuntimeException(
                            'Customer creation failed.'
                        );
                    }

                    // 5. Create online authentication account
                    $this->authModel->insert([
                        'customer_id' => $customerId,
                        'mobile' => null,
                        'email' => $email,
                        'password_hash' => null,
                        'google_id' => $googleId,
                        'facebook_id' => null,
                        'mobile_verified' => 0,
                        'email_verified' => 1,
                        'status' => 'active',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                    $authId = $this->authModel->getInsertID();

                    if (!$authId) {
                        throw new \RuntimeException(
                            'Authentication account creation failed.'
                        );
                    }
                }
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $this->db->transCommit();

            // 6. Create secure login session
            session()->regenerate(true);

            session()->set([
                'shop_customer_logged_in' => true,
                'shop_customer_id' => $customerId,
                'shop_auth_id' => $authId,
                'shop_login_method' => 'google'
            ]);

            session()->remove('shop_pending_login');

            // 7. Redirect to previous destination
            $redirectUrl = $this->getLoginRedirect();

            return $this->jsonResponse(
                true,
                'Google Login Successful!',
                [
                    'redirect' => $redirectUrl
                ]
            );

        } catch (\Throwable $e) {

            $this->db->transRollback();

            log_message(
                'error',
                'GHOR SAJI Google Login Error: ' .
                $e->getMessage()
            );

            if ($e->getMessage() === 'EMAIL_NOT_VERIFIED') {
                return $this->jsonResponse(
                    false,
                    'এই Email দিয়ে আগে Email OTP Login করে verification সম্পন্ন করুন।'
                );
            }

            return $this->jsonResponse(
                false,
                'Google Login সম্পন্ন হয়নি। আবার চেষ্টা করুন।'
            );
        }
    }




    /**
     * Facebook Login
     */
    public function facebookLogin()
    {
        $accessToken = trim(
            (string) $this->request->getPost('access_token')
        );

        if ($accessToken === '' || strlen($accessToken) > 5000) {
            return $this->jsonResponse(
                false,
                'Facebook Access Token পাওয়া যায়নি।'
            );
        }

        $appId = trim((string) env('FACEBOOK_APP_ID'));
        $appSecret = trim((string) env('FACEBOOK_APP_SECRET'));
        $version = trim((string) env('FACEBOOK_GRAPH_VERSION'));

        if ($appId === '' || $appSecret === '') {
            log_message('error', 'Facebook credentials missing.');

            return $this->jsonResponse(
                false,
                'Facebook Login configuration পাওয়া যায়নি।'
            );
        }

        $version = $version !== '' ? $version : 'v27.0';

        $transactionStarted = false;

        try {
            /*
             * 1. Verify token using Meta Debug Token API
             */
            $appAccessToken = $appId . '|' . $appSecret;

            $debug = $this->facebookGraphGet(
                '/' . $version . '/debug_token',
                [
                    'input_token' => $accessToken,
                    'access_token' => $appAccessToken
                ]
            );

            $tokenData = $debug['data'] ?? [];

            if (
                empty($tokenData['is_valid']) ||
                (string) ($tokenData['app_id'] ?? '') !== $appId ||
                empty($tokenData['user_id'])
            ) {
                return $this->jsonResponse(
                    false,
                    'Facebook Token invalid বা expired। আবার Login করুন।'
                );
            }

            $facebookId = (string) $tokenData['user_id'];

            /*
             * 2. Check required permission
             */
            $scopes = $tokenData['scopes'] ?? [];

            if (!in_array('public_profile', $scopes, true)) {
                return $this->jsonResponse(
                    false,
                    'Facebook profile permission পাওয়া যায়নি।'
                );
            }

            /*
             * 3. Fetch Facebook profile
             */
            $appSecretProof = hash_hmac(
                'sha256',
                $accessToken,
                $appSecret
            );

            $profile = $this->facebookGraphGet(
                '/' . $version . '/me',
                [
                    'fields' => 'id,name,email',
                    'access_token' => $accessToken,
                    'appsecret_proof' => $appSecretProof
                ]
            );

            if (
                empty($profile['id']) ||
                (string) $profile['id'] !== $facebookId
            ) {
                throw new \RuntimeException(
                    'Facebook profile verification failed.'
                );
            }

            $name = trim((string) ($profile['name'] ?? ''));

            $email = strtolower(
                trim((string) ($profile['email'] ?? ''))
            );

            if (
                $email !== '' &&
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $email = '';
            }

            /*
             * 4. Database transaction
             */
            $this->db->transBegin();
            $transactionStarted = true;

            // Find existing Facebook account
            $auth = $this->db->table('shop_customer_auth')
                ->where('facebook_id', $facebookId)
                ->get()
                ->getRowArray();

            if ($auth) {

                if ($auth['status'] !== 'active') {
                    throw new \RuntimeException(
                        'FACEBOOK_ACCOUNT_INACTIVE'
                    );
                }

                $customerId = $auth['customer_id'];
                $authId = $auth['auth_id'];

            } else {

                /*
                 * 5. Match existing verified email account
                 */
                $auth = null;

                if ($email !== '') {
                    $auth = $this->db->table('shop_customer_auth')
                        ->where('email', $email)
                        ->get()
                        ->getRowArray();
                }

                if ($auth) {

                    if ($auth['status'] !== 'active') {
                        throw new \RuntimeException(
                            'EXISTING_ACCOUNT_INACTIVE'
                        );
                    }

                    if ((int) $auth['email_verified'] !== 1) {
                        throw new \RuntimeException(
                            'EMAIL_NOT_VERIFIED'
                        );
                    }

                    if (
                        !empty($auth['facebook_id']) &&
                        $auth['facebook_id'] !== $facebookId
                    ) {
                        throw new \RuntimeException(
                            'FACEBOOK_ALREADY_LINKED'
                        );
                    }

                    $updated = $this->authModel->update(
                        $auth['auth_id'],
                        [
                            'facebook_id' => $facebookId,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]
                    );

                    if (!$updated) {
                        throw new \RuntimeException(
                            'FACEBOOK_LINK_FAILED'
                        );
                    }

                    $customerId = $auth['customer_id'];
                    $authId = $auth['auth_id'];

                } else {

                    /*
                     * 6. Create new online customer
                     */
                    $this->db->table('customer')->insert([
                        'customer_group_id' => null,
                        'customer_name' => $name !== ''
                            ? $name
                            : 'GHOR SAJI Customer',
                        'phone' => null,
                        'address' => null,
                        'status' => 1
                    ]);

                    $customerId = $this->db->insertID();

                    if (!$customerId) {
                        throw new \RuntimeException(
                            'CUSTOMER_CREATE_FAILED'
                        );
                    }

                    $this->authModel->insert([
                        'customer_id' => $customerId,
                        'mobile' => null,
                        'email' => $email !== '' ? $email : null,
                        'password_hash' => null,
                        'google_id' => null,
                        'facebook_id' => $facebookId,
                        'mobile_verified' => 0,
                        'email_verified' => 0,
                        'status' => 'active',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                    $authId = $this->authModel->getInsertID();

                    if (!$authId) {
                        throw new \RuntimeException(
                            'AUTH_CREATE_FAILED'
                        );
                    }
                }
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'DATABASE_TRANSACTION_FAILED'
                );
            }

            $this->db->transCommit();
            $transactionStarted = false;

            /*
             * 7. Establish customer session
             */
            session()->regenerate(true);

            session()->set([
                'shop_customer_logged_in' => true,
                'shop_customer_id' => $customerId,
                'shop_auth_id' => $authId,
                'shop_login_method' => 'facebook'
            ]);

            session()->remove('shop_pending_login');

            $redirectUrl = $this->getLoginRedirect();

            return $this->jsonResponse(
                true,
                'Facebook Login Successful!',
                [
                    'redirect' => $redirectUrl
                ]
            );

        } catch (\Throwable $e) {

            if ($transactionStarted) {
                $this->db->transRollback();
            }

            log_message(
                'error',
                'GHOR SAJI Facebook Login Error: ' . $e->getMessage()
            );

            $error = $e->getMessage();

            $messages = [
                'EMAIL_NOT_VERIFIED' =>
                    'এই Email দিয়ে আগে Email OTP Login করে verification সম্পন্ন করুন।',

                'FACEBOOK_ALREADY_LINKED' =>
                    'এই Email Account অন্য একটি Facebook Account-এর সঙ্গে যুক্ত।',

                'FACEBOOK_ACCOUNT_INACTIVE' =>
                    'আপনার Facebook Account-এর Shop Account inactive।',

                'EXISTING_ACCOUNT_INACTIVE' =>
                    'আপনার existing Customer Account inactive।'
            ];

            return $this->jsonResponse(
                false,
                $messages[$error] ??
                'Facebook Login সম্পন্ন হয়নি। আবার চেষ্টা করুন।'
            );
        }
    }


    /**
     * Secure Facebook Graph API GET request
     */
    private function facebookGraphGet($endpoint, array $params)
    {
        $url = 'https://graph.facebook.com' . $endpoint
            . '?' . http_build_query($params);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false || $curlError !== '') {
            throw new \RuntimeException(
                'Facebook API connection failed.'
            );
        }

        $data = json_decode($response, true);

        if (
            $httpCode !== 200 ||
            !is_array($data) ||
            isset($data['error'])
        ) {
            throw new \RuntimeException(
                'Facebook API verification failed.'
            );
        }

        return $data;
    }


    // ========================================
// CUSTOMER ACCOUNT DASHBOARD
// ========================================



public function account()
{
    // =========================================
    // 1. CUSTOMER LOGIN CHECK
    // =========================================

    $session = session();

    $customerId = (int) $session->get('shop_customer_id');

    if (
        !$session->get('shop_customer_logged_in') ||
        $customerId <= 0
    ) {
        return redirect()->to(site_url('shop/login'));
    }

    $db = Database::connect();

    // =========================================
    // 2. CUSTOMER PROFILE
    // =========================================

    $customer = $db->table('customer c')
        ->select([
            'c.customer_id',
            'c.customer_name',
            'c.phone',
            'c.address',
            'c.city',
            'c.postcode',
            'c.status',
            'a.email AS login_email',
            'a.mobile AS login_mobile'
        ])
        ->join(
            'shop_customer_auth a',
            'a.customer_id = c.customer_id',
            'inner'
        )
        ->where('c.customer_id', $customerId)
        ->where('c.status', 1)
        ->where('a.status', 'active')
        ->get()
        ->getRowArray();

    if (!$customer) {
        $session->remove([
            'shop_customer_logged_in',
            'shop_customer_id',
            'shop_auth_id',
            'shop_login_method'
        ]);

        return redirect()->to(site_url('shop/login'))
            ->with('error', 'Please login to continue.');
    }

    // =========================================
    // 3. ONLINE ORDER BASE QUERY
    // Only WEB invoices are included.
    // =========================================

    $onlineOrders = function () use ($db, $customerId) {

        return $db->table('sales')
            ->where('customer_id', $customerId)
            ->like('sales_invoice', 'WEB', 'after');
    };

    // =========================================
    // 4. TOTAL ORDERS
    // =========================================

    $totalOrders = $onlineOrders()
        ->countAllResults();

    // =========================================
    // 5. PENDING ORDERS
    // =========================================

    $pendingOrders = $onlineOrders()
        ->where('order_status', 'Pending')
        ->countAllResults();

    // =========================================
    // 6. COMPLETED ORDERS
    // =========================================

    $completedOrders = $onlineOrders()
        ->where('order_status', 'Completed')
        ->countAllResults();

    // =========================================
    // 7. RECENT ONLINE ORDERS
    // =========================================

    $recentOrders = $db->table('sales s')
        ->select([
            's.sales_id',
            's.sales_invoice',
            's.sales_date',
            's.grand_total',
            's.payment_type',
            's.payment_status',
            's.order_status',

            'd.is_gift',
            'd.gift_recipient_name',
            'd.gift_recipient_phone',
            'd.gift_delivery_address'
        ])
        ->join(
            'online_order_delivery d',
            'd.sales_id = s.sales_id',
            'left'
        )
        ->where('s.customer_id', $customerId)
        ->like('s.sales_invoice', 'WEB', 'after')
        ->orderBy('s.sales_id', 'DESC')
        ->limit(5)
        ->get()
        ->getResultArray();

    // =========================================
    // 8. DASHBOARD DATA
    // =========================================

    $data = [
        'title'           => 'My Account | GHOR SAJI',

        'customer'        => $customer,

        'totalOrders'     => $totalOrders,
        'pendingOrders'   => $pendingOrders,
        'completedOrders' => $completedOrders,

        'recentOrders'    => $recentOrders
    ];

    return view('shop/account', $data);
}

    // ========================================
// CUSTOMER PROFILE
// ========================================

    public function profile()
    {
        $customerId = session()->get('shop_customer_id');

        if (!$customerId) {
            return redirect()->to(site_url('shop/login'));
        }

        $customer = $this->db->table('customer c')
            ->select('
            c.customer_id,
            c.customer_name,
            c.phone,
            c.address,
            c.status AS customer_status,
            c.created_at,
            a.mobile,
            a.email,
            a.mobile_verified,
            a.email_verified,
            a.status AS auth_status
        ')
            ->join(
                'shop_customer_auth a',
                'a.customer_id = c.customer_id',
                'left'
            )
            ->where('c.customer_id', $customerId)
            ->get()
            ->getRowArray();

        if (!$customer || (int) $customer['customer_status'] !== 1) {
            return redirect()->to(site_url('shop/login'))
                ->with('error', 'Customer Account পাওয়া যায়নি।');
        }

        if (($customer['auth_status'] ?? '') !== 'active') {
            return redirect()->to(site_url('shop/login'))
                ->with('error', 'Online Account সক্রিয় নেই।');
        }

        return view('shop/profile', [
            'title' => 'My Profile | GHOR SAJI',
            'customer' => $customer
        ]);
    }


    // ========================================
// UPDATE CUSTOMER PROFILE
// Only Name and Address are editable
// ========================================

    public function updateProfile()
    {
        if (!$this->request->is('post')) {
            return redirect()->to(site_url('shop/profile'));
        }

        $customerId = session()->get('shop_customer_id');

        if (!$customerId) {
            return redirect()->to(site_url('shop/login'));
        }

        $name = trim((string) $this->request->getPost('customer_name'));
        $address = trim((string) $this->request->getPost('address'));

        $validation = \Config\Services::validation();

        $rules = [
            'customer_name' => [
                'label' => 'Customer Name',
                'rules' => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required' => 'আপনার নাম লিখুন।',
                    'min_length' => 'নাম কমপক্ষে ২ অক্ষরের হতে হবে।',
                    'max_length' => 'নাম সর্বোচ্চ ১০০ অক্ষরের হতে পারবে।'
                ]
            ],
            'address' => [
                'label' => 'Address',
                'rules' => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'ঠিকানা সর্বোচ্চ ২৫৫ অক্ষরের হতে পারবে।'
                ]
            ]
        ];

        if (
            !$validation->setRules($rules)->run([
                'customer_name' => $name,
                'address' => $address
            ])
        ) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        // Confirm this customer has an active online account.
        $account = $this->db->table('shop_customer_auth')
            ->select('auth_id')
            ->where('customer_id', $customerId)
            ->where('status', 'active')
            ->get()
            ->getRowArray();

        if (!$account) {
            return redirect()->to(site_url('shop/login'))
                ->with('error', 'আপনার Online Account সক্রিয় নেই।');
        }

        $updated = $this->db->table('customer')
            ->where('customer_id', $customerId)
            ->where('status', 1)
            ->update([
                'customer_name' => $name,
                'address' => $address
            ]);

        if (!$updated && $this->db->error()['code'] !== 0) {
            log_message(
                'error',
                'GHOR SAJI Profile Update Error: ' .
                json_encode($this->db->error())
            );

            return redirect()->back()
                ->withInput()
                ->with('error', 'Profile Update করা যায়নি। আবার চেষ্টা করুন।');
        }

        return redirect()->to(site_url('shop/profile'))
            ->with('success', 'আপনার Profile সফলভাবে Update হয়েছে।');
    }


}
