<?php

class Controller
{
    public function model($model)
    {
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = [])
    {
        if (file_exists(__DIR__ . '/../views/' . $view . '.php')) {
            extract($data);
            require_once __DIR__ . '/../views/layouts/main.php';
        } else {
            header('HTTP/1.0 404 Not Found');
            echo 'Vista no encontrada: ' . htmlspecialchars($view);
        }
    }
}
