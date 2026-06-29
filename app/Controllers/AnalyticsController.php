<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\ClickModel;
use App\Models\LinkModel;

class AnalyticsController extends Controller {
    private $clickModel;
    private $linkModel;

    public function __construct() {
        $this->clickModel = new ClickModel();
        $this->linkModel = new LinkModel();
    }

    public function show($alias) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $link = $this->linkModel->findByAlias($alias);
        if (!$link || $link['user_id'] != $_SESSION['user_id']) {
            die("Unauthorized or link not found.");
        }

        $clicks = $this->clickModel->getClicksByLink($link['id']);

        // Aggregate Data
        $devices = ['desktop' => 0, 'mobile' => 0, 'tablet' => 0, 'bot' => 0];
        $referrers = [];

        foreach ($clicks as $c) {
            $devices[$c['device_type']]++;

            $ref = empty($c['referrer']) ? 'Direct' : parse_url($c['referrer'], PHP_URL_HOST);
            if (!isset($referrers[$ref])) $referrers[$ref] = 0;
            $referrers[$ref]++;
        }

        $this->view('dashboard/analytics', [
            'title' => 'Analytics for ' . $alias,
            'link' => $link,
            'devices' => $devices,
            'referrers' => $referrers,
            'total_clicks' => count($clicks)
        ]);
    }
}
