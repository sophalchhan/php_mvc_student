<?php
    namespace App\Models;

    use App\Config\Database;
    use PDO;

    class Student{
        private PDO $db;

        public function __construct()
        {
            $database=new Database();

            $this->db=$database->connect();
        }

        //select all
        public function all():array{
            $sql="SELECT * FROM `students` ORDER BY id ASC";

            $stmt =$this->db->query($sql);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //select one
        public function find(int $id):array|false{
            $sql="SELECT * FROM `students` WHERE id = :id";

            $stmt =$this->db->prepare($sql);

            $stmt->execute([
                'id'=>$id
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        //insert
        public function create(array $data):bool{
            $sql="INSERT INTO `students`(`name`, `email`, `phone`, `course`) VALUES (:name,:email,:phone,:course)";

            $stmt =$this->db->prepare($sql);

            return $stmt->execute([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'phone'=>$data['phone'],
                'course'=>$data['course']
            ]);
        }

        //Update
        public function update(int $id,array $data):bool{
            $sql="UPDATE `students` SET `name`=:name,`email`=:email,`phone`=:phone,`course`=:course WHERE `id` =:id";

            $stmt =$this->db->prepare($sql);

            return $stmt->execute([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'phone'=>$data['phone'],
                'course'=>$data['course'],
                'id'=>$id
            ]);
        }

        //delete
        public function delete(int $id):bool{
            $sql="DELETE FROM `students` WHERE id=:id";

            $stmt =$this->db->prepare($sql);

            $stmt->execute([
                'id'=>$id
            ]);

            return $stmt->rowCount()>0;
        }
    }
?>