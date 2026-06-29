<?php
namespace App\Models;

use Core\Model;

class DomainModel extends Model {
    protected $table = 'domains';

    public function getUserDomains($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM domains WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getActiveUserDomains($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM domains WHERE user_id = ? AND status = 'active' ORDER BY domain ASC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function findByDomain($domain) {
        $stmt = $this->db->prepare("SELECT * FROM domains WHERE domain = ?");
        $stmt->execute([$domain]);
        return $stmt->fetch();
    }

    public function findByIdAndUser($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM domains WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        return $stmt->fetch();
    }

    public function create($user_id, $domain) {
        $stmt = $this->db->prepare("INSERT INTO domains (user_id, domain, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$user_id, $domain]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE domains SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
