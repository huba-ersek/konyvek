<?php
namespace App\Controllers;
use App\Models\Publisher;
use App\Views\Display;

class PublisherController extends Controller {

    public function __construct()
    {
        $publisher = new Publisher();
        parent::__construct($publisher);
    }

    public function index(): void
    {
        $publishers = $this->model->all(['order_by' => ['nev'], 
            'direction' => ['ASC']]);
        $this->render('publishers/index', 
            ['publishers' => $publishers]);
    }

    public function create(): void
    {
        $this->render('publishers/create');
    }
    
    public function edit(int $id): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/publishers');
        }
        $this->render('publishers/edit', ['publisher' => $publisher]);
    }

    public function save(array $data): void
    {
        if (empty($data['nev'])) {
            $_SESSION['warning_message'] = "Üres mező.";
            $this->redirect('/publishers'); // Redirect if input is invalid
        }
        // Use the existing model instance
        assert($this->model instanceof Publisher);
        $this->model->nev = $data['nev'];
        $this->model->create();
        $this->redirect('/publishers');
    }

    public function update(int $id, array $data): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher || empty($data['nev'])) {
            // Handle invalid ID or data
            $_SESSION['warning_message'] = $publisher ? "Üres mező." : "Érvénytelen azonosító: $id.";
            $this->redirect('/publishers');
        }
        assert($publisher instanceof Publisher);
        $publisher->nev = $data['nev'];
        $publisher->update();
        $this->redirect('/publishers');
    }

    function show(int $id): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher) {
            $_SESSION['warning_message'] = "Érvénytelen azonosító: $id.";
            $this->redirect('/publishers'); // Handle invalid ID
        }
        $this->render('publishers/show', ['publisher' => $publisher]);
    }

    function delete(int $id): void
    {
        $publisher = $this->model->find($id);
        if ($publisher) {
            assert($publisher instanceof Publisher);
            $result = $publisher->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/publishers'); // Redirect regardless of success
    }

}
