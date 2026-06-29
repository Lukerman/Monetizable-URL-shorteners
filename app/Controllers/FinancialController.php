<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\UserModel;
use App\Models\EarningModel;
use App\Models\WithdrawalModel;

class FinancialController extends Controller {
    private $userModel;
    private $earningModel;
    private $withdrawalModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $this->userModel = new UserModel();
        $this->earningModel = new EarningModel();
        $this->withdrawalModel = new WithdrawalModel();
    }

    public function index() {
        $user_id = $_SESSION['user_id'];
        $user = $this->userModel->find($user_id);
        $earnings = $this->earningModel->getUserEarnings($user_id);
        $withdrawals = $this->withdrawalModel->getUserWithdrawals($user_id);

        $this->view('dashboard/financial', [
            'title' => 'Earnings & Withdrawals',
            'user' => $user,
            'earnings' => $earnings,
            'withdrawals' => $withdrawals
        ]);
    }

    public function requestWithdrawal() {
        $this->verifyCsrfOrDie();

        $user_id = $_SESSION['user_id'];
        $amount = (float) ($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? '';
        $details = $_POST['details'] ?? '';

        $user = $this->userModel->find($user_id);

        if ($amount < 5.00) {
            $this->redirect('/financial?error=Minimum withdrawal amount is $5.00');
        }

        if ($amount > $user['balance']) {
            $this->redirect('/financial?error=Insufficient balance');
        }

        if (empty($method) || empty($details)) {
            $this->redirect('/financial?error=Please provide payment method and details');
        }

        // Deduct from balance
        $db = \Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        $stmt->execute([$amount, $user_id]);

        // Create withdrawal record
        $this->withdrawalModel->create($user_id, $amount, $method, $details);

        $this->redirect('/financial?success=Withdrawal requested successfully');
    }
}
