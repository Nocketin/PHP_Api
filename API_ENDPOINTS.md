# API Endpoints - Документация

## Где находятся endpoints?

### 1. Файл маршрутизации: `.htaccess`
**Расположение:** `D:\PHP\tasks\PZ_2\.htaccess`

```apache
RewriteRule ^api/options(/\d*)?$ ./index.php [QSA,L]
```

Это правило перенаправляет все запросы вида `/api/options` и `/api/options/{id}` на `index.php`.

### 2. Обработка запросов: `index.php`
**Расположение:** `D:\PHP\tasks\PZ_2\index.php`

Маршрутизация происходит в строках:
- **Строка 16:** Парсинг URL: `$url_fragments = explode('/', parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));`
- **Строка 41:** Switch по HTTP методу: `switch ($method)`
- **Строки 95, 112:** Проверка количества фрагментов URL для определения endpoint

---

## Список всех Endpoints

### Базовый URL
```
http://localhost/api/options
```

**Важно:** Замените `localhost` на ваш домен/ip, если используете другой сервер.

---

### 1. GET - Получить все опции

**Endpoint:** `GET /api/options`

**Код обработки:** `index.php`, строки 93-110

**Заголовки:**
```
Api: test_key_12345
```

**Пример запроса:**
```
GET http://localhost/api/options
Headers:
  Api: test_key_12345
```

**Ответ (200 OK):**
```json
{
  "message": "Content received successfully",
  "options": [
    {
      "id": 1,
      "name": "site_name",
      "value": "Мой сайт",
      "change_user": 1
    }
  ]
}
```

---

### 2. GET - Получить опцию по ID

**Endpoint:** `GET /api/options/{id}`

**Код обработки:** `index.php`, строки 112-132

**Заголовки:**
```
Api: test_key_12345
```

**Пример запроса:**
```
GET http://localhost/api/options/1
Headers:
  Api: test_key_12345
```

**Ответ (200 OK):**
```json
{
  "message": "Content received successfully",
  "option": {
    "id": 1,
    "name": "site_name",
    "value": "Мой сайт",
    "change_user": 1
  }
}
```

**Ошибка (404):**
```json
{
  "message": "Option is not found"
}
```

---

### 3. POST - Создать новую опцию

**Endpoint:** `POST /api/options`

**Код обработки:** `index.php`, строки 42-86

**Заголовки:**
```
Api: test_key_12345
Content-Type: application/json
```

**Тело запроса (JSON):**
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

**Пример запроса:**
```
POST http://localhost/api/options
Headers:
  Api: test_key_12345
  Content-Type: application/json
Body:
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

**Ответ (201 Created):**
```json
{
  "message": "Option added successfully",
  "option": {
    "id": 1,
    "name": "site_name",
    "value": "Мой сайт",
    "change_user": 1
  }
}
```

**Ошибки:**
- **400** - Неверное тело запроса или отсутствуют обязательные поля (`name`, `value`)

---

### 4. PUT - Обновить опцию

**Endpoint:** `PUT /api/options/{id}`

**Код обработки:** `index.php`, строки 135-191

**Заголовки:**
```
Api: test_key_12345
Content-Type: application/json
```

**Тело запроса (JSON):**
```json
{
  "name": "site_name",
  "value": "Обновленное значение"
}
```

**Пример запроса:**
```
PUT http://localhost/api/options/1
Headers:
  Api: test_key_12345
  Content-Type: application/json
Body:
{
  "name": "site_name",
  "value": "Обновленное значение"
}
```

**Ответ (201 Created):**
```json
{
  "message": "Option updated successfully",
  "option": {
    "id": 1,
    "name": "site_name",
    "value": "Обновленное значение",
    "change_user": 1
  }
}
```

**Ошибки:**
- **400** - Неверный URL или отсутствуют обязательные поля
- **404** - Опция не найдена

---

### 5. DELETE - Удалить опцию

**Endpoint:** `DELETE /api/options/{id}`

**Код обработки:** `index.php`, строки 193-212

**Заголовки:**
```
Api: test_key_12345
```

**Пример запроса:**
```
DELETE http://localhost/api/options/1
Headers:
  Api: test_key_12345
```

**Ответ (200 OK):**
```json
{
  "message": "Option deleted successfully"
}
```

**Ошибки:**
- **400** - Неверный URL
- **404** - Опция не найдена

---

## Общие ошибки

### 401 Unauthorized
```json
{
  "message": "Not valid API key"
}
```
**Причина:** Неверный или отсутствующий API ключ в заголовке `Api`

### 404 Not Found
```json
{
  "message": "Invalid URL"
}
```
**Причина:** Неверный формат URL

### 500 Internal Server Error
```json
{
  "message": "Server DB is not available"
}
```
**Причина:** Проблемы с подключением к базе данных

---

## Как изменить базовый путь?

### Изменить путь в `.htaccess`:
```apache
RewriteRule ^api/options(/\d*)?$ ./index.php [QSA,L]
```

Например, для пути `/v1/options`:
```apache
RewriteRule ^v1/options(/\d*)?$ ./index.php [QSA,L]
```

### Изменить логику маршрутизации в `index.php`:
Строка 16: измените парсинг URL под ваши нужды
Строки 95, 112: измените проверку количества фрагментов URL

---

## Структура проекта

```
PZ_2/
├── .htaccess              ← Маршрутизация (строка 10)
├── index.php              ← Обработка всех запросов (строка 41+)
├── config/
│   ├── Database.php       ← Подключение к БД
│   └── Auth.php           ← Проверка API ключа
└── API_ENDPOINTS.md       ← Этот файл
```

---

## Тестирование

Используйте Postman, Insomnia или curl:

```bash
# GET все опции
curl -H "Api: test_key_12345" http://localhost/api/options

# GET опцию по ID
curl -H "Api: test_key_12345" http://localhost/api/options/1

# POST создать
curl -X POST -H "Api: test_key_12345" -H "Content-Type: application/json" \
  -d '{"name":"test","value":"test_value"}' \
  http://localhost/api/options

# PUT обновить
curl -X PUT -H "Api: test_key_12345" -H "Content-Type: application/json" \
  -d '{"name":"test","value":"updated"}' \
  http://localhost/api/options/1

# DELETE удалить
curl -X DELETE -H "Api: test_key_12345" http://localhost/api/options/1
```


