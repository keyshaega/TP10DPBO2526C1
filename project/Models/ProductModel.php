<?php
require_once __DIR__ . '/BaseModel.php';
class ProductModel extends BaseModel {
    protected string $table = 'products';
    protected array $fillable = ['category_id', 'name', 'price', 'stock', 'description'];
    public function allWithCategory(): array {
        return $this->db->query('SELECT products.*, categories.name AS category_name FROM products JOIN categories ON categories.id = products.category_id ORDER BY products.id DESC')->fetchAll();
    }
}
