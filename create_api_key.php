<?php
/**
 * Скрипт для создания тестового API ключа
 * Запустите этот файл один раз через браузер или командную строку
 */

require_once "./config/Database.php";

// Получение параметров подключения
$db_host = getenv("DB_HOST") ?: "mysql:host=localhost;dbname=api_db";
$db_user = getenv("DB_USER") ?: "root";
$db_password = getenv("DB_PASSWORD") ?: "password";

$conn = (new Database($db_host, $db_user, $db_password))->getConnection();

if ($conn == null) {
    die("Ошибка подключения к базе данных!\n");
}

// Генерация простого тестового ключа
$test_api_key = "test_key_12345";

// Хеширование ключа
$hashed_key = password_hash($test_api_key, PASSWORD_DEFAULT);

try {
    // Проверка, есть ли уже активные ключи
    $stmt = $conn->query("SELECT COUNT(*) as count FROM api_keys WHERE is_active = TRUE");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        echo "В базе данных уже есть активные API ключи.\n";
        echo "Если вы забыли свой ключ, вы можете создать новый или проверить существующие.\n\n";
        
        // Показываем все активные ключи (только для демонстрации - в продакшене не рекомендуется)
        $stmt = $conn->query("SELECT id, user_id FROM api_keys WHERE is_active = TRUE");
        echo "Активные ключи (ID):\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - ID: " . $row['id'] . ", User ID: " . $row['user_id'] . "\n";
        }
        echo "\nПримечание: Для проверки ключа используйте тестовый ключ: " . $test_api_key . "\n";
    } else {
        // Вставка нового ключа
        $stmt = $conn->prepare("INSERT INTO api_keys (api_key, user_id, is_active) VALUES (?, ?, ?)");
        $stmt->execute([$hashed_key, 1, true]);
        
        echo "API ключ успешно создан!\n\n";
        echo "Ваш API ключ: " . $test_api_key . "\n";
        echo "Используйте этот ключ в заголовке 'Api' при запросах к API.\n";
        echo "\nПример использования в Postman/Insomnia:\n";
        echo "Заголовок: Api\n";
        echo "Значение: " . $test_api_key . "\n";
    }
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}

