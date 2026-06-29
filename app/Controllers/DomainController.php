<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\DomainModel;
use App\Models\SettingModel;

class DomainController extends Controller {
    private $domainModel;
    private $settingModel;

    public function __construct() {
        $this->domainModel = new DomainModel();
        $this->settingModel = new SettingModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $domains = $this->domainModel->getUserDomains($_SESSION['user_id']);
        $site_host = parse_url($this->settingModel->get('site_url') ?: 'http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST);

        $this->view('dashboard/domains', [
            'title' => 'Custom Domains',
            'domains' => $domains,
            'target_cname' => 'cname.' . $site_host // Example target CNAME
        ]);
    }

    public function add() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->verifyCsrfOrDie();

        $domain = trim($_POST['domain'] ?? '');
        $domain = strtolower($domain);

        // Strip http/https and trailing slashes
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');

        if (empty($domain) || !preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $domain)) {
            $this->redirect('/domains?error=Invalid domain format');
        }

        if ($this->domainModel->findByDomain($domain)) {
            $this->redirect('/domains?error=Domain already exists in the system');
        }

        $this->domainModel->create($_SESSION['user_id'], $domain);
        $this->redirect('/domains?success=Domain added. Please verify DNS records.');
    }

    public function verify($id) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->verifyCsrfOrDie();

        $domainRec = $this->domainModel->findByIdAndUser($id, $_SESSION['user_id']);
        if (!$domainRec) {
            $this->redirect('/domains?error=Domain not found');
        }

        $site_host = parse_url($this->settingModel->get('site_url') ?: 'http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST);
        $target_cname = 'cname.' . $site_host;

        // Perform DNS CNAME Lookup
        $records = dns_get_record($domainRec['domain'], DNS_CNAME);
        $verified = false;

        if ($records) {
            foreach ($records as $record) {
                if (isset($record['target']) && $record['target'] === $target_cname) {
                    $verified = true;
                    break;
                }
            }
        }

        // For local development testing, allow verification if domain contains 'localhost'
        if (strpos($domainRec['domain'], 'localhost') !== false) {
            $verified = true;
        }

        if ($verified) {
            $this->domainModel->updateStatus($id, 'active');
            $this->redirect('/domains?success=Domain verified successfully!');
        } else {
            $this->domainModel->updateStatus($id, 'failed');
            $this->redirect('/domains?error=DNS verification failed. Make sure CNAME is set to ' . $target_cname);
        }
    }
}
