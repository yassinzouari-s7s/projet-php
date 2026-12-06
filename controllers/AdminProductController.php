<?php
declare(strict_types=1);

final class AdminProductController extends Controller
{
    public function index(): void
    {
        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $result = Product::paginate(['q' => $q], (int) ($_GET['page'] ?? 1), 10, false);
        $this->view('admin/products', $result + ['q' => $q]);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->view('admin/product_form', [
            'product'    => $id ? (Product::find($id) ?? $this->notFound()) : null,
            'categories' => Category::all(),
        ]);
    }

    public function save(): void
    {
        $id = (int) post('id') ?: null;
        $old = $id ? Product::find($id) : null;
        $data = [
            'category_id'  => (int) post('category_id'),
            'reference'    => post('reference'),
            'name'         => post('name'),
            'description'  => post('description'),
            'stock'        => (int) post('stock'),
            'price'        => (float) str_replace(',', '.', post('price')),
            'old_price'    => (float) str_replace(',', '.', post('old_price')) ?: null,
            'photo'        => $old['photo'] ?? 'default.svg',
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
            'is_promo'     => isset($_POST['is_promo']) ? 1 : 0,
        ];
        try {
            if ($data['reference'] === '' || $data['name'] === '' || $data['price'] <= 0 || $data['stock'] < 0 || !Category::find($data['category_id'])) {
                throw new DomainException('Champs obligatoires manquants ou invalides.');
            }
            $data['photo'] = $this->upload() ?? $data['photo'];
            Product::save($id, $data);
            flash('Produit enregistré.');
        } catch (DomainException $e) {
            flash($e->getMessage(), 'danger');
            redirect('admin/products/form', $id ? ['id' => $id] : []);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            flash('Enregistrement impossible (référence déjà utilisée ?).', 'danger');
            redirect('admin/products/form', $id ? ['id' => $id] : []);
        }
        redirect('admin/products');
    }

    public function delete(): void
    {
        Product::delete((int) post('id'));
        flash('Produit supprimé.');
        redirect('admin/products');
    }

    /** Upload sécurisé : taille, type réel du fichier, nom aléatoire. */
    private function upload(): ?string
    {
        $file = $_FILES['photo'] ?? null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $info = $file['error'] === UPLOAD_ERR_OK && $file['size'] <= 2_000_000 ? getimagesize($file['tmp_name']) : false;
        if (!$info || !isset($types[$info[2]])) {
            throw new DomainException('Photo invalide (JPG, PNG ou WEBP, 2 Mo max).');
        }
        $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], ROOT . '/public/images/products/' . $name)) {
            throw new DomainException("Échec de l'envoi de la photo.");
        }
        return $name;
    }
}
