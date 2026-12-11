<?php

namespace App\Models;
use App\Models\AuditableModel;

class ProductModel extends AuditableModel
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'price', 'quantity', 'category_id', 'tenant_id'];
}
