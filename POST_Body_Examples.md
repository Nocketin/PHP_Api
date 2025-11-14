# Как правильно создать Body для POST запроса

## Структура Body для POST запроса

Для создания опции через API требуется JSON body с двумя обязательными полями:

```json
{
  "name": "название_опции",
  "value": "значение_опции"
}
```

---

## Пошаговая инструкция для Postman

### Шаг 1: Настройте запрос
1. Метод: выберите **POST**
2. URL: `http://localhost/api/options` (или ваш URL)
3. Headers: добавьте заголовки (см. ниже)

### Шаг 2: Настройте Headers
Перейдите на вкладку **Headers** и добавьте:

| Key | Value |
|-----|-------|
| `Api` | `test_key_12345` |
| `Content-Type` | `application/json` |

**Важно:** Заголовок `Content-Type: application/json` обязателен!

### Шаг 3: Настройте Body
1. Перейдите на вкладку **Body**
2. Выберите **raw**
3. В выпадающем списке справа выберите **JSON** (важно!)
4. Введите JSON (см. примеры ниже)

---

## Примеры правильного Body

### Пример 1: Простая текстовая опция
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### Пример 2: Числовое значение (как строка)
```json
{
  "name": "items_per_page",
  "value": "20"
}
```

### Пример 3: Булево значение (как строка)
```json
{
  "name": "enable_cache",
  "value": "true"
}
```

### Пример 4: Email
```json
{
  "name": "admin_email",
  "value": "admin@example.com"
}
```

### Пример 5: Длинный текст
```json
{
  "name": "site_description",
  "value": "Это описание моего сайта. Оно может содержать много текста и специальных символов."
}
```

### Пример 6: URL
```json
{
  "name": "home_url",
  "value": "https://example.com"
}
```

### Пример 7: JSON внутри value (если нужно)
```json
{
  "name": "site_settings",
  "value": "{\"theme\":\"dark\",\"language\":\"ru\"}"
}
```

---

## Частые ошибки и как их избежать

### ❌ Ошибка 1: Не выбран тип JSON
**Проблема:** В Body выбран `raw`, но не выбран `JSON` в выпадающем списке.

**Решение:** Обязательно выберите **JSON** в выпадающем списке справа от `raw`.

### ❌ Ошибка 2: Отсутствует поле name
```json
{
  "value": "Мой сайт"
}
```
**Ошибка:** `{"message":"Necessary params are missed"}` (400 Bad Request)

**Решение:** Добавьте поле `name`:
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### ❌ Ошибка 3: Отсутствует поле value
```json
{
  "name": "site_name"
}
```
**Ошибка:** `{"message":"Necessary params are missed"}` (400 Bad Request)

**Решение:** Добавьте поле `value`:
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### ❌ Ошибка 4: Неправильный синтаксис JSON
```json
{
  "name": "site_name",
  "value": "Мой сайт",  // лишняя запятая
}
```
**Ошибка:** `{"message":"Not appropriate request body"}` (400 Bad Request)

**Решение:** Исправьте синтаксис JSON (уберите лишнюю запятую):
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### ❌ Ошибка 5: Кавычки вместо двойных кавычек
```json
{
  'name': 'site_name',
  'value': 'Мой сайт'
}
```
**Ошибка:** Невалидный JSON

**Решение:** Используйте двойные кавычки:
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### ❌ Ошибка 6: Отсутствует заголовок Content-Type
**Ошибка:** API может не распознать JSON

**Решение:** Добавьте заголовок `Content-Type: application/json`

---

## Визуальная инструкция для Postman

```
┌─────────────────────────────────────────┐
│ POST  http://localhost/api/options       │
├─────────────────────────────────────────┤
│ [Params] [Authorization] [Headers] [Body]│
│                                         │
│ Headers:                                │
│ ┌─────────────┬──────────────────────┐  │
│ │ Api         │ test_key_12345       │  │
│ │ Content-Type│ application/json     │  │
│ └─────────────┴──────────────────────┘  │
│                                         │
│ Body:                                   │
│ ○ none  ○ form-data  ○ x-www-form-url  │
│ ● raw   ○ binary     ○ GraphQL         │
│                                         │
│ [JSON ▼]  ← ВАЖНО: выберите JSON!      │
│                                         │
│ {                                       │
│   "name": "site_name",                  │
│   "value": "Мой сайт"                   │
│ }                                       │
└─────────────────────────────────────────┘
```

---

## Проверка правильности Body

### ✅ Правильный формат:
- ✅ Выбран `raw` в Body
- ✅ Выбран `JSON` в выпадающем списке
- ✅ Есть поле `name` (строка)
- ✅ Есть поле `value` (строка)
- ✅ Правильный синтаксис JSON (двойные кавычки, запятые)
- ✅ Добавлен заголовок `Content-Type: application/json`
- ✅ Добавлен заголовок `Api: test_key_12345`

### Пример полного правильного запроса:

**URL:**
```
POST http://localhost/api/options
```

**Headers:**
```
Api: test_key_12345
Content-Type: application/json
```

**Body (raw, JSON):**
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

---

## Ожидаемый ответ при успехе

**Status:** `201 Created`

**Response Body:**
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

---

## Готовые примеры для копирования

### Пример 1: Настройки сайта
```json
{
  "name": "site_name",
  "value": "Мой сайт"
}
```

### Пример 2: Email
```json
{
  "name": "admin_email",
  "value": "admin@example.com"
}
```

### Пример 3: Число
```json
{
  "name": "items_per_page",
  "value": "20"
}
```

### Пример 4: Булево значение
```json
{
  "name": "enable_cache",
  "value": "true"
}
```

### Пример 5: Длинный текст
```json
{
  "name": "site_description",
  "value": "Это подробное описание моего сайта, которое может содержать много информации."
}
```

---

## Быстрая проверка

1. ✅ Метод: POST
2. ✅ URL: правильный
3. ✅ Headers: Api и Content-Type добавлены
4. ✅ Body: raw + JSON выбран
5. ✅ JSON: есть name и value
6. ✅ Синтаксис: правильный

Если все пункты отмечены - запрос должен работать! 🎉

