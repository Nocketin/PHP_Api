<?php
//Чтение данных из файла переменных окружения
$env_file = __DIR__ . "/../.env";
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            // Пропускаем комментарии и пустые строки
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                putenv(sprintf('%s=%s', $key, $value));
            }
        }
    }
}

class Database
{
    private  $host;
    private  $user;
    private   $password;
    private  $conn = null;

    public function __construct(
        $host = "mysql:host=localhost;dbname=api_db",
        $user = "root",
        $password = "password"
    ) {
        $this->host = $host;
        $this->password = $password;
        $this->user = $user;
    }


    public function getConnection()
    {
        if ($this->conn == null) {
            try {
                $conn = new PDO($this->host, $this->user, $this->password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn = $conn;
            } catch (PDOException $e) {
                error_log("Database connection error: " . $e->getMessage());
                return null;
            }
        }
        return $this->conn;
    }
}
