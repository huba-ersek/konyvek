<?php
namespace App\Routing;

use App\Views\Display;
use App\Controllers\HomeController;
use App\Controllers\BookController;
use App\Controllers\AuthorController;
use App\Controllers\CategoryController;
use App\Controllers\PublisherController;
use App\Controllers\RateController;

class Router {

    public function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD']);
        $requestUri = $_SERVER['REQUEST_URI'];

        // Check if the method is overridden by the `_method` field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        // Dispatch the request
        $this->dispatch($method, $requestUri);
    }

    private function dispatch(string $method, string $requestUri): void
    {
        switch ($method)
        {
            case 'GET':
                $this->handleGetRequests($requestUri);
                break;
            case 'POST':
                $this->handlePostRequests($requestUri);
                break;
            case 'PATCH':
                $this->handlePatchRequests($requestUri);
                break;
            case 'DELETE':
                $this->handleDeleteRequests($requestUri);
                break;
            default:
                $this->methodNotAllowed();
        }
    }

    private function handleGetRequests(string $requestUri)
    {
        if (str_starts_with($requestUri, '/books'))
            $requestUri = '/books';
        switch ($requestUri)
        {
            case '/':
                HomeController::index();
                return;
            case '/books':
                $bookController = new BookController();
                $bookController->index();
                return;
            case '/authors':
                $authorController = new AuthorController();
                $authorController->index();
                return;
            case '/categories':
                $categoryController = new CategoryController();
                $categoryController->index();
                return;
            case '/publishers':
                $publisherController = new PublisherController();
                $publisherController->index();
                return;
            case '/rates':
                $rateController = new RateController();
                $rateController->index();
                return;
            default:
                $this->notFound();
        }
    }

    private function handlePostRequests(string $requestUri)
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;
        switch ($requestUri)
        {
            case '/books':
                if (!empty($data))
                {
                    $bookController = new BookController();
                    $bookController->save($data);
                }
                return;
            case '/books/create':
                $bookController = new BookController();
                $bookController->create();
                return;
            case '/books/edit':
                $bookController = new BookController();
                $bookController->edit($id);
                return;
            case '/authors':
                if (!empty($data))
                {
                    $authorController = new AuthorController();
                    $authorController->save($data);
                }
                return;
            case '/authors/create':
                $authorController = new AuthorController();
                $authorController->create();
                return;
            case '/authors/edit':
                $authorController = new AuthorController();
                $authorController->edit($id);
                return;
            case '/categories':
                if (!empty($data))
                {
                    $categoryController = new CategoryController();
                    $categoryController->save($data);
                }
                return;
            case '/categories/create':
                $categoryController = new CategoryController();
                $categoryController->create();
                return;
            case '/categories/edit':
                $categoryController = new CategoryController();
                $categoryController->edit($id);
                return;
            case '/publishers':
                if (!empty($data))
                {
                    $publisherController = new PublisherController();
                    $publisherController->save($data);
                }
                return;
            case '/publishers/create':
                $publisherController = new PublisherController();
                $publisherController->create();
                return;
            case '/publishers/edit':
                $publisherController = new PublisherController();
                $publisherController->edit($id);
                return;
            case '/rates':
                if (!empty($data))
                {
                    $rateController = new RateController();
                    $rateController->save($data);
                }
                return;
            case '/rates/create':
                $rateController = new RateController();
                $rateController->create();
                return;
            case '/rates/edit':
                $rateController = new RateController();
                $rateController->edit($id);
                return;
            default:
                $this->notFound();
        }
    }

    private function handlePatchRequests(string $requestUri)
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;
        switch ($requestUri)
        {
            case '/books':
                $bookController = new BookController();
                $bookController->update($id, $data);
                return;
            case '/authors':
                $authorController = new AuthorController();
                $authorController->update($id, $data);
                return;
            case '/categories':
                $categoryController = new CategoryController();
                $categoryController->update($id, $data);
                return;
            case '/publishers':
                $publisherController = new PublisherController();
                $publisherController->update($id, $data);
                return;
            case '/rates':
                $rateController = new RateController();
                $rateController->update($id, $data);
                return;
            default:
                $this->notFound();
        }
    }

    private function handleDeleteRequests(string $requestUri)
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;
        switch ($requestUri)
        {
            case '/books':
                $bookController = new BookController();
                $bookController->delete($id);
                return;
            case '/authors':
                $authorController = new AuthorController();
                $authorController->delete($id);
                return;
            case '/categories':
                $categoryController = new CategoryController();
                $categoryController->delete($id);
                return;
            case '/publishers':
                $publisherController = new PublisherController();
                $publisherController->delete($id);
                return;
            case '/rates':
                $rateController = new RateController();
                $rateController->delete($id);
                return;
            default:
                $this->notFound();
        }
    }

    private function filterPostData(array $data): array
    {
        // Remove unnecessary keys in a clean and simple way
        $filterKeys = ['_method', 'submit', 'btn-del', 'btn-save', 'btn-edit', 'btn-plus', 'btn-update'];
        return array_diff_key($data, array_flip($filterKeys));
    }

    private function notFound(): void
    {
        header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
        Display::message("404 Not Found", 'error');
    }

    private function methodNotAllowed(): void
    {
        header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
        Display::message("405 Method Not Allowed", 'error');
    }

}
