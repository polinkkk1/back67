<?php
namespace Models;

use Config\Database;
use PDO;

class Blog {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getLatest($limit = 2) {
        $stmt = $this->db->prepare("SELECT * FROM nail_blog ORDER BY posted_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}