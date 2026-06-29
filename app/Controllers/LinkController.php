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

        $domainModel = new \App\Models\DomainModel();
        $active_domains = $domainModel->getActiveUserDomains($_SESSION['user_id']);

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'links' => $links,
            'active_domains' => $active_domains
        ]);
    }

    public function shorten() {
        $user_id = null;

        // Support Session Auth or Bearer Token API Auth
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $token = $_POST['csrf_token'] ?? '';
            if (!\Core\Security::verifyCsrfToken($token)) {
                $this->json(['error' => 'CSRF Token Verification Failed'], 403);
                return;
            }
        } else {
            // API Key Check
            $headers = getallheaders();
            if (isset($headers['Authorization'])) {
                $token = str_replace('Bearer ', '', $headers['Authorization']);
                $userModel = new \App\Models\UserModel();
                // Find user by api_key requires a new method or direct query
                $stmt = \Core\Database::getInstance()->getConnection()->prepare("SELECT id FROM users WHERE api_key = ?");
                $stmt->execute([$token]);
                $u = $stmt->fetch();
                if ($u) {
                    $user_id = $u['id'];
                }
            }
        }

        if (!$user_id) {
            $this->json(['error' => 'Unauthorized'], 401);
            return;
        }

        // Support JSON Payload for API
        $input = json_decode(file_get_contents('php://input'), true);
        if ($input) {
            $_POST = array_merge($_POST, $input);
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

        $domain_id = !empty($_POST['domain_id']) ? $_POST['domain_id'] : null;
        $title = $_POST['title'] ?? null;

        // Security check: ensure domain belongs to user
        if ($domain_id) {
            $domainModel = new \App\Models\DomainModel();
            $d = $domainModel->findByIdAndUser($domain_id, $user_id);
            if (!$d) {
                $this->json(['error' => 'Invalid custom domain selected']);
                return;
            }
        }

        // Process Geo Targeting Payload
        $geo_targeting = null;
        if (!empty($_POST['geo_country']) && is_array($_POST['geo_country'])) {
            $geo_data = [];
            foreach ($_POST['geo_country'] as $i => $country) {
                if (!empty($country) && !empty($_POST['geo_url'][$i])) {
                    $geo_data[strtoupper(trim($country))] = trim($_POST['geo_url'][$i]);
                }
            }
            if (!empty($geo_data)) {
                $geo_targeting = json_encode($geo_data);
            }
        }

        $this->linkModel->create([
            'user_id' => $user_id,
            'domain_id' => $domain_id,
            'long_url' => $long_url,
            'alias' => $alias,
            'title' => $title,
            'is_monetized' => $is_monetized,
            'geo_targeting' => $geo_targeting
        ]);

        $short_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . $alias;

        if ($domain_id) {
            $domainModel = new \App\Models\DomainModel();
            $d = $domainModel->findByIdAndUser($domain_id, $user_id);
            if ($d) {
                $short_url = "http://" . $d['domain'] . "/" . $alias;
            }
        }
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
        $cache_key = 'link_' . $alias;
        $link = \Core\Cache::get($cache_key);

        if (!$link) {
            $link = $this->linkModel->findByAlias($alias);
            if ($link) {
                // Cache the link data for 10 minutes to speed up the redirect engine
                \Core\Cache::set($cache_key, $link, 600);
            }
        }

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

        // Check Geo-Targeting Rule Before Redirect
        $destination_url = $link['long_url'];
        $user_country = 'Unknown';

        // Very basic mock IP to Country logic (for MVP demo). In production use GeoIP2 or Cloudflare header.
        if (isset($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            $user_country = $_SERVER['HTTP_CF_IPCOUNTRY'];
        }

        if (!empty($link['geo_targeting'])) {
            $geo_rules = json_decode($link['geo_targeting'], true);
            if ($geo_rules && isset($geo_rules[$user_country])) {
                $destination_url = $geo_rules[$user_country];
            }
        }

        // Log Click (Analytics)
        $clickModel = new ClickModel();
        $clickModel->logClick($link['id']);
        $this->linkModel->incrementClick($link['id']);

        // Check if monetization/interstitial is enabled
        if ($link['is_monetized'] == 1) {
            // Credit the link owner for the monetized click (e.g. $0.001 per click = $1 CPM)
            $earningModel = new \App\Models\EarningModel();
            $earningModel->logEarning($link['user_id'], 0.001, 'click', 'Monetized click on alias: ' . $alias);

            $settingModel = new SettingModel();
            $ad_js = $settingModel->get('ad_interstitial_js');
            $this->view('front/interstitial', [
                'link' => $link,
                'destination_url' => $destination_url,
                'ad_js' => $ad_js
            ]);
        } else {
            // Direct Redirect
            $this->redirect($destination_url);
        }
    }
}
