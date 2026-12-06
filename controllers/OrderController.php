<?php
declare(strict_types=1);

final class OrderController extends Controller
{
    public function checkout(): void
    {
        $cart = Cart::details();
        $address = post('address');
        $phone = post('phone');
        if (!$cart['items'] || $address === '' || mb_strlen($address) > 255 || !preg_match('/^\+?[0-9 ]{8,15}$/', $phone)) {
            flash('Panier vide, adresse ou téléphone invalide.', 'danger');
            redirect('cart');
        }
        try {
            $id = Order::create((int) current_user()['id'], $cart, $address, $phone);
        } catch (DomainException $e) {
            flash($e->getMessage(), 'danger');
            redirect('cart');
        }
        Cart::clear();
        flash("Commande n° $id enregistrée. Elle sera validée par l'administrateur.");
        redirect('orders');
    }

    /** Détail d'une commande : un client ne peut voir que les siennes. */
    public function show(): void
    {
        $order = Order::find((int) ($_GET['id'] ?? 0));
        if (!$order || (int) $order['user_id'] !== (int) current_user()['id']) {
            $this->notFound();
        }
        $this->view('orders/show', ['order' => $order]);
    }

    public function mine(): void
    {
        $this->view('orders/mine', ['orders' => Order::all((int) current_user()['id'])]);
    }
}
