<?php
    namespace App\Middleware;

    class AuthMiddleware{

        // Protect private pages
        public static function auth():void{
            if(!isset($_SESSION['user'])){
                setFlash('error','Please login first.');

                header('Location: ?url=login');
                exit;
            }

            $timeout=1800;//30 minutes

            if(isset($_SESSION['last_activity']) && (time()-$_SESSION['last_activity'])>$timeout){
                unset($_SESSION['user'],$_SESSION['last_activity']);

                session_regenerate_id(true);

                setFlash('error', 'Session expired. Please login again.');

                header('Location: ?url=login');
                exit;
            }
            $_SESSION['last_activity'] = time();
        }

        // Prevent logged-in users from opening login/register
        public static function guest():void{
            if(isset($_SESSION['user'])){

                header('Location: ?url=students');
                exit;
            }
        }

        //check role
        public static function requireRole(string $role):void{

            self::auth();

            $currentRole=$_SESSION['user']['role'] ?? '';

            if($currentRole !==$role){
                http_response_code(403);
                require __DIR__ . '/../Views/errors/403.php';
                exit;
            }
        }

        //check User is not Admin
        public static function admin():void{
            self::requireRole('admin');
        }

        //check User is nomal user
        public static function user():void{
            self::requireRole('user');
        }

    }
?>