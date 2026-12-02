<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;

class OnlineOrderController extends BaseController
{
    public function placeOrder()
    {
        $db = Database::connect();

       // $data = $this->request->getJSON(true);
        $data = $this->request->getPost();





        // $name = $data['name'] ?? '';
        // $phone = $data['phone'] ?? '';
        // $email = $data['email'] ?? '';
        
        // $items = $data['items'] ?? [];
        
        // echo '<pre>';
        // print_r($data);
        // exit;










        if (empty($data['name']) || empty($data['phone']) || empty($data['items'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Customer information and cart items are required.'
            ])->setStatusCode(422);
        }

        $db->transBegin();

        try {
            // 1. Insert Customer
            $db->table('customer')->insert([
                'customer_name' => $data['name'],
                'phone'         => $data['phone'],
                'address'       => $data['address'] ?? '',
                'status'        => 'active'
            ]);

            $customerId = $db->insertID();

            // 2. Generate Invoice
            $invoice = 'WEB' . date('YmdHis') . rand(100, 999);

            // 3. Calculate Total
            // NOTE: Replace this with server-side product price lookup
            $grandTotal = 0;

            foreach ($data['items'] as $item) {
                $grandTotal += (float)$item['unit_price'] * (float)$item['quantity'];
            }

            // 4. Insert Sales
            $db->table('sales')->insert([
                'sales_invoice'       => $invoice,
                'customer_id'         => $customerId,
                'sales_date'          => date('Y-m-d H:i:s'),
                'payment_type'        => 'Cash',
                'product_discount'    => 0,
                'product_vat'         => 0,
                'other_charge_on_all' => 0,
                'grand_total'         => $grandTotal,
                'paid_amount'         => 0,
                'payment_status'      => 'Due',
                'seller_id'           => null
            ]);

            $salesId = $db->insertID();

            // 5. Insert Sales Details
            foreach ($data['items'] as $item) {

                $quantity = (float)$item['quantity'];
                $price = (float)$item['unit_price'];
                $total = $quantity * $price;

                $db->table('sales_details')->insert([
                    'sales_id'              => $salesId,
                    'product_id'            => $item['product_id'],
                    'product_quantity_sold' => $quantity,
                    'returned_qty'          => 0,
                    'unit_price'            => $price,
                    'total_sale_price'      => $total,
                    'total_buy_price'       => 0
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Order successfully placed.',
                'sales_id' => $salesId,
                'invoice' => $invoice
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'Online order error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Unable to place order. Please try again.'
            ])->setStatusCode(500);
        }
    }



    public function success($salesId)
{
    $db = \Config\Database::connect();

    $order = $db->table('sales')
        ->where('sales_id', $salesId)
        ->get()
        ->getRowArray();

    if (!$order) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('shop/success', [
        'order' => $order
    ]);
}
}
