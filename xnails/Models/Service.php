<?php
namespace Models;

use Config\Database;
use PDO;

class Service {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getFilteredServices($search, $categorySlug, $sort, $limit, $offset) {
        $query = "SELECT s.*, c.title as category_title FROM nail_services s 
                  JOIN nail_categories c ON s.category_id = c.id WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND s.title LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($categorySlug)) {
            $query .= " AND c.slug = :category";
            $params[':category'] = $categorySlug;
        }

        if ($sort === 'price_asc') {
            $query .= " ORDER BY s.price ASC";
        } elseif ($sort === 'price_desc') {
            $query .= " ORDER BY s.price DESC";
        } else {
            $query .= " ORDER BY s.id DESC";
        }

        $query .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function getCount($search, $categorySlug) {
        $query = "SELECT COUNT(*) FROM nail_services s JOIN nail_categories c ON s.category_id = c.id WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND s.title LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if (!empty($categorySlug)) {
            $query .= " AND c.slug = :category";
            $params[':category'] = $categorySlug;
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public function getByIds($ids) {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM nail_services WHERE id IN ($placeholders)");
        $stmt->execute(array_values($ids));
        return $stmt->fetchAll();
    }
}