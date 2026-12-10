<?php
namespace App\Controllers;

use App\Models\CustomerDueModel;
use App\Models\CustomerGroupModel;
use App\Models\CustomerModel;
use App\Models\ProductBrandModel;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use App\Models\ProductSaleDetailsModel;
use App\Models\ProductSaleModel;
use App\Models\StockLedgerModel;

class ShopController extends BaseController
{
    protected ProductModel $products_object;
    protected ProductSaleModel $product_sale_object;
    protected ProductSaleDetailsModel $product_sale_details_object;
    protected ProductCategoryModel $productCategory_object;
    protected ProductBrandModel $ProductBrand_object;
    protected CustomerModel $customerModel_object;
    protected CustomerDueModel $customer_due_model_obj;
    protected CustomerGroupModel $customerGroupObject;
    protected StockLedgerModel $ledgerModel;
    protected \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->products_object = new ProductModel();
        $this->product_sale_object = new ProductSaleModel();
        $this->product_sale_details_object = new ProductSaleDetailsModel();
        $this->productCategory_object = new ProductCategoryModel();
        $this->ProductBrand_object = new ProductBrandModel();
        $this->customerModel_object = new CustomerModel();
        $this->customer_due_model_obj = new CustomerDueModel();
        $this->customerGroupObject = new CustomerGroupModel();
        $this->ledgerModel = new StockLedgerModel();
        $this->db = \Config\Database::connect();
    }



    public function index()
    {

        $data['product_category_show'] = $this->productCategory_object
            ->orderBy('category_name', 'ASC')
            ->findAll();

        $data['productList'] = $this->products_object->getProductList();

        // echo "<pre>";
        // print_r($data['productList']);
        // echo "</pre>";

        // exit();

        $data['product_brand_show'] = $this->ProductBrand_object->findAll();
        $data['customer_show'] = $this->customerModel_object->findAll();
        $data['customer_group_show'] = $this->customerGroupObject->findAll();

        return view('shopMainView', $data);
    }


    public function productDetails($slug)
    {
        // =========================================
        // GET ACTIVE PRODUCT LIST
        // =========================================
    
        $productList = $this->products_object->getProductList();
    
        $product = null;
    
        foreach ($productList as $row) {
    
            if (
                isset($row['product_slug']) &&
                $row['product_slug'] === $slug
            ) {
                $product = $row;
                break;
            }
        }
    
    
        // =========================================
        // PRODUCT NOT FOUND
        // =========================================
    
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Product not found'
            );
        }
    
    
        // =========================================
        // GET PRODUCT ID
        // =========================================
    
        $productId = $product['product_id'];
    
    
        // =========================================
        // FETCH MULTIPLE PRODUCT IMAGES
        // =========================================
    
        $product['product_images'] = $this->products_object
            ->getProductImages($productId);
    
    
        // =========================================
        // FALLBACK TO LEGACY PRODUCT IMAGE
        // =========================================
    
        if (
            empty($product['product_images']) &&
            !empty($product['product_image']) &&
            $product['product_image'] !== 'default-medicine.png'
        ) {
    
            $product['product_images'] = [
                [
                    'image_id'   => 0,
                    'product_id' => $productId,
                    'image_name' => $product['product_image'],
                    'is_primary' => 1,
                    'sort_order' => 1
                ]
            ];
    
        }
    
    
        // =========================================
        // FETCH PRODUCT SPECIFICATIONS
        // =========================================
    
        $productSpecifications = $this->products_object
            ->getProductSpecifications($productId);
    
    
        // =========================================
        // RETURN PRODUCT DETAILS VIEW
        // =========================================
    
        return view('shop/product-details', [
    
            'product' => $product,
    
            'productSpecifications' => $productSpecifications
    
        ]);
    }
    
   
    
    public function checkout()
{
    $customerId = session()->get('shop_customer_id');

    if (!$customerId) {
        return redirect()->to(site_url('shop/login'));
    }

    $customer = $this->db
        ->table('customer')
        ->where('customer_id', $customerId)
        ->where('status', 1)
        ->get()
        ->getRowArray();

    if (!$customer) {
        session()->remove([
            'shop_customer_logged_in',
            'shop_customer_id',
            'shop_auth_id',
            'shop_login_method'
        ]);

        return redirect()->to(site_url('shop/login'));
    }

    return view('shop/checkout', [
        'customer' => $customer
    ]);
}

}
