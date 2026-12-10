<?php
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/Catalog.php';
class BookingController
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function create()
    {
        $user = require_login();
        $catalog = new Catalog($this->pdo);
        $artists = $catalog->artists();
        $services = $catalog->services();
        $errors = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $name = trim(isset($_POST['client_name']) ? $_POST['client_name'] : '');
            $phone = trim(isset($_POST['client_phone']) ? $_POST['client_phone'] : '');
            $artistId = filter_var(isset($_POST['artist_id']) ? $_POST['artist_id'] : null, FILTER_VALIDATE_INT);
            $serviceId = filter_var(isset($_POST['service_id']) ? $_POST['service_id'] : null, FILTER_VALIDATE_INT);
            $eventDate = isset($_POST['event_date']) ? $_POST['event_date'] : '';
            if (strlen($name) < 2 || strlen($name) > 100) $errors[] = 'Client name must be 2–100 characters.';
            if (!valid_phone($phone)) $errors[] = 'Enter a valid phone number.';
            if (!$artistId || !$serviceId) $errors[] = 'Choose an artist and service.';
            $date = DateTime::createFromFormat('Y-m-d', $eventDate);
            if (!$date || $date->format('Y-m-d') !== $eventDate || $eventDate < date('Y-m-d')) $errors[] = 'Choose today or a future event date.';
            if (!$errors) {
                (new Book($this->pdo))->create(array(
                    'user_id' => $user['user_id'], 'client_name' => $name, 'client_phone' => $phone,
                    'artist_id' => $artistId, 'service_id' => $serviceId, 'event_date' => $eventDate
                ));
                flash('Your booking request was submitted.');
                redirect_to('?page=bookings');
            }
            http_response_code(422);
        }
        require dirname(__DIR__) . '/views/bookings/create.php';
    }

    public function index()
    {
        $user = require_login();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = filter_var(isset($_POST['booking_id']) ? $_POST['booking_id'] : null, FILTER_VALIDATE_INT);
            if (isset($_POST['action']) && $_POST['action'] === 'cancel' && $id) {
                (new Book($this->pdo))->cancel($id, $user['user_id']);
                flash('Booking cancelled.');
                redirect_to('?page=bookings');
            }
        }
        $bookings = (new Book($this->pdo))->forUser($user['user_id']);
        require dirname(__DIR__) . '/views/bookings/index.php';
    }
}
