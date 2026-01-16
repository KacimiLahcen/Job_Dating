<?php

namespace App\Controllers;


class AuthController extends Controller
{
    /**
     * show login page  (GET)
     */
    public function login()
    {
        $error = $_GET['error'] ?? null;
        //  call folder view

        // require __DIR__ . '/../../views/login.php';
        return $this->render('login');
    }


    public function handleLogin()
    {
    
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        
        if ($email === 'admin@test.com' && $password === '1234') {
            echo "<h1> LOGIN SUCCESS </h1>";
        } else {    
            echo "<h1> LOGIN FAILED </h1> ";
        }
    }
}
