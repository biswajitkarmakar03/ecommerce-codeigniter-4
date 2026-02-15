<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductCategoryModel extends Model
{
    protected $table = 'product_categorys';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name',	'image', 'status'];

    protected $useTimestamps = true;
}
