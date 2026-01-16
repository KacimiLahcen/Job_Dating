<?php

namespace App\Models;

use PDO;
use PDOException;

// BaseModel Class: parent of all Models to connect w db

abstract class Model
{
    protected $db;

    public function __construct()
    {
        $this->connect();
    }

   // DB connction
    protected function connect()
    {
        try {
            $this->db = new PDO(
                "mysql:host=localhost;dbname=job_dating;charset=utf8",
                "root",
                ""
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
}
