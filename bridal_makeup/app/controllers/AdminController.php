<?php
class AdminController
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function index()
    {
        require_admin();
        $entity = isset($_GET['entity']) ? $_GET['entity'] : 'artists';
        $allowed = array('artists', 'services', 'users', 'bookings');
        if (!in_array($entity, $allowed, true)) {
            http_response_code(404);
            exit('Unknown management section.');
        }
        $errors = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $errors = $this->save($entity);
            if (!$errors) {
                flash('Changes saved.');
                redirect_to('?page=admin&entity=' . urlencode($entity));
            }
            http_response_code(422);
        }
        $rows = $this->rows($entity);
        require dirname(__DIR__) . '/views/admin/index.php';
    }

    private function rows($entity)
    {
        $allowedOrders = array(
            'artists' => 'artist_id DESC','services' => 'service_id DESC',
            'users' => 'user_id DESC','bookings' => 'booking_id DESC'
        );
        return $this->pdo->query('SELECT * FROM ' . $entity . ' ORDER BY ' . $allowedOrders[$entity])->fetchAll();
    }

    private function save($entity)
    {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        $ids = array('artists'=>'artist_id','services'=>'service_id','users'=>'user_id','bookings'=>'booking_id');
        $id = filter_var(isset($_POST['id']) ? $_POST['id'] : null, FILTER_VALIDATE_INT);
        if ($action === 'delete') {
            if (!$id) return array('Invalid record.');
            try {
                $statement = $this->pdo->prepare('DELETE FROM ' . $entity . ' WHERE ' . $ids[$entity] . '=:' . $ids[$entity]);
                $statement->execute(array($ids[$entity] => $id));
                return array();
            } catch (PDOException $e) {
                return array('This record is in use and cannot be deleted.');
            }
        }
        if (!in_array($action, array('create','update'), true) || ($action === 'update' && !$id)) return array('Invalid action.');

        if ($entity === 'artists') {
            $data = array(
                'full_name'=>trim($_POST['full_name']), 'phone'=>trim($_POST['phone']),
                'portfolio_url'=>trim($_POST['portfolio_url']), 'rate'=>$_POST['rate']
            );
            if (strlen($data['full_name']) < 2 || !valid_phone($data['phone']) || !is_numeric($data['rate']) || $data['rate'] < 0) return array('Enter valid artist details and a non-negative rate.');
            $columns = 'full_name,phone,portfolio_url,rate';
        } elseif ($entity === 'services') {
            $data = array('name'=>trim($_POST['name']), 'price'=>$_POST['price'], 'duration_minutes'=>$_POST['duration_minutes']);
            if (strlen($data['name']) < 2 || !is_numeric($data['price']) || $data['price'] < 0 || filter_var($data['duration_minutes'], FILTER_VALIDATE_INT) === false || $data['duration_minutes'] < 1) return array('Enter valid service details.');
            $columns = 'name,price,duration_minutes';
        } elseif ($entity === 'users') {
            $data = array('username'=>trim($_POST['username']), 'email'=>trim($_POST['email']), 'role'=>$_POST['role']);
            if (strlen($data['username']) < 2 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) || !in_array($data['role'], array('client','artist','admin'), true)) return array('Enter valid user details.');
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            if ($action === 'create' || $password !== '') {
                if (strlen($password) < 8) return array('Password must be at least 8 characters.');
                $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                $columns = 'username,email,password_hash,role';
            } else {
                $columns = 'username,email,role';
            }
        } else {
            $data = array(
                'user_id'=>$_POST['user_id'],'client_name'=>trim($_POST['client_name']),
                'client_phone'=>trim($_POST['client_phone'],' '),'artist_id'=>$_POST['artist_id'],
                'service_id'=>$_POST['service_id'],'event_date'=>$_POST['event_date'],'status'=>$_POST['status']
            );
            if (strlen($data['client_name']) < 2 || !valid_phone($data['client_phone']) || !in_array($data['status'], array('pending','confirmed','completed','cancelled'), true)) return array('Enter valid booking details.');
            $columns = 'user_id,client_name,client_phone,artist_id,service_id,event_date,status';
        }

        $fields = explode(',', $columns);
        if ($action === 'create') {
            $placeholders = array();
            foreach ($fields as $field) $placeholders[] = ':' . $field;
            $sql = 'INSERT INTO ' . $entity . ' (' . $columns . ') VALUES (' . implode(',', $placeholders) . ')';
        } else {
            $assignments = array();
            foreach ($fields as $field) $assignments[] = $field . '=:' . $field;
            $sql = 'UPDATE ' . $entity . ' SET ' . implode(',', $assignments) . ' WHERE ' . $ids[$entity] . '=:' . $ids[$entity];
            $data[$ids[$entity]] = $id;
        }
        try {
            $this->pdo->prepare($sql)->execute($data);
            return array();
        } catch (PDOException $e) {
            return array('Could not save: the details may duplicate or reference a missing record.');
        }
    }
}
