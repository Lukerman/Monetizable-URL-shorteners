<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', ['title' => 'Login - LinkSphere Pro']);
    }

    public function login() {
        $this->verifyCsrfOrDie();

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];

            if (isset($_POST['remember_me'])) {
                $token = bin2hex(random_bytes(32));
                $this->userModel->updateRememberToken($user['id'], $token);
                setcookie('remember_me', $token, time() + (86400 * 30), "/", "", isset($_SERVER["HTTPS"]), true); // 30 days
            }

            $this->redirect('/dashboard');
        }

        $this->view('auth/login', ['error' => 'Invalid credentials', 'title' => 'Login']);
    }

    public function registerForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/register', ['title' => 'Register - LinkSphere Pro']);
    }

    public function register() {
        $this->verifyCsrfOrDie();

        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            return $this->view('auth/register', ['error' => 'All fields required', 'title' => 'Register']);
        }

        if ($this->userModel->findByEmail($email)) {
            return $this->view('auth/register', ['error' => 'Email already exists', 'title' => 'Register']);
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create($username, $email, $hashed);

        $this->redirect('/login?registered=1');
    }

    public function logout() {
        if (isset($_COOKIE['remember_me'])) {
            $token = $_COOKIE['remember_me'];
            $user = $this->userModel->findByRememberToken($token);
            if ($user) {
                $this->userModel->updateRememberToken($user['id'], null);
            }
            setcookie('remember_me', '', time() - 3600, "/");
        }

        session_destroy();
        $this->redirect('/');
    }
}
