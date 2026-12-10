<?php
class Catalog
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function artists()
    {
        return $this->pdo->query('SELECT * FROM artists ORDER BY full_name')->fetchAll();
    }

    public function services($search = null)
    {
        if ($search !== null && trim($search) !== '') {
            $statement = $this->pdo->prepare('SELECT * FROM services WHERE name LIKE :search ORDER BY name LIMIT 20');
            $statement->execute(array('search' => '%' . $search . '%'));
            return $statement->fetchAll();
        }
        return $this->pdo->query('SELECT * FROM services ORDER BY name')->fetchAll();
    }
}
