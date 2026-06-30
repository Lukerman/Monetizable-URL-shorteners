<?php
namespace App\Models;

use Core\Model;

class BioModel extends Model {
    protected $table = 'bio_pages';

    public function getUserPages($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM bio_pages WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function findByAlias($alias) {
        $stmt = $this->db->prepare("SELECT * FROM bio_pages WHERE alias = ?");
        $stmt->execute([$alias]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO bio_pages (user_id, alias, title, content) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['user_id'],
            $data['alias'],
            $data['title'],
            $data['content']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE bio_pages SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([
            $data['title'],
            $data['content'],
            $id
        ]);
    }
}
