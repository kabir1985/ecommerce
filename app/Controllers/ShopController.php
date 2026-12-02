<?php
namespace App\Controllers;

use App\Models\CustomerDueModel;
use App\Models\CustomerGroupModel;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\ProductBrandModel;
use App\Models\ProductCategoryModel;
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
        $category = $this->request->getPost('product_category');

        $data['product_show_for_sale'] = $this->products_object->getProducts($category);
///##############Average Purchase Price for view page#####################
        foreach ($data['product_show_for_sale'] as &$row) {

            $row['average_purchase_price'] =
                $this->ledgerModel->getAveragePurchasePrice($row['product_id']);
        }
        unset($row);
//########################################################################

        $data['product_category_show'] = $this->productCategory_object->findAll();
        $data['product_brand_show'] = $this->ProductBrand_object->findAll();
        $data['customer_show'] = $this->customerModel_object->findAll();
        $data['customer_group_show'] = $this->customerGroupObject->findAll();

        $sql_Sale = "SELECT
                        sales.sales_id,
                        sales.sales_invoice,
                        sales.sales_date,
                        sales.other_charge_on_all,
                        SUM(sales_details.product_quantity_sold) AS Sale_Quantity,
                        SUM(sales_details.total_sale_price) AS Total_Sale_Value,
                        SUM(sales_details.unit_price) AS Unite_Price
                    FROM sales
                    LEFT JOIN sales_details
                        ON sales.sales_id = sales_details.sales_id
                    GROUP BY sales.sales_id, sales.sales_invoice, sales.sales_date, sales.other_charge_on_all
                    ORDER BY sales_id DESC
                    LIMIT 5";

        $data['sales_summery_report_show'] = $this->db->query($sql_Sale)->getResultArray();

        $data['heldSales'] = $this->db->table('held_sales')
            ->get()
            ->getResultArray();

          //  return view('shop/index',  $data);

            return view('shopDashboard', $data);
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
            'product' => $product
        ]);
    }

}