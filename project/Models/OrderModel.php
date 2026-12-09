<?php
require_once __DIR__ . '/BaseModel.php';
class OrderModel extends BaseModel {
    protected string $table = 'orders';
    protected array $fillable = ['customer_id', 'product_id', 'quantity', 'order_date', 'status'];
    public function allDetailed(): array {
        $sql = 'SELECT orders.*, customers.name AS customer_name, products.name AS product_name, products.price AS product_price FROM orders JOIN customers ON customers.id = orders.customer_id JOIN products ON products.id = orders.product_id ORDER BY orders.id DESC';
        return $this->db->query($sql)->fetchAll();
    }
}
