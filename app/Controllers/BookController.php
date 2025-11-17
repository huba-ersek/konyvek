<?php
namespace App\Controllers;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Views\Display;

class BookController extends Controller {

    public function __construct()
    {
        $book = new Book();
        parent::__construct($book);
    }

    public function index(): void
    {
        $author = new Author();
        $authors = $author->all(['order_by' => ['nev']]);

        $category = new Category();
        $categories = $category->all(['order_by' => ['nev']]);

        $publisher = new Publisher();
        $publishers = $publisher->all(['order_by' => ['nev']]);

        $books = $this->model->all(['order_by' => ['cim'], 
            'direction' => ['ASC']]);
        $this->render('books/index', 
            ['books' => $books, 'authors' => $authors,
            'categories' => $categories, 'publishers' => $publishers]);
    }

    public function create(): void
    {
        $author = new Author();
        $authors = $author->all(['order_by' => ['nev']]);

        $category = new Category();
        $categories = $category->all(['order_by' => ['nev']]);

        $publisher = new Publisher();
        $publishers = $publisher->all(['order_by' => ['nev']]);

        $this->render('books/create', ['authors' => $authors,
            'categories' => $categories, 'publishers' => $publishers]);
    }
    
    public function edit($id): void
    {
        $book = $this->model->find($id);
        if (!$book) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/books');
        }
    
        $author = new Author();
        $authors = $author->all(['order_by' => ['nev']]);

        $category = new Category();
        $categories = $category->all(['order_by' => ['nev']]);

        $publisher = new Publisher();
        $publishers = $publisher->all(['order_by' => ['nev']]);

        $this->render('books/edit', ['book' => $book, 'authors' => $authors,
            'categories' => $categories, 'publishers' => $publishers]);
    }

    public function save(array $data): void
    {
        if (empty($data['cim']) || empty($data['ar']) || empty($data['leiras'])
            || empty($data['iro_id']) || empty($data['kiado_id']) || empty($data['kategoria_id'])) {
            $_SESSION['warning_message'] = "Üres mező.";
            $this->redirect('/books'); // Redirect if input is invalid
        }
        // Use the existing model instance
        assert($this->model instanceof Book);
        $this->model->id = $data['id'];
        $this->model->cim = $data['cim'];
        $this->model->ar = $data['ar'];
        $this->model->leiras = $data['leiras'];
        $this->model->iro_id = $data['iro_id'];
        $this->model->kiado_id = $data['kiado_id'];
        $this->model->kategoria_id = $data['kategoria_id'];
        $this->model->create();
        $this->redirect('/books');
    }

    public function update($id, array $data): void
    {
        $book = $this->model->find($id);
        if (!$book || empty($data['cim']) || empty($data['ar']) || empty($data['leiras'])
            || empty($data['iro_id']) || empty($data['kiado_id']) || empty($data['kategoria_id'])) {
            // Handle invalid ID or data
            $_SESSION['warning_message'] = $book ? "Üres mező." : "Érvénytelen azonosító: $id.";
            $this->redirect('/books');
        }
        assert($book instanceof Book);
        $book->cim = $data['cim'];
        $book->ar = $data['ar'];
        $book->leiras = $data['leiras'];
        $book->iro_id = $data['iro_id'];
        $book->kiado_id = $data['kiado_id'];
        $book->kategoria_id = $data['kategoria_id'];
        $book->update();
        $this->redirect('/books');
    }

    function show($id): void
    {
        $book = $this->model->find($id);
        if (!$book) {
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/books'); // Handle invalid ID
        }
        $this->render('books/show', ['book' => $book]);
    }

    function delete($id): void
    {
        $book = $this->model->find($id);
        if ($book) {
            assert($book instanceof Book);
            $result = $book->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/books'); // Redirect regardless of success
    }

}
