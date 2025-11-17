<?php
namespace App\Controllers;
use App\Models\Category;
use App\Views\Display;

class CategoryController extends Controller {

    public function __construct()
    {
        $category = new Category();
        parent::__construct($category);
    }

    public function index(): void
    {
        $categories = $this->model->all(['order_by' => ['nev'], 
            'direction' => ['ASC']]);
        $this->render('categories/index', 
            ['categories' => $categories]);
    }

    public function create(): void
    {
        $this->render('categories/create');
    }
    
    public function edit(int $id): void
    {
        $category = $this->model->find($id);
        if (!$category) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/categories');
        }
        $this->render('categories/edit', ['category' => $category]);
    }

    public function save(array $data): void
    {
        if (empty($data['nev'])) {
            $_SESSION['warning_message'] = "Üres mező.";
            $this->redirect('/categories'); // Redirect if input is invalid
        }
        // Use the existing model instance
        assert($this->model instanceof Category);
        $this->model->nev = $data['nev'];
        $this->model->create();
        $this->redirect('/categories');
    }

    public function update(int $id, array $data): void
    {
        $category = $this->model->find($id);
        if (!$category || empty($data['nev'])) {
            // Handle invalid ID or data
            $_SESSION['warning_message'] = $category ? "Üres mező." : "Érvénytelen azonosító: $id.";
            $this->redirect('/categories');
        }
        assert($category instanceof Category);
        $category->nev = $data['nev'];
        $category->update();
        $this->redirect('/categories');
    }

    function show(int $id): void
    {
        $category = $this->model->find($id);
        if (!$category) {
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/categories'); // Handle invalid ID
        }
        $this->render('categories/show', ['category' => $category]);
    }

    function delete(int $id): void
    {
        $category = $this->model->find($id);
        if ($category) {
            assert($category instanceof Category);
            $result = $category->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/categories'); // Redirect regardless of success
    }

}
