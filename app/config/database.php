<?php
    namespace App\Config;

    use PDO;
    use PDOException;

    class Database{

        private string $host = 'localhost';
        private string $dbname = 'php_mvc_student';
        private string $username = 'root';
        private string $password = '';

        public function connect():PDO{
            try{
                $pdo=new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
                return $pdo;
            }catch(PDOException $e){
                error_log($e->getMessage());
                throw new PDOException('Database connection failed.');
            }
        }
    }
?>