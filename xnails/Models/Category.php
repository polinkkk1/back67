<?php
namespace Models;

use Config\Database;
use PDO;

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM nail_categories ORDER BY title ASC");
        return $stmt->fetchAll();
    }
}