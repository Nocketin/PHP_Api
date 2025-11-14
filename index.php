<?php
header("Content-Type: application/json");

require_once "./config/Database.php";
require_once "./config/Auth.php";

//Функция для установки ответа с ошибкой
function errorResponse(int $code, $message)
{
    http_response_code($code);
    echo json_encode(["message" => $message]);
}

$method = $_SERVER["REQUEST_METHOD"];
$api_key = getallheaders()["Api"] ?? 0;
$url_fragments = explode('/', parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));

// Получение параметров подключения из переменных окружения или использование значений по умолчанию
$db_host = getenv("DB_HOST") ?: "mysql:host=localhost;dbname=api_db";
$db_user = getenv("DB_USER") ?: "root";
$db_password = getenv("DB_PASSWORD") ?: "password";

$conn = (new Database($db_host, $db_user, $db_password))->getConnection();
// Проверка подключения к БД
if ($conn == null) {
    errorResponse(500, "Server DB is not available");
    exit();
}

$auth = new Auth($api_key, $conn);
//Проверка ключа api
if (!$auth->check_api_key()) {
    errorResponse(401, "Not valid API key");
    exit();
}

//Id владельца api ключа
$chg_user = $auth->getId();

//Обработка запросов
switch ($method) {
    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        //Если неверное тело запроса
        if ($data == null) {
            errorResponse(400, "Not appropriate request body");
            exit();
        } elseif (!isset(
            $data["name"],
            $data["value"]
        )) {
            errorResponse(400, "Necessary params are missed");
            exit();
        }

        //Получение будущего id для последующего возврата клиенту новой записи
        $new_id = null;
        $conn->query("SET information_schema_stats_expiry = 0"); //для обновления системной таблицы
        $auto_inc = $conn->query("SELECT AUTO_INCREMENT
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = 'api_db' AND TABLE_NAME = 'options'");
        $new_id = ($auto_inc->fetch(PDO::FETCH_ASSOC))["AUTO_INCREMENT"];

        try {
            $stmt = $conn->prepare(
                "INSERT options (name, value, change_user) 
                    VALUES (?, ?, ?)"
            );
            $stmt->bindParam(1, $data["name"], PDO::PARAM_STR);
            $stmt->bindParam(2, $data["value"], PDO::PARAM_STR);
            $stmt->bindParam(3, $chg_user, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            errorResponse(400, "Unapproriate values of params");
            exit();
        }

        $new_data = $conn->query("SELECT * FROM options WHERE id = " . $new_id)->fetch(PDO::FETCH_ASSOC);

        http_response_code(201);
        echo json_encode([
            "message" => "Option added successfully",
            "option" => array(
                "id" => $new_data["id"],
                "name" => $new_data["name"],
                "value" => $new_data["value"],
                "change_user" => $new_data["change_user"]
            )
        ]);
        break;

    case "GET":
        //Получить весь список
        if (sizeof($url_fragments) == 3) {
            $data =  $conn->query("SELECT * FROM options");
            $options = array();
            while ($option = $data->fetch()) {
                $options[] = [
                    "id" => $option["id"],
                    "name" => $option["name"],
                    "value" => $option["value"],
                    "change_user" => $option["change_user"]
                ];
            }
            http_response_code(200);
            echo json_encode([
                "message" => "Content received successfully",
                "options" => $options
            ]);
            //Опция по id
        } elseif (sizeof($url_fragments) == 4 && is_numeric($url_fragments[3])) {
            $data =  $conn->query("SELECT * FROM options WHERE id = " . $url_fragments[3]);
            $option = $data->fetch();

            if ($option != null) {
                http_response_code(200);
                echo json_encode([
                    "message" => "Content received successfully",
                    "option" => array(
                        "id" => $option["id"],
                        "name" => $option["name"],
                        "value" => $option["value"],
                        "change_user" => $option["change_user"]
                    )
                ]);
            } else {
                errorResponse(404, "Option is not found");
            }
        } else {
            errorResponse(404, "Invalid URL");
        }
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);

        //Получение  id из url
        $upd_id = $url_fragments[3] ?? null;

        if ($upd_id == null) {
            errorResponse(400, "Invalid URL for PUT request");
            exit();
        }

        //Если неверное тело запроса
        if ($data == null) {
            errorResponse(400, "Not appropriate request body");
            exit();
        } elseif (!isset(
            $data["name"],
            $data["value"]
        )) {
            errorResponse(400, "Necessary params are missed");
            exit();
        }

        //Проверка существования опции
        $db_data =  $conn->query("SELECT * FROM options WHERE id = " . $url_fragments[3]);
        $option = $db_data->fetch();
        if ($option == null) {
            errorResponse(404, "Option is not found");
            exit();
        }

        try {
            $stmt = $conn->prepare(
                "UPDATE options 
                    SET name = ?,
                        value = ?,
                        change_user = ?
                    WHERE id = ?"
            );
            $stmt->bindParam(1, $data["name"], PDO::PARAM_STR);
            $stmt->bindParam(2, $data["value"], PDO::PARAM_STR);
            $stmt->bindParam(3, $chg_user, PDO::PARAM_INT);
            $stmt->bindParam(4, $upd_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            errorResponse(400, "Unapproriate values of params");
            exit();
        }

        $new_data = $conn->query("SELECT * FROM options WHERE id = " . $upd_id)->fetch(PDO::FETCH_ASSOC);

        http_response_code(201);
        echo json_encode([
            "message" => "Option updated successfully",
            "option" => array(
                "id" => $new_data["id"],
                "name" => $new_data["name"],
                "value" => $new_data["value"],
                "change_user" => $new_data["change_user"]
            )
        ]);
        break;

    case "DELETE":
        $del_id = $url_fragments[3] ?? null;
        if ($del_id == null) {
            errorResponse(400, "Invalid URL for DELETE request");
            exit();
        }

        //Проверка существования опции
        $data =  $conn->query("SELECT * FROM options WHERE id = " . $url_fragments[3]);
        $option = $data->fetch();
        if ($option == null) {
            errorResponse(404, "Option is not found");
            exit();
        }

        $conn->query("DELETE FROM options WHERE id = " . $url_fragments[3]);

        http_response_code(200);
        echo json_encode(["message" => "Option deleted successfully"]);
        break;

    default:
        errorResponse(405, "Method " . $method . " is not allowed");
        exit();
}
