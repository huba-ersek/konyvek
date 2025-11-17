<?php
namespace App\Controllers;
use App\Models\Rate;
use App\Models\Book;
use App\Views\Display;

class RateController extends Controller {

    public function __construct()
    {
        $rate = new Rate();
        parent::__construct($rate);
    }

    public function index(): void
    {
        $rates = $this->model->all(['order_by' => ['id'], 
            'direction' => ['ASC']]);
        $this->render('rates/index', 
            ['rates' => $rates]);
    }

    public function create(): void
    {
        $book = new Book();
        $books = $book->all(['order_by' => ['cim']]);

        $this->render('rates/create', ['books' => $books]);
    }
    
    public function edit(int $id): void
    {
        $rate = $this->model->find($id);
        if (!$rate) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/rates');
        }

        $book = new Book();
        $books = $book->all(['order_by' => ['cim']]);

        $this->render('rates/edit', ['rate' => $rate, 'books' => $books]);
    }

    public function save(array $data): void
    {
        if (empty($data['isbn']) || empty($data['ertekeles'])) {
            $_SESSION['warning_message'] = "Üres mező.";
            $this->redirect('/rates'); // Redirect if input is invalid
        }
        // Use the existing model instance
        assert($this->model instanceof Rate);
        $this->model->isbn = $data['isbn'];
        $this->model->ertekeles = $data['ertekeles'];
        $this->model->create();
        $this->redirect('/rates');
    }

    public function update(int $id, array $data): void
    {
        $rate = $this->model->find($id);
        if (!$rate || empty($data['isbn']) || empty($data['ertekeles'])) {
            // Handle invalid ID or data
            $_SESSION['warning_message'] = $rate ? "Üres mező." : "Érvénytelen azonosító: $id.";
            $this->redirect('/rates');
        }
        assert($rate instanceof Rate);
        $rate->isbn = $data['isbn'];
        $rate->ertekeles = $data['ertekeles'];
        $rate->update();
        $this->redirect('/rates');
    }

    function show(int $id): void
    {
        $rate = $this->model->find($id);
        if (!$rate) {
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/rates'); // Handle invalid ID
        }
        $this->render('rates/show', ['rate' => $rate]);
    }

    function delete(int $id): void
    {
        $rate = $this->model->find($id);
        if ($rate) {
            assert($rate instanceof Rate);
            $result = $rate->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/rates'); // Redirect regardless of success
    }

}
