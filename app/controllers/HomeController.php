<?php

class HomeController extends Controller
{
    public function index()
    {
        $productModel = $this->model('Product');
        $products = $productModel->getFeatured();

        $this->view('home/index', [
            'title' => 'Arg-Bags | Mochilas y accesorios premium',
            'subtitle' => 'Bolsos diseñados para vivir con estilo, comodidad y simplicidad.',
            'products' => $products,
        ]);
    }
}
