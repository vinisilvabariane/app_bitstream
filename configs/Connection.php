<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app_bitstream/configs/ErrorHandler.php";
class Connection
{
    private $errorHandler;
    private $pdoExceptionHandler;
    private $host;
    private $user;
    private $password;
    private $db_name = 'bitstream';

    public function __construct()
    {
        $this->errorHandler = new ErrorHandler;
        $this->pdoExceptionHandler = new PDOExceptionHandler;
        set_error_handler([$this->errorHandler, 'errorHandler']);
        set_exception_handler([$this->errorHandler, 'exceptionHandler']);

        $this->db_name = getenv('DB_NAME') ?: $this->db_name;

        if (getenv('DB_HOST') || getenv('DB_USER') || getenv('DB_PASSWORD')) {
            $this->host = getenv('DB_HOST') ?: 'localhost';
            $this->user = getenv('DB_USER') ?: 'root';
            $this->password = getenv('DB_PASSWORD') ?: '';
            return;
        }

        switch ($_SERVER["HTTP_HOST"] ?? '') {
            case "":
                $this->host = "";
                $this->user = "";
                $this->password = '';
                break;
            default:
                $this->host = "localhost";
                $this->user = "root";
                $this->password = "";
                break;
        }
    }

    public function getConnection(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->user,
                $this->password
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
            throw $e;
        }
    }
}
