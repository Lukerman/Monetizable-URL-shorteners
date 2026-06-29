<?php
namespace App\Models;

use Core\Model;

class ClickModel extends Model {
    protected $table = 'clicks';

    public function logClick($link_id) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $referrer = $_SERVER['HTTP_REFERER'] ?? 'Direct';

        // Basic parsing, would be expanded with a proper UA parser library in production
        $device_type = 'desktop';
        if (preg_match('/(mobile|android|iphone|ipad)/i', $user_agent)) {
            $device_type = 'mobile';
        }

        $stmt = $this->db->prepare("INSERT INTO clicks (link_id, ip_address, referrer, device_type) VALUES (?, ?, ?, ?)");
        $stmt->execute([$link_id, $ip, $referrer, $device_type]);
    }

    public function getClicksByLink($link_id) {
        $stmt = $this->db->prepare("SELECT * FROM clicks WHERE link_id = ? ORDER BY created_at DESC");
        $stmt->execute([$link_id]);
        return $stmt->fetchAll();
    }
}
