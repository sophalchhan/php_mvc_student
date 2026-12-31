<?php
    namespace App\Models;

    use App\Config\Database;
    use PDO;

    class User{
        private PDO $db;

        public function __construct()
        {
            $this->db=(new Database())->connect();
        }

        // Find user by email
        public function findByEmail(string $email): array|false{

            $sql ="SELECT * FROM `users` WHERE email = :email LIMIT 1";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['email'=>$email]);

            return $stmt->fetch();
        }

        // Create new user
        public function create(string $name,string $email,string $password):bool{

            $sql="INSERT INTO `users`(`name`, `email`, `password`) VALUES (:name,:email,:password)";

            $stmt =$this->db->prepare($sql);

            return $stmt->execute(['name'=>$name,'email'=>$email,'password'=>$password]);
        }

    }
?>