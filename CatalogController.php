<?php

class CatalogController extends Controller
{
    public function index(): void
    {
        $filters = [
            'type' => $_GET['type'] ?? '',
            'only_new' => $_GET['only_new'] ?? '',
            'min_popularity' => $_GET['min_popularity'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'sort' => $_GET['sort'] ?? 'popularite',
        ];

        // Normalize type values
        $allowedTypes = ['bagues', 'colliers', 'bracelets'];
        if (!in_array($filters['type'], $allowedTypes, true)) {
            $filters['type'] = '';
        }

        $products = Product::search($filters, 24, 0);

        $this->render('catalog', [
            'products' => $products,
            'filters' => $filters,
            'types' => $allowedTypes,
        ]);
    }
}

