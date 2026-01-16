<?php

namespace App\Controllers;

//Base controller: all controllers will extend

class Controller
{
    //showa view file
    protected function render(string $view, array $data = [])
    {
        // Convert array keys into variables
        // Example: ['name' => 'Ali'] => $name = 'Ali'
        extract($data);

        // Full path to the view file
        $viewPath = __DIR__ . '/../../views/' . $view . '.php';

        // Check if view exists
        if (!file_exists($viewPath)) {
            die("View '{$view}' not found at: {$viewPath} ");
        }

        // Load the view
        require $viewPath;
    }

    // Redirect user to another page 
    protected function redirect(string $path)
    {
        header('Location: ' . $path);
        exit;
    }
}
