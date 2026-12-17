<?php

class HomeController
{
    public $modelProduct;
    public $modelCategory;
    public $modelCart;

    public function __construct()
    {
        $this->modelProduct = new Product();
        $this->modelCategory = new Category();
        $this->modelCart = new Cart();
    }

    public function index()
    {
        $title = "Trang chủ";

        $products = $this->modelProduct->getAll();
        $categories = $this->modelCategory->getAll();

        $cartCount = 0;

        if (!empty($_SESSION['user']['id'])) {
            $cartCount = $this->modelCart->getTotalQuantity($_SESSION['user']['id']);
        }

        require_once PATH_VIEW . 'home.php';
    }
}