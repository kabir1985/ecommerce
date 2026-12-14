<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;

class OnlineOrderController extends BaseController
{
    private const ONLINE_SYSTEM_USER_ID = 30;

    /**
     * Return JSON response.
     */
    private function jsonResponse(
        bool $status,
        string $message,
        int $httpCode = 200,
        array $extra = []
    ) {
        return $this->response
            ->setStatusCode($httpCode)
            ->setJSON(array_merge([
                'status'  => $status,
                'message' => $message
            ], $extra));
    }

    /**
     * Verify online customer session and active account.
     */
    private function getLoggedInCustomer()
    {
        $customerId = (int) session()->get('shop_customer_id');

        if (
            !session()->get('shop_customer_logged_in') ||
            $customerId <= 0
        ) {
            return null;
        }

        $db = Database::connect();

        return $db->table('customer c')
            ->select('
                c.customer_id,
                c.customer_name,
                c.phone,
                c.address,
                c.city,
                c.postcode,
                a.auth_id,
                a.mobile AS login_mobile,
                a.email AS login_email
            ')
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
    }

    /**
     * Customer Profile API.
     *
     * GET: online-order/profile
     */

/**
 * Customer Profile API.
 *
 * GET: online-order/profile
 */
public function profile()
{
    // Verify logged-in customer and active account
    $customer = $this->getLoggedInCustomer();

    if (!$customer) {
        return $this->jsonResponse(
            false,
            'Please login first.',
            401
        );
    }

    return $this->response->setJSON([
        'status' => true,
        'profile' => [
            'name'     => $customer['customer_name'] ?? '',
            'phone'    => $customer['phone'] ?? '',
            'email'    => $customer['login_email'] ?? '',
            'address'  => $customer['address'] ?? '',
            'city'     => $customer['city'] ?? '',
            'postcode' => $customer['postcode'] ?? ''
        ]
    ]);
}


    /**
     * Place online order.
     *
     * Stock is deducted immediately when the order is placed.
     */
    public function placeOrder()
    {
        $db = Database::connect();

        /*
        |--------------------------------------------------------------------------
        | 1. Customer Login Verification
        |--------------------------------------------------------------------------
        */

        $customer = $this->getLoggedInCustomer();

        if (!$customer) {
            return $this->jsonResponse(
                false,
                'Please login before placing an order.',
                401
            );
        }

        $customerId = (int) $customer['customer_id'];

        /*
        |--------------------------------------------------------------------------
        | 2. Get Checkout Data
        |--------------------------------------------------------------------------
        */

        $data = $this->request->getPost();

        /*
        |--------------------------------------------------------------------------
        | 3. Validate Customer Delivery Information
        |--------------------------------------------------------------------------
        */

        $customerName = trim($data['name'] ?? '');
        $deliveryPhone = trim($data['phone'] ?? '');
        $deliveryEmail = trim($data['email'] ?? '');
        $address = trim($data['address'] ?? '');
        $city = trim($data['city'] ?? '');
        $postcode = trim($data['postcode'] ?? '');

        if (
            $customerName === '' ||
            mb_strlen($customerName) > 100
        ) {
            return $this->jsonResponse(
                false,
                'Please enter a valid customer name.',
                422
            );
        }

        if (
            !preg_match('/^[0-9+ -]{8,20}$/', $deliveryPhone)
        ) {
            return $this->jsonResponse(
                false,
                'Please enter a valid delivery mobile number.',
                422
            );
        }

        if (
            $address === '' ||
            mb_strlen($address) > 255
        ) {
            return $this->jsonResponse(
                false,
                'Please enter a valid delivery address.',
                422
            );
        }

        if (
            $city === '' ||
            mb_strlen($city) > 100
        ) {
            return $this->jsonResponse(
                false,
                'Please enter your city.',
                422
            );
        }

        if (mb_strlen($postcode) > 20) {
            return $this->jsonResponse(
                false,
                'Invalid postcode.',
                422
            );
        }

        if (
            $deliveryEmail !== '' &&
            (
                !filter_var($deliveryEmail, FILTER_VALIDATE_EMAIL) ||
                mb_strlen($deliveryEmail) > 150
            )
        ) {
            return $this->jsonResponse(
                false,
                'Please enter a valid email address.',
                422
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Validate Gift Order
        |--------------------------------------------------------------------------
        */

        $isGift = isset($data['is_gift']) &&
            (string) $data['is_gift'] === '1';

        $giftName = null;
        $giftPhone = null;
        $giftAddress = null;
        $giftMessage = null;
        $giftWrapping = 0;

        if ($isGift) {

            $giftName = trim($data['gift_name'] ?? '');
            $giftPhone = trim($data['gift_phone'] ?? '');
            $giftAddress = trim($data['gift_address'] ?? '');
            $giftMessage = trim($data['gift_message'] ?? '');

            $giftWrapping = (
                isset($data['gift_wrapping']) &&
                (string) $data['gift_wrapping'] === '1'
            ) ? 1 : 0;

            if (
                $giftName === '' ||
                mb_strlen($giftName) > 100
            ) {
                return $this->jsonResponse(
                    false,
                    'Please enter the gift recipient name.',
                    422
                );
            }

            if (
                !preg_match('/^[0-9+ -]{8,20}$/', $giftPhone)
            ) {
                return $this->jsonResponse(
                    false,
                    'Please enter a valid recipient mobile number.',
                    422
                );
            }

            if (
                $giftAddress === '' ||
                mb_strlen($giftAddress) > 500
            ) {
                return $this->jsonResponse(
                    false,
                    'Please enter the gift delivery address.',
                    422
                );
            }

            if (mb_strlen($giftMessage) > 5000) {
                return $this->jsonResponse(
                    false,
                    'Gift message is too long.',
                    422
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Validate Payment Type
        |--------------------------------------------------------------------------
        |
        | Normal Order: Cash on Delivery only.
        | Gift Order: bKash only.
        |
        | Database payment_type:
        | Cash / Bkash
        |
        */

        $submittedPayment = trim($data['payment'] ?? '');

        if ($isGift) {

            if (strcasecmp($submittedPayment, 'bKash') !== 0) {
                return $this->jsonResponse(
                    false,
                    'Gift orders must be paid through bKash.',
                    422
                );
            }

            $paymentType = 'Bkash';

        } else {

            if (
                !in_array(
                    $submittedPayment,
                    ['Cash on Delivery', 'Cash'],
                    true
                )
            ) {
                return $this->jsonResponse(
                    false,
                    'Please select Cash on Delivery.',
                    422
                );
            }

            $paymentType = 'Cash';
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Validate Cart
        |--------------------------------------------------------------------------
        */

        if (
            empty($data['items']) ||
            !is_array($data['items'])
        ) {
            return $this->jsonResponse(
                false,
                'Your shopping cart is empty.',
                422
            );
        }

        $cartItems = [];

        foreach ($data['items'] as $item) {

            if (
                !is_array($item) ||
                !isset($item['product_id'], $item['quantity']) ||
                !is_numeric($item['product_id']) ||
                !is_numeric($item['quantity'])
            ) {
                return $this->jsonResponse(
                    false,
                    'Invalid cart item information.',
                    422
                );
            }

            $productId = filter_var(
                $item['product_id'],
                FILTER_VALIDATE_INT
            );

            $quantity = (float) $item['quantity'];

            if (
                !$productId ||
                $productId <= 0 ||
                !is_finite($quantity) ||
                $quantity <= 0 ||
                $quantity > 10000 ||
                round($quantity, 2) != $quantity
            ) {
                return $this->jsonResponse(
                    false,
                    'Invalid product quantity.',
                    422
                );
            }

            $cartItems[$productId] =
                ($cartItems[$productId] ?? 0) + $quantity;

            if (
                $cartItems[$productId] > 10000 ||
                round($cartItems[$productId], 2)
                    != $cartItems[$productId]
            ) {
                return $this->jsonResponse(
                    false,
                    'Invalid combined product quantity.',
                    422
                );
            }
        }

        if (empty($cartItems)) {
            return $this->jsonResponse(
                false,
                'Your shopping cart is empty.',
                422
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Start Database Transaction
        |--------------------------------------------------------------------------
        */

        $db->transBegin();

        try {

            $productIds = array_keys($cartItems);

            /*
            |--------------------------------------------------------------------------
            | 8. Lock Product Rows
            |--------------------------------------------------------------------------
            */

            $lockQuery = $db->table('products')
                ->select('product_id')
                ->whereIn('product_id', $productIds)
                ->orderBy('product_id', 'ASC')
                ->getCompiledSelect();

            $db->query($lockQuery . ' FOR UPDATE');

            /*
            |--------------------------------------------------------------------------
            | 9. Get POS Selling Price and Current Stock
            |--------------------------------------------------------------------------
            */

            $idList = implode(
                ',',
                array_map('intval', $productIds)
            );

            $sql = "
                SELECT
                    p.product_id,
                    p.product_name,

                    COALESCE(
                        NULLIF(
                            (
                                SELECT pos.selling_unit_price
                                FROM product_opening_stock pos
                                WHERE pos.product_id = p.product_id
                                  AND pos.status = 'active'
                                ORDER BY
                                    pos.stock_date DESC,
                                    pos.opening_stock_id DESC
                                LIMIT 1
                            ),
                            0
                        ),
                        NULLIF(
                            (
                                SELECT ppd.selling_unit_price
                                FROM product_purchase_details ppd
                                INNER JOIN product_purchase pp
                                    ON pp.purchase_id = ppd.purchase_id
                                WHERE ppd.product_id = p.product_id
                                  AND pp.status = 'active'
                                ORDER BY
                                    pp.purchase_date DESC,
                                    pp.purchase_id DESC,
                                    ppd.purchase_details_id DESC
                                LIMIT 1
                            ),
                            0
                        ),
                        0
                    ) AS selling_unit_price,

                    COALESCE(
                        (
                            SELECT SUM(
                                COALESCE(sl.qty_in, 0)
                                - COALESCE(sl.qty_out, 0)
                            )
                            FROM stock_ledger sl
                            WHERE sl.product_id = p.product_id
                        ),
                        0
                    ) AS total_stock,

                    COALESCE(
                        (
                            SELECT sl.unit_cost
                            FROM stock_ledger sl
                            WHERE sl.product_id = p.product_id
                            ORDER BY
                                sl.transaction_date DESC,
                                sl.stock_ledger_id DESC
                            LIMIT 1
                        ),
                        0
                    ) AS unit_cost

                FROM products p

                WHERE p.product_id IN ($idList)
                  AND p.status = 'active'

                ORDER BY p.product_id ASC
            ";

            $products = $db->query($sql)->getResultArray();

            $productMap = [];

            foreach ($products as $product) {
                $productMap[(int) $product['product_id']] = $product;
            }

            if (count($productMap) !== count($productIds)) {
                throw new \RuntimeException(
                    'One or more products are unavailable.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 10. Validate Stock and Calculate Order
            |--------------------------------------------------------------------------
            */

            $grandTotal = 0;
            $orderDetails = [];
            $stockEntries = [];

            foreach ($cartItems as $productId => $quantity) {

                $product = $productMap[$productId];

                $price = (float) $product['selling_unit_price'];
                $availableStock = (float) $product['total_stock'];
                $unitCost = (float) $product['unit_cost'];

                if (!is_finite($price) || $price <= 0) {
                    throw new \RuntimeException(
                        'Selling price unavailable for '
                        . $product['product_name']
                    );
                }

                if (
                    !is_finite($availableStock) ||
                    $availableStock < $quantity
                ) {
                    throw new \RuntimeException(
                        'Insufficient stock for '
                        . $product['product_name']
                        . '. Available: '
                        . number_format($availableStock, 2)
                    );
                }

                $lineTotal = round($price * $quantity, 2);

                $grandTotal = round(
                    $grandTotal + $lineTotal,
                    2
                );

                $orderDetails[] = [
                    'product_id'            => $productId,
                    'product_quantity_sold' => $quantity,
                    'returned_qty'          => 0,
                    'unit_price'            => $price,
                    'total_sale_price'      => $lineTotal,
                    'total_buy_price'       => round(
                        $unitCost * $quantity,
                        2
                    )
                ];

                $stockEntries[] = [
                    'product_id' => $productId,
                    'quantity'   => $quantity,
                    'balance'    => round(
                        $availableStock - $quantity,
                        2
                    ),
                    'unit_cost'  => $unitCost
                ];
            }

            if ($grandTotal <= 0) {
                throw new \RuntimeException(
                    'Invalid order total.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 11. Generate Invoice
            |--------------------------------------------------------------------------
            */

            $invoice = null;

            for ($attempt = 0; $attempt < 5; $attempt++) {

                $candidate = 'WEB'
                    . date('YmdHis')
                    . random_int(1000, 9999);

                $exists = $db->table('sales')
                    ->where('sales_invoice', $candidate)
                    ->countAllResults();

                if (!$exists) {
                    $invoice = $candidate;
                    break;
                }
            }

            if (!$invoice) {
                throw new \RuntimeException(
                    'Unable to generate order invoice.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 12. Update Customer Profile
            |--------------------------------------------------------------------------
            |
            | Delivery Mobile is saved in customer.phone.
            | Login Mobile in shop_customer_auth.mobile is untouched.
            | Login Email in shop_customer_auth.email is untouched.
            |
            */

            $db->table('customer')
                ->where('customer_id', $customerId)
                ->update([
                    'customer_name' => $customerName,
                    'phone'         => $deliveryPhone,
                    'address'       => $address,
                    'city'          => $city,
                    'postcode'      => $postcode
                ]);

            /*
            |--------------------------------------------------------------------------
            | 13. Insert Sales
            |--------------------------------------------------------------------------
            */

            $db->table('sales')->insert([

                'sales_invoice'       => $invoice,
                'customer_id'         => $customerId,
                'sales_date'          => date('Y-m-d H:i:s'),
                'payment_type'        => $paymentType,
                'product_discount'    => 0,
                'product_vat'         => 0,
                'other_charge_on_all' => 0,
                'grand_total'         => $grandTotal,
                'paid_amount'         => 0,
                'payment_status'      => 'Due',
                'order_status'        => 'Pending',
                'seller_id'           => null

            ]);

            $salesId = $db->insertID();

            if (!$salesId) {
                throw new \RuntimeException(
                    'Unable to create sales record.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 14. Insert Sales Details
            |--------------------------------------------------------------------------
            */

            foreach ($orderDetails as $detail) {

                $detail['sales_id'] = $salesId;

                $db->table('sales_details')->insert($detail);
            }

            /*
            |--------------------------------------------------------------------------
            | 15. Create Customer Due
            |--------------------------------------------------------------------------
            */

            $db->table('customer_due')->insert([

                'customer_id' => $customerId,
                'sales_id'    => $salesId,
                'due_amount'  => $grandTotal,
                'paid_amount' => 0

            ]);

            /*
            |--------------------------------------------------------------------------
            | 16. Save Online Delivery Information
            |--------------------------------------------------------------------------
            */

            $db->table('online_order_delivery')->insert([

                'sales_id'             => $salesId,
                'customer_id'          => $customerId,
                'customer_name'        => $customerName,
                'delivery_phone'       => $deliveryPhone,
                'delivery_email'       => $deliveryEmail !== ''
                    ? $deliveryEmail
                    : ($customer['login_email'] ?? null),
                'delivery_address'     => $address,
                'city'                 => $city,
                'postcode'             => $postcode,

                'is_gift'              => $isGift ? 1 : 0,
                'gift_recipient_name'  => $giftName,
                'gift_recipient_phone' => $giftPhone,
                'gift_delivery_address'=> $giftAddress,
                'gift_message'         => $giftMessage,
                'gift_wrapping'        => $giftWrapping,

                'order_notes'          => trim($data['notes'] ?? '')

            ]);

            /*
            |--------------------------------------------------------------------------
            | 17. Deduct Stock Immediately
            |--------------------------------------------------------------------------
            |
            | Admin confirmation is NOT required for stock deduction.
            |
            */

            foreach ($stockEntries as $entry) {

                $db->table('stock_ledger')->insert([

                    'product_id'       => $entry['product_id'],
                    'transaction_type' => 'SALE',
                    'reference_id'     => $salesId,
                    'qty_in'           => 0,
                    'qty_out'          => $entry['quantity'],
                    'balance_qty'      => $entry['balance'],
                    'unit_cost'        => $entry['unit_cost'],
                    'transaction_date' => date('Y-m-d H:i:s'),
                    'remarks'          => 'GHOR SAJI Online Order: ' . $invoice,
                    'created_by'       => self::ONLINE_SYSTEM_USER_ID

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 18. Commit Transaction
            |--------------------------------------------------------------------------
            */

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            return $this->jsonResponse(
                true,
                'Order successfully placed.',
                200,
                [
                    'sales_id'    => $salesId,
                    'invoice'     => $invoice,
                    'grand_total' => number_format(
                        $grandTotal,
                        2,
                        '.',
                        ''
                    )
                ]
            );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'GHOR SAJI Online Order Error: '
                . $e->getMessage()
            );

            return $this->jsonResponse(
                false,
                'Unable to place order. Please try again.',
                500
            );
        }
    }

    /**
     * Customer order success page.
     */
    public function success($salesId)
    {
        $customerId = (int) session()->get('shop_customer_id');

        if (
            !session()->get('shop_customer_logged_in') ||
            $customerId <= 0
        ) {
            return redirect()->to(site_url('shop/login'));
        }

        $db = Database::connect();

        $order = $db->table('sales')
            ->where('sales_id', (int) $salesId)
            ->where('customer_id', $customerId)
            ->groupStart()
                ->like('sales_invoice', 'WEB', 'after')
                ->orLike('sales_invoice', 'Online', 'after')
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $details = $db->table('sales_details sd')
            ->select('
                sd.product_id,
                sd.product_quantity_sold,
                sd.unit_price,
                sd.total_sale_price,
                p.product_name,
                p.product_image
            ')
            ->join(
                'products p',
                'p.product_id = sd.product_id',
                'left'
            )
            ->where('sd.sales_id', (int) $salesId)
            ->get()
            ->getResultArray();

        return view('shop/success', [
            'order'   => $order,
            'details' => $details
        ]);
    }
}
