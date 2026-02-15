<?php

namespace App\Controllers;

use App\Models\ProductCategoryModel;

class ProductController extends BaseController
{
    public function create()
    {
        if ($this->request->getMethod() === 'get') {

            echo view("Products/product_categories");

        } elseif ($this->request->getMethod() === 'post') {

            if (! $this->validate([
                'name'  => 'required|max_length[120]',
                'image' => 'uploaded[image]|max_size[image,1024]|ext_in[image,png,jpg,gif]'
            ])) {

                return redirect()->back()->withInput();
            }
            else {

                $name  = $this->request->getVar("name");
                $image = $this->request->getFile("image");

                $new_name = $image->getRandomName();
                $image->move(FCPATH . 'images/product_categories', $new_name);

                $model = new ProductCategoryModel();

                $data = [
                    "name"  => $name,
                    "image" => $new_name
                ];

                $model->insert($data);

                return redirect()->to(base_url("Products/product_categories"));
            }
        }
    }
}
