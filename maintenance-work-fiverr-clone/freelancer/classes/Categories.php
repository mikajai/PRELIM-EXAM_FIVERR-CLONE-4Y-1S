<?php  

require_once 'Database.php';
/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Categories extends Database {

    /**
     * Starts a new session if one isn't already active.
     */
    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }


    public function createCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    public function createSubCategory($subcategory_name, $category_id) {
        $sql = "INSERT INTO subcategories (subcategory_name, category_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$subcategory_name, $category_id]);
    }
    
    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        return $this->executeQuery($sql, []);
    }
    
    public function getAllSubcategories() {
        $sql = "SELECT * FROM subcategories";
        return $this->executeQuery($sql, []);
    }


}
?>