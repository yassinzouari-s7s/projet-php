<?php
declare(strict_types=1);

final class AdminOrderController extends Controller
{
    public function dashboard(): void { $this->view('admin/dashboard', ['stats' => Order::stats(), 'top' => Order::topProducts()]); }

    public function index(): void { $this->view('admin/orders', ['orders' => Order::all()]); }

    public function show(): void
    {
        $order = Order::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->view('admin/order', ['order' => $order]);
    }

    public function status(): void
    {
        $id = (int) post('id');
        $status = post('status');
        $date = null;
        if ($status === 'validee') {
            $date = post('delivery_date');
            $d = DateTime::createFromFormat('!Y-m-d', $date);
            if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
                flash('Choisissez une date de livraison valide.', 'danger');
                redirect('admin/order', ['id' => $id]);
            }
        }
        try {
            Order::changeStatus($id, $status, $date);
        } catch (DomainException $e) {
            flash($e->getMessage(), 'danger');
            redirect('admin/order', ['id' => $id]);
        }
        if ($status === 'validee') {
            $o = Order::find($id);
            $sent = Mailer::send($o['email'], "Commande n° $id validée",
                '<p>Bonjour ' . e($o['client']) . ",</p><p>Votre commande n° $id (" . price($o['total']) .
                ') est validée. Livraison prévue le <b>' . e(date('d/m/Y', strtotime($date))) . '</b>.</p>');
            flash($sent ? 'Commande validée, e-mail envoyé.' : "Commande validée. E-mail non envoyé (vérifiez les réglages SMTP) : copie dans storage/mails/.", $sent ? 'success' : 'warning');
        } else {
            flash('Statut mis à jour.');
        }
        redirect('admin/order', ['id' => $id]);
    }
}
