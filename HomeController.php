<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $rings = Product::featuredByType('bagues', 4);
        $necklaces = Product::featuredByType('colliers', 4);
        $bracelets = Product::featuredByType('bracelets', 4);

        $newArrivals = Product::newArrivals(6);
        $topPopular = Product::topPopular(6);

        $this->render('home', [
            'rings' => $rings,
            'necklaces' => $necklaces,
            'bracelets' => $bracelets,
            'newArrivals' => $newArrivals,
            'topPopular' => $topPopular,
        ]);
    }
}

