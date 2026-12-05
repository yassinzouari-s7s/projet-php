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
            'products'   => Product::search($filters),
            'categories' => Category::all(),
            'filters'    => $filters,
        ]);
    }

    public function show(): void
    {
        $product = Product::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->view('products/show', ['product' => $product]);
    }

    /** GET api/products : recherche instantanée. */
    public function apiList(): void
    {
        $this->json(['products' => Product::search($this->filters())]);
    }
}
