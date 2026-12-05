<?php
declare(strict_types=1);

final class AdminCategoryController extends Controller
{
    public function index(): void
    {
        $this->view('admin/categories', [
            'categories' => Category::all(),
            'edit'       => Category::find((int) ($_GET['id'] ?? 0)),
        ]);
    }

    public function save(): void
    {
        if (post('code') === '' || post('name') === '') {
            flash('Code et nom obligatoires.', 'danger');
        } else {
            try {
                Category::save((int) post('id') ?: null, post('code'), post('name'), post('description'));
                flash('Catégorie enregistrée.');
            } catch (PDOException $e) {
                error_log($e->getMessage());
                flash('Ce code existe déjà.', 'danger');
            }
        }
        redirect('admin/categories');
    }

    public function delete(): void
    {
        try {
            Category::delete((int) post('id'));
            flash('Catégorie supprimée.');
        } catch (PDOException $e) {
            flash('Impossible : des produits utilisent cette catégorie.', 'danger');
        }
        redirect('admin/categories');
    }
}
