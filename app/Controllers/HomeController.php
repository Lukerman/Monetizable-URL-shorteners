<?php
namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller {
    public function index() {
        $this->view('front/home', ['title' => 'LinkSphere Pro - Enterprise URL Shortener & Link Management']);
    }
}
