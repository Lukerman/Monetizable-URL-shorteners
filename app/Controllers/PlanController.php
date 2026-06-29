<?php
namespace App\Controllers;

use Core\Controller;
use Core\Database;

class PlanController extends Controller {

    public function pricing() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM plans WHERE status = 'active'");
        $plans = $stmt->fetchAll();

        $this->view('front/pricing', [
            'title' => 'Pricing - LinkSphere Pro',
            'plans' => $plans
        ]);
    }

    public function checkout($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login?error=Please login to subscribe.');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM plans WHERE id = ?");
        $stmt->execute([$id]);
        $plan = $stmt->fetch();

        if (!$plan) {
            $this->redirect('/pricing?error=Invalid plan selected.');
        }

        // Mock Stripe Checkout for SaaS
        $this->view('front/checkout', [
            'title' => 'Checkout - ' . $plan['name'],
            'plan' => $plan
        ]);
    }

    public function processCheckout() {
        $this->verifyCsrfOrDie();

        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $plan_id = $_POST['plan_id'] ?? null;

        // In a real application, you would verify the Stripe payment intent here.
        // For MVP, we will simulate a successful upgrade.

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET plan_id = ? WHERE id = ?");
        $stmt->execute([$plan_id, $_SESSION['user_id']]);

        $this->redirect('/dashboard?success=Your account has been upgraded successfully!');
    }
}
