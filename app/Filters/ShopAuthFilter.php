<?php

namespace App\Filters;

use App\Models\ShopCustomerAuthModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ShopAuthFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        $session = session();

        $loggedIn = $session->get('shop_customer_logged_in');
        $customerId = $session->get('shop_customer_id');
        $authId = $session->get('shop_auth_id');

        // Basic session validation
        if (
            !$loggedIn ||
            empty($customerId) ||
            empty($authId)
        ) {
            return $this->redirectToLogin($request);
        }

        // Validate online authentication account
        $authModel = new ShopCustomerAuthModel();

        $account = $authModel
            ->where('auth_id', $authId)
            ->where('customer_id', $customerId)
            ->where('status', 'active')
            ->first();

        if (!$account) {

            $session->remove([
                'shop_customer_logged_in',
                'shop_customer_id',
                'shop_auth_id',
                'shop_login_method'
            ]);

            $session->regenerate(true);

            return $this->redirectToLogin($request);
        }

        return null;
    }

    /**
     * Redirect unauthenticated customer to login.
     */
    private function redirectToLogin(
        RequestInterface $request
    ) {
        $session = session();

        // Store requested URL for post-login redirect
        $session->set(
            'shop_redirect_after_login',
            current_url()
        );

        // AJAX request
        if ($request->isAJAX()) {

            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'আপনাকে Checkout করতে Login করতে হবে।',
                    'redirect' => site_url('shop/login'),
                    'csrfHash' => csrf_hash()
                ]);
        }

        // Normal browser request
        return redirect()->to(
            site_url('shop/login')
        );
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // No action required
    }
}
