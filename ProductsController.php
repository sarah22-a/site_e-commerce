<?php

class ProductsController extends Controller
{
    public function index(): void
    {
        $rings = Product::search(['type' => 'bagues', 'sort' => 'popularite'], 8, 0);
        $necklaces = Product::search(['type' => 'colliers', 'sort' => 'popularite'], 8, 0);
        $bracelets = Product::search(['type' => 'bracelets', 'sort' => 'popularite'], 8, 0);

        $this->render('products/index', [
            'rings' => $rings,
            'necklaces' => $necklaces,
            'bracelets' => $bracelets,
        ]);
    }
}

