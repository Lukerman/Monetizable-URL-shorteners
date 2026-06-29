<?php
namespace App\Models;

use Core\Model;

class WithdrawalModel extends Model {
    protected $table = 'withdrawals';

    public function getUserWithdrawals($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM withdrawals WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getAllPending() {
        $stmt = $this->db->prepare("SELECT w.*, u.username, u.email FROM withdrawals w JOIN users u ON w.user_id = u.id WHERE w.status = 'pending' ORDER BY w.created_at ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($user_id, $amount, $method, $details) {
        $stmt = $this->db->prepare("INSERT INTO withdrawals (user_id, amount, method, details) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $amount, $method, $details]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE withdrawals SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
