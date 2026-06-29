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
}
