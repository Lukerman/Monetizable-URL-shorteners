<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\QRModel;

class QRController extends Controller {
    private $qrModel;

    public function __construct() {
        $this->qrModel = new QRModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $qrs = $this->qrModel->getUserQRs($_SESSION['user_id']);
        $this->view('dashboard/qr', ['title' => 'QR Codes', 'qrs' => $qrs]);
    }

    public function generate() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->verifyCsrfOrDie();

        $name = $_POST['name'] ?? 'Untitled QR';
        $data = $_POST['data'] ?? '';

        if (empty($data)) die("Data is required to generate QR code.");

        // Using a free Google Chart API to generate the QR code image URL for MVP
        // In production, we'd use a PHP library like endroid/qr-code
        $qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($data) . "&choe=UTF-8";

        $this->qrModel->create([
            'user_id' => $_SESSION['user_id'],
            'name' => $name,
            'data' => $data,
            'type' => 'url',
            'settings' => json_encode(['image_url' => $qr_url])
        ]);

        $this->redirect('/qr-codes');
    }
}
