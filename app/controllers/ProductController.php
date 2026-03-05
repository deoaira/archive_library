<?php


namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Flash;


class ProductController extends Controller 
{
    public function products(): void
    {
        $products = \Models\Product::getAll();
        $this->render('products', [
            'title' => 'Products',
            'description' => 'This is the products page',
            'products' => $products
        ]);
    }
}