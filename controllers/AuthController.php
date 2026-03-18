<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->userModel = new User($db);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $phone = $_POST['phone'] ?? '';

            // Basic validation
            if (empty($name) || empty($email) || empty($password)) {
                $_SESSION['error'] = "All fields are required.";
                header("Location: " . BASE_URL . "/register.php");
                exit();
            }

            if ($this->userModel->findByEmail($email)) {
                $_SESSION['error'] = "Email already exists.";
                header("Location: " . BASE_URL . "/register.php");
                exit();
            }

            if ($this->userModel->register($name, $email, $password, $phone)) {
                $_SESSION['success'] = "Registration successful! Please log in.";
                header("Location: " . BASE_URL . "/login.php");
                exit();
            } else {
                $_SESSION['error'] = "Something went wrong. Please try again.";
                header("Location: " . BASE_URL . "/register.php");
                exit();
            }
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['error'] = "Email and password are required.";
                header("Location: " . BASE_URL . "/login.php");
                exit();
            }

            $user = $this->userModel->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: " . BASE_URL . "/admin/dashboard.php");
                } else {
                    header("Location: " . BASE_URL . "/index.php");
                }
                exit();
            } else {
                $_SESSION['error'] = "Invalid email or password.";
                header("Location: " . BASE_URL . "/login.php");
                exit();
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "/login.php");
        exit();
    }
}
?>
