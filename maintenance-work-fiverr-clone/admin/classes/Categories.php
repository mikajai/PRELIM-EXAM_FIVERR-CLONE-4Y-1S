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

    // creating a category
    public function createCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    // creating a subcategory
    public function createSubCategory($subcategory_name, $category_id) {
        $sql = "INSERT INTO subcategories (subcategory_name, category_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$subcategory_name, $category_id]);
    }
    
    // fetching all categories
    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        return $this->executeQuery($sql, []);
    }

    // fetching all subcategories
    public function getAllSubcategories() {
        $sql = "SELECT * FROM subcategories";
        return $this->executeQuery($sql, []);
    }

    // fetching subcategories by category_id
    public function getSubcategoriesByCategoryId($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ?";
        return $this->executeQuery($sql, [$category_id]);
    }

    // fetching the name of a subcategory
    public function getSubcategoryName($subcategory_id) {
        $sql = "SELECT * FROM subcategories WHERE subcategory_id = ?";
        return $this->executeQuerySingle($sql, [$subcategory_id]);
    }
}
?>