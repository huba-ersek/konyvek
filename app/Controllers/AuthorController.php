<?php
namespace App\Controllers;
use App\Models\Author;
use App\Views\Display;

class AuthorController extends Controller {

    public function __construct()
    {
        $author = new Author();
        parent::__construct($author);
    }

    public function index(): void
    {
        $authors = $this->model->all(['order_by' => ['nev'], 
            'direction' => ['ASC']]);
        $this->render('authors/index', 
            ['authors' => $authors]);
    }

    public function create(): void
    {
        $this->render('authors/create');
    }
    
    public function edit(int $id): void
    {
        $author = $this->model->find($id);
        if (!$author) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/authors');
        }
        $this->render('authors/edit', ['author' => $author]);
    }

    public function save(array $data): void
    {
        if (empty($data['nev']) || empty($data['szul_datum']) || empty($data['info'])) {
            $_SESSION['warning_message'] = "Üres mező.";
            $this->redirect('/authors'); // Redirect if input is invalid
        }
        // Use the existing model instance
        assert($this->model instanceof Author);
        $this->model->nev = $data['nev'];
        $this->model->szul_datum = $data['szul_datum'];
        $this->model->info = $data['info'];
        $this->model->create();
        $this->redirect('/authors');
    }

    public function update(int $id, array $data): void
    {
        $author = $this->model->find($id);
        if (!$author || empty($data['nev']) || empty($data['szul_datum']) || empty($data['info'])) {
            // Handle invalid ID or data
            $_SESSION['warning_message'] = $author ? "Üres mező." : "Érvénytelen azonosító: $id.";
            $this->redirect('/authors');
        }
        assert($author instanceof Author);
        $author->nev = $data['nev'];
        $author->szul_datum = $data['szul_datum'];
        $author->info = $data['info'];
        $author->update();
        $this->redirect('/authors');
    }

    function show(int $id): void
    {
        $author = $this->model->find($id);
        if (!$author) {
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/author'); // Handle invalid ID
        }
        $this->render('authors/show', ['author' => $author]);
    }

    function delete(int $id): void
    {
        $author = $this->model->find($id);
        if ($author) {
            assert($author instanceof Author);
            $result = $author->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/authors'); // Redirect regardless of success
    }

}
