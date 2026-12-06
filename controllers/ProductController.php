<?php
declare(strict_types=1);

final class ProductController extends Controller
{
    private function filters(): array
    {
        $f = [];
        foreach (['q', 'category', 'promo', 'sort'] as $k) {
            $f[$k] = isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : '';
        }
        return $f;
    }

    public function index(): void
    {
        $filters = $this->filters();
        $this->view('products/index', [
            ...Product::paginate($filters, (int) ($_GET['page'] ?? 1)),
            'categories' => Category::all(),
            'filters'    => $filters,
        ]);
    }

    public function show(): void
    {
        $product = Product::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->view('products/show', ['product' => $product]);
    }

    /** GET api/product&id=1 : détail d'un produit (200) ou erreur (404). */
    public function apiShow(): void
    {
        $product = Product::find((int) ($_GET['id'] ?? 0));
        if (!$product || !$product['is_available']) {
            $this->json(['error' => 'Produit introuvable'], 404);
        }
        $this->json(['product' => $product]);
    }

    /** GET api/products : recherche instantanée. */
    public function apiList(): void
    {
        $this->json(Product::paginate($this->filters(), (int) ($_GET['page'] ?? 1)));
    }
}
