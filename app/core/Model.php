<?php
/**
 * Base Model Class
 * Provides direct access to PDO and prepared query helpers.
 */

class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }
}
