<?php
/**
 * Base Controller
 */
class Controller {
    /**
     * Load Model
     */
    public function model($model) {
        $modelPath = '../app/models/' . $model . '.php';
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        }
        die("Model $model not found");
    }

    /**
     * Load View
     */
    public function view($view, $data = []) {
        $viewPath = '../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            // Extract data to make variables available in view
            extract($data);
            require $viewPath;
        } else {
            die("View $view not found");
        }
    }

    /**
     * JSON Response for AJAX
     */
    public function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
