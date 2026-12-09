<?php
require_once __DIR__ . '/BaseModel.php';
class CustomerModel extends BaseModel {
    protected string $table = 'customers';
    protected array $fillable = ['name', 'phone', 'email', 'address'];
}
