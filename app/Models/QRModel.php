<?php
namespace App\Models;

use Core\Model;

class QRModel extends Model {
    protected $table = 'qr_codes';

    public function getUserQRs($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM qr_codes WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO qr_codes (user_id, name, data, type, settings) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['user_id'],
            $data['name'],
            $data['data'],
            $data['type'],
            $data['settings']
        ]);
    }
}
