<?php
require_once dirname(__DIR__) . '/models/User.php';
class AuthController
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function register()
    {
        $errors = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
            $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            if (strlen($username) < 2 || strlen($username) > 80) $errors[] = 'Username must be 2–80 characters.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
            if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
            if ((new User($this->pdo))->findByEmail($email)) $errors[] = 'Email is already registered.';
            if (!$errors) {
                (new User($this->pdo))->create($username, $email, $password);
                flash('Registration successful. Please log in.');
                redirect_to('?page=login');
            }
            http_response_code(422);
        }
        require dirname(__DIR__) . '/views/auth/register.php';
    }

    public function login()
    {
        $errors = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $user = (new User($this->pdo))->findByEmail($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid email or password.';
                http_response_code(401);
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = array(
                    'user_id' => $user['user_id'], 'username' => $user['username'],
                    'email' => $user['email'], 'role' => $user['role']
                );
                flash('Welcome, ' . $user['username'] . '.');
                redirect_to('?page=home');
            }
        }
        require dirname(__DIR__) . '/views/auth/login.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ?page=home');
        exit;
    }
}
