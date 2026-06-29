<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\UserModel;
use App\Models\SettingModel;

class DeveloperController extends Controller {
    public function apiDocs() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $userModel = new UserModel();
        $user = $userModel->find($_SESSION['user_id']);

        $settingModel = new SettingModel();
        $site_url = rtrim($settingModel->get('site_url') ?: 'http://' . $_SERVER['HTTP_HOST'], '/');

        $this->view('dashboard/api', [
            'title' => 'Developer API',
            'user' => $user,
            'site_url' => $site_url
        ]);
    }
}
