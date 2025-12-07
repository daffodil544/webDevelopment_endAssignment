<?php
namespace App\Framework;
use App\Config;
use PDO;

class Repository
{
     protected PDO $db;

    public function __construct()
    {

        try {
            $this->db = new \PDO('mysql:host=' . Config::DB_SERVER_NAME . ';dbname=' . Config::DB_NAME . ';charset=utf8mb4', Config::DB_USERNAME, Config::DB_PASSWORD);
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }
    
}