<?php
// Le Thu Phuong | 23070512 | Homework 12 | 2026-12-06
namespace App\Models;

use App\Core\Database;
use PDO;

abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}
