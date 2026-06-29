<?php
namespace App\Models;

use Core\Model;

class EarningModel extends Model {
    protected $table = 'earnings';

    public function getUserEarnings($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM earnings WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function logEarning($user_id, $amount, $source, $description = null) {
        $stmt = $this->db->prepare("INSERT INTO earnings (user_id, amount, source, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $amount, $source, $description]);

        // Update user balance
        $stmt2 = $this->db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt2->execute([$amount, $user_id]);
    }
}
