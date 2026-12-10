<?php
require dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/models/Catalog.php';
require_once dirname(__DIR__) . '/app/models/Book.php';
require_once dirname(__DIR__) . '/app/models/User.php';
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/BookingController.php';
require_once dirname(__DIR__) . '/app/controllers/AdminController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$auth = new AuthController($pdo);
ob_start();
switch ($page) {
    case 'home':
        $catalog = new Catalog($pdo);
        $artists = $catalog->artists();
        $services = $catalog->services();
        require dirname(__DIR__) . '/app/views/home.php';
        break;
    case 'register': $auth->register(); break;
    case 'login': $auth->login(); break;
    case 'logout':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
        $auth->logout(); break;
    case 'book': (new BookingController($pdo))->create(); break;
    case 'bookings': (new BookingController($pdo))->index(); break;
    case 'admin': (new AdminController($pdo))->index(); break;
    default:
        http_response_code(404);
        require dirname(__DIR__) . '/app/views/not-found.php';
}
$content = ob_get_clean();
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);
require dirname(__DIR__) . '/app/views/layout.php';
