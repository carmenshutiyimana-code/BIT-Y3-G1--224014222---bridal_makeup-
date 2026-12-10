<?php
class Book
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function create($data)
    {
        $sql = 'INSERT INTO bookings (user_id,client_name,client_phone,artist_id,service_id,event_date,status)
                VALUES (:user_id,:client_name,:client_phone,:artist_id,:service_id,:event_date,"pending")';
        $statement = $this->pdo->prepare($sql);
        $statement->execute($data);
    }

    public function forUser($userId)
    {
        $sql = 'SELECT b.*,a.full_name artist_name,s.name service_name,s.price
                FROM bookings b JOIN artists a ON a.artist_id=b.artist_id
                JOIN services s ON s.service_id=b.service_id
                WHERE b.user_id=:user_id ORDER BY b.event_date DESC';
        $statement = $this->pdo->prepare($sql);
        $statement->execute(array('user_id' => $userId));
        return $statement->fetchAll();
    }

    public function cancel($bookingId, $userId)
    {
        $sql = 'UPDATE bookings SET status="cancelled" WHERE booking_id=:booking_id AND user_id=:user_id
                AND status IN ("pending","confirmed")';
        $statement = $this->pdo->prepare($sql);
        $statement->execute(array('booking_id' => $bookingId, 'user_id' => $userId));
        return $statement->rowCount() > 0;
    }
}
