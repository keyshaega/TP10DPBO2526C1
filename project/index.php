<?php
session_start();
require_once __DIR__.'/Models/CategoryModel.php';
require_once __DIR__.'/Models/ProductModel.php';
require_once __DIR__.'/Models/CustomerModel.php';
require_once __DIR__.'/Models/OrderModel.php';
require_once __DIR__.'/ViewModels/CategoryViewModel.php';
require_once __DIR__.'/ViewModels/ProductViewModel.php';
require_once __DIR__.'/ViewModels/CustomerViewModel.php';
require_once __DIR__.'/ViewModels/OrderViewModel.php';

$entity = $_GET['entity'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$input = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;

try {
    $categoryModel = new CategoryModel(); $productModel = new ProductModel();
    $customerModel = new CustomerModel(); $orderModel = new OrderModel();
    $viewModels = [
        'categories' => new CategoryViewModel($categoryModel,'categories','Kategori','category'),
        'products' => new ProductViewModel($productModel,$categoryModel),
        'customers' => new CustomerViewModel($customerModel,'customers','Pelanggan','customer'),
        'orders' => new OrderViewModel($orderModel,$customerModel,$productModel)
    ];
    if ($entity === 'dashboard') {
        $html = file_get_contents(__DIR__.'/Views/dashboard.html');
        $html = str_replace(['{{category_count}}','{{product_count}}','{{customer_count}}','{{order_count}}'], [count($categoryModel->all()),count($productModel->all()),count($customerModel->all()),count($orderModel->all())], $html);
        $html = str_replace(['{{page_title}}','{{entity}}','{{content}}','{{message}}','{{dashboard_active}}','{{categories_active}}','{{products_active}}','{{customers_active}}','{{orders_active}}'], ['Dashboard','dashboard',$html,($_GET['message']??'') !== '' ? '<div class="alert">'.htmlspecialchars($_GET['message'],ENT_QUOTES,'UTF-8').'</div>' : '','active','','','',''], file_get_contents(__DIR__.'/Views/layout.html'));
        echo $html; exit;
    }
    if (!isset($viewModels[$entity])) { http_response_code(404); $entity='categories'; }
    echo $viewModels[$entity]->handle($action,$input,$id);
} catch (Throwable $e) {
    http_response_code(500);
    $template = file_get_contents(__DIR__.'/Views/error.html');
    $template = str_replace('{{error_message}}', htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8'), $template);
    $layout = file_get_contents(__DIR__.'/Views/layout.html');
    echo str_replace(['{{page_title}}','{{entity}}','{{content}}','{{message}}','{{dashboard_active}}','{{categories_active}}','{{products_active}}','{{customers_active}}','{{orders_active}}'], ['Terjadi Kesalahan','error',$template,'','','','','',''], $layout);
}
