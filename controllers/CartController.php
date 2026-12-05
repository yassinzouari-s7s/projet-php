<?php
declare(strict_types=1);

final class CartController extends Controller
{
    public function index(): void { $this->view('cart/index'); }

    public function apiShow(): void { $this->json(Cart::details()); }

    public function apiAdd(): void { $this->change(static fn (int $id, int $q) => Cart::add($id, $q)); }

    public function apiUpdate(): void { $this->change(static fn (int $id, int $q) => Cart::set($id, $q)); }

    public function apiRemove(): void { $this->change(static fn (int $id, int $q) => Cart::remove($id)); }

    /** Logique commune : lire le JSON, modifier le panier, renvoyer son nouvel état. */
    private function change(callable $action): void
    {
        $data = $this->body();
        try {
            $action((int) ($data['id'] ?? 0), (int) ($data['quantity'] ?? 1));
        } catch (DomainException $e) {
            $this->json(['error' => $e->getMessage()] + Cart::details(), 422);
        }
        $this->json(Cart::details());
    }
}
