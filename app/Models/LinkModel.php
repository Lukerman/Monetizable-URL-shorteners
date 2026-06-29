<?php
namespace App\Models;

use Core\Model;

class LinkModel extends Model {
    protected $table = 'links';

    public function getUserLinks($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM links WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function findByAlias($alias) {
        $stmt = $this->db->prepare("SELECT * FROM links WHERE alias = ?");
        $stmt->execute([$alias]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO links (user_id, domain_id, long_url, alias, title, is_monetized, geo_targeting) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['user_id'],
            $data['domain_id'] ?? null,
            $data['long_url'],
            $data['alias'],
            $data['title'] ?? null,
            $data['is_monetized'],
            $data['geo_targeting'] ?? null
        ]);
    }

    public function incrementClick($id) {
        $stmt = $this->db->prepare("UPDATE links SET total_clicks = total_clicks + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
}
