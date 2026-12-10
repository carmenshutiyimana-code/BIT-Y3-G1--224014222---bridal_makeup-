<?php
class User
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function findByEmail($email)
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email=:email');
        $statement->execute(array('email' => $email));
        return $statement->fetch();
    }

    public function create($username, $email, $password, $role = 'client')
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users(username,email,password_hash,role) VALUES(:username,:email,:password_hash,:role)'
        );
        $statement->execute(array(
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ));
    }
}
