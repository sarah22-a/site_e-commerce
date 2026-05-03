<?php

class ProductController extends Controller
{
    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Produit introuvable.';
            return;
        }

        $product = Product::findById($id);
        if (!$product) {
            http_response_code(404);
            echo 'Produit introuvable.';
            return;
        }

        $reviews = Review::listByProduct($id);

        $this->render('product', [
            'product' => $product,
            'reviews' => $reviews,
        ]);
    }

    public function addReview(): void
    {
        $this->requirePost();
        $this->requireCsrf();
        Auth::requireLogin();

        $productId = (int)($_POST['product_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim((string)($_POST['comment'] ?? ''));

        if ($productId <= 0) {
            $this->redirectToRoute('catalog');
        }
        if ($rating < 1 || $rating > 5) {
            header('Location: index.php?r=product&id=' . $productId);
            exit;
        }
        if (mb_strlen($comment) < 3) {
            header('Location: index.php?r=product&id=' . $productId);
            exit;
        }

        Review::add($productId, (int)Auth::userId(), $rating, $comment);
        header('Location: index.php?r=product&id=' . $productId);
        exit;
    }
}

