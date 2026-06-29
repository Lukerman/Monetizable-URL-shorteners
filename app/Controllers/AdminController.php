<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\SettingModel;
use App\Models\UserModel;

class AdminController extends Controller {
    private $settingModel;
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'superadmin') {
            $this->redirect('/');
        }
        $this->settingModel = new SettingModel();
        $this->userModel = new UserModel();
    }

    public function settings() {
        $settings = [
            'site_name' => $this->settingModel->get('site_name'),
            'ad_interstitial_js' => $this->settingModel->get('ad_interstitial_js'),
            'stripe_public_key' => $this->settingModel->get('stripe_public_key'),
            'ai_api_key' => $this->settingModel->get('ai_api_key'),
        ];

        $this->view('admin/settings', ['title' => 'Admin Settings', 'settings' => $settings]);
    }

    public function saveSettings() {
        $this->verifyCsrfOrDie();

        foreach ($_POST as $key => $value) {
            if ($key !== 'csrf_token') {
                $this->settingModel->update($key, $value);
            }
        }
        $this->redirect('/admin/settings?success=1');
    }

    public function users() {
        $users = $this->userModel->all();
        $this->view('admin/users', ['title' => 'Manage Users', 'users' => $users]);
    }
}
