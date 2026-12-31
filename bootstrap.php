<?php
    session_start();

    // Autoload Classes
    spl_autoload_register(function ($class){

        $prefix = 'App\\';

        $baseDir = __DIR__ . '/app/';

        $prefixLength = strlen($prefix);

        if(strncmp($prefix,$class,$prefixLength) !==0){
            return;
        }

        $relativeClass = substr($class, $prefixLength);

        $file=$baseDir . str_replace(
            '\\',
            DIRECTORY_SEPARATOR,
            $relativeClass
        ).'.php';

        if (file_exists($file)) {
        require_once $file;
        }
    });

    // Escape HTML Output
    function e($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }

    // CSRF Token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    // Flash Message
    function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'=>$type,
            'message'=>$message,
        ];
    }

    function getFlash(): ?array
    {
        $message = $_SESSION['flash'] ?? null;

        unset($_SESSION['flash']);

        return $message;
    }

    // Verify CSRF
    function verifyCsrf(): void{
    $token = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !is_string($sessionToken) ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $token)
        ) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }
    }
?>