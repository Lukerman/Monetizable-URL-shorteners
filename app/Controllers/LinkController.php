<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\LinkModel;
use App\Models\ClickModel;
use App\Models\SettingModel;

class LinkController extends Controller {
    private $linkModel;

    public function __construct() {
        $this->linkModel = new LinkModel();
    }

    public function dashboard() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $links = $this->linkModel->getUserLinks($_SESSION['user_id']);
        $this->view('dashboard/index', ['title' => 'Dashboard', 'links' => $links]);
    }

    public function shorten() {
        if (!isset($_SESSION['user_id'])) $this->json(['error' => 'Unauthorized'], 401);

        $token = $_POST['csrf_token'] ?? '';
        if (!\Core\Security::verifyCsrfToken($token)) {
            $this->json(['error' => 'CSRF Token Verification Failed'], 403);
            return;
        }

        $long_url = $_POST['long_url'] ?? '';
        $custom_alias = $_POST['custom_alias'] ?? '';
        $is_monetized = isset($_POST['is_monetized']) ? 1 : 0;

        if (!filter_var($long_url, FILTER_VALIDATE_URL)) {
            $this->json(['error' => 'Invalid URL']);
        }

        $alias = empty($custom_alias) ? $this->generateAlias() : $custom_alias;

        if ($this->linkModel->findByAlias($alias)) {
            $this->json(['error' => 'Alias already in use']);
        }

        $this->linkModel->create([
            'user_id' => $_SESSION['user_id'],
            'long_url' => $long_url,
            'alias' => $alias,
            'is_monetized' => $is_monetized
        ]);

        $short_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . $alias;
        $this->json(['success' => true, 'short_url' => $short_url]);
    }

    private function generateAlias($length = 6) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        do {
            $alias = substr(str_shuffle($chars), 0, $length);
        } while ($this->linkModel->findByAlias($alias));
        return $alias;
    }

    public function redirectEngine($alias) {
        $link = $this->linkModel->findByAlias($alias);

        if (!$link) {
            http_response_code(404);
            die("Link not found");
        }

        if ($link['status'] !== 'active') {
            die("This link is no longer active.");
        }

        if ($link['expires_at'] && strtotime($link['expires_at']) < time()) {
            die("This link has expired.");
        }

        // Log Click (Analytics)
        $clickModel = new ClickModel();
        $clickModel->logClick($link['id']);
        $this->linkModel->incrementClick($link['id']);

        // Check if monetization/interstitial is enabled
        if ($link['is_monetized'] == 1) {
            $settingModel = new SettingModel();
            $ad_js = $settingModel->get('ad_interstitial_js');
            $this->view('front/interstitial', [
                'link' => $link,
                'ad_js' => $ad_js
            ]);
        } else {
            // Direct Redirect
            $this->redirect($link['long_url']);
        }
    }
}
