<?php
namespace App\Models;

use Core\Model;

class UserModel extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($username, $email, $password) {
        // assign a default api key
        $api_key = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, api_key) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$username, $email, $password, $api_key]);
    }

    public function updateRememberToken($userId, $token) {
        // We will make sure the table has remember_token column.
        // It's safer to attempt to add it if it doesn't exist, but typically migrations handle this.
        // For now, let's just update it. If it fails due to column not found, we handle it in schema.sql
        try {
            $stmt = $this->db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $stmt->execute([$token, $userId]);
        } catch (\PDOException $e) {
            // Ignore if column doesn't exist (e.g. old schema) or handle it
            if (strpos($e->getMessage(), 'Unknown column') !== false) {
                $this->db->exec("ALTER TABLE users ADD COLUMN remember_token VARCHAR(255) DEFAULT NULL");
                $stmt = $this->db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                $stmt->execute([$token, $userId]);
            }
        }
    }

    public function findByRememberToken($token) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = ?");
            $stmt->execute([$token]);
            return $stmt->fetch();
        } catch (\PDOException $e) {
            return false;
        }
    }
}
