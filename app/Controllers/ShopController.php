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

    public function productDetails($productId)
    {
        // $productModel = new \App\Models\ProductModel();

        // $product = $productModel->find($productId);

        $productList = $this->products_object->getProductList();

        $product = null;

        foreach ($productList as $row) {
            if ((int) $row['product_id'] === (int) $productId) {
                $product = $row;
                break;
            }
        }

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Product not found'
            );
        }

        return view('shop/product-details', [
            'product' => $product,
        ]);
    }

}
