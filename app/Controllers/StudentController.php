<?php
    namespace App\Controllers;

    use App\Models\Student;
    use PDOException;

    class StudentController{
        private Student $studentModel;

        public function __construct()
        {
            $this->studentModel=new Student();
        }

        //Read
        public function index():void{
            $students = $this->studentModel->all();

            $message = getFlash();

            require __DIR__ .'/../Views/students/index.php';
        }

        //show create form
        public function create():void{
            $errors=[];

            $student=[
                'name'=>'',
                'email'=>'',
                'phone'=>'',
                'course'=>'',
            ];

            require __DIR__ .'/../Views/students/create.php';
        }

        //store
        public function store():void{
            verifyCsrf();

            $data=$this->getFormData();

            $errors = $this->validate($data);

            if(!empty($errors)){
                http_response_code(422);

                $student=$data;

                require __DIR__ . '/../Views/students/create.php';
                return;
            }

            try{
                $this->studentModel->create($data);

                setFlash('success', 'Student created successfully!');

                $this->redirect('?url=students');

            }catch(PDOException $e){
                if($e->getCode()==='23000'){
                    $errors[]='Email already exists.';
                }else{
                    error_log($e->getMessage());
                    $errors[] = 'Unable to create student.';
                }

                http_response_code(422);

                $student=$data;

                require __DIR__ .'/../Views/students/create.php';
            }
        }

        //Show Edit 
        public function edit(): void{
            $id=$this->getId($_GET['id'] ?? null);

            $student=$this->studentModel->find($id);

            if(!$student){
                $this->notFound();
            }

            $errors=[];

            require __DIR__ . '/../Views/students/edit.php';
        }

        //Update
        public function update(): void{
            verifyCsrf();

            $id=$this->getId($_POST['id'] ?? null);

            $existingStudent=$this->studentModel->find($id);

            if(!$existingStudent){
                $this->notFound();
            }

            $data =$this->getFormData();

            $errors=$this->validate($data);

            if(!empty($errors)){
                http_response_code(422);

                $student=array_merge($existingStudent,$data);

                require __DIR__ . '/../Views/students/edit.php';

                return;
            }

            try{
                $this->studentModel->update($id,$data);

                setFlash('success', 'Student update successfully!');

                $this->redirect('?url=students');

            }catch(PDOException $e){
                if($e->getCode()==='23000'){
                    $errors[]='Email already exists.';
                }else{
                    error_log($e->getMessage());
                    $errors[] = 'Unable to updated student.';
                }

                http_response_code(422);

                $student=$data;

                require __DIR__ .'/../Views/students/edit.php';
            }

        }

        //Delete
        public function delete():void{

            // Check request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Method not allowed.');
            }
            verifyCsrf();

            $id=$this->getId($_POST['id'] ?? null);

            $delete=$this->studentModel->delete($id);

            setFlash(
                $delete ? 'success' : 'error',
                $delete
                    ? 'Student deleted successfully!'
                    : 'Student not found.'
            );

            $this->redirect('?url=students');
        }

        // GET FORM DATA
        private function getFormData(): array{
            return[
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'course' => trim($_POST['course'] ?? '')
            ];
        }

        // VALIDATION
        private function validate(array $data):array{
            
            $errors=[];

            if($data['name']=== '' || strlen($data['name'])>100){
                $errors[]='Name is required (maximum 100 characters).';
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) {
                $errors[] = 'Please enter a valid email.';
            }

            if (!preg_match('/^[0-9+\-\s]{8,20}$/', $data['phone'])) {
                $errors[] = 'Phone must be 8-20 characters.';
            }

            $allowedCourses = [
            'PHP',
            'React JS',
            'Angular',
            'Database',
            'Networking'
            ];

            if (!in_array($data['course'], $allowedCourses, true)) {
            $errors[] = 'Please select a valid course.';
            }

            return $errors;
        }

        // VALIDATE ID
        private function getId($value):int{

            $id = filter_var($value,FILTER_VALIDATE_INT);

            if(!$id || $id <1){
                http_response_code(400);
                exit('Invalid student ID.');
            }
            return $id;
        }

        // REDIRECT
        private function redirect(string $url):void{
            header("Location: $url");
            exit;
        }

        //404
        private function notFound():void{
            http_response_code(404);
            exit('Student not found.');
        }
    }
?>