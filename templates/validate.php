<?php

require_once __DIR__ . '/../helpers.php';

function validate(array $rules, array $data, mysqli $connection ): array
{
    $errors = [];
    foreach ($rules as $key => $keyRules) {
        $errors[$key] = [];
        foreach ($keyRules as $rule) {
            $explodedRule = explode(':', $rule);
            $ruleName = $explodedRule[0];
            $ruleParam = $explodedRule[1] ?? '';
            $explodedParam = explode(',', $ruleParam);
            $funcName = 'validate' . $ruleName;
            if (!function_exists($funcName)) {
                die ('Функции валидации ' . $funcName . ' для поля ' . $key .' не существует, напишите ее');
            }
            $errors[$key] = array_filter(array_merge($errors[$key], [call_user_func($funcName, $data, $key, $explodedParam ?? [], $connection)]));
        }
    }
    return array_filter($errors);
}

function validateRequired(array $allData, string $field): ?string
{
    if (empty($allData[$field])) {
        return 'Это поле является обязательным к заполнению';
    }
    return null;
}

function validateEmail(array $allData, string $field): ?string
{
    if (empty($allData[$field])) {
        return null;
    }
    if (filter_var($allData[$field], FILTER_VALIDATE_EMAIL) === false) {
        return 'Введите корректный email';
    }
    return null;
}

function validateUnique(array $allData, string $field, array $table, mysqli $link): ?string
{
    if (empty($allData[$field])) {
        return null;
    }
    $sql = 'SELECT 1 FROM ' . $table[0] . ' WHERE ' . $table[1] . ' = ?';
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, 's', $allData[$field]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $check = mysqli_num_rows($result);
    if ($check === 1) {
        return 'Пользователь с таким ' . $table[1] . ' уже существует';
    }

    return null;
}

function validateNumeric(array $allData, string $field, array $type): ?string
{
    if (empty($allData[$field])) {
        return null;
    }
    if ($type[0] === 'int') {
        if (filter_var($allData[$field], FILTER_VALIDATE_INT) === false) {
            return 'Введите целое число';
        }
    }

    if ($type[0] === 'float') {
        if (filter_var($allData[$field], FILTER_VALIDATE_FLOAT) === false) {
            return 'Введите число';
        }
    }

    return null;
}

function validateMin(array $allData, string $field, array $min): ?string
{
    if (empty($allData[$field])) {
        return null;
    }

    if (filter_var($allData[$field], FILTER_VALIDATE_FLOAT) !== false) {
        if ($allData[$field] <= $min[0]) {
            return 'Число должно быть больше' . $min[0];
        }
    }

    if (filter_var($allData[$field], FILTER_VALIDATE_INT) !== false) {
        if ($allData[$field] <= $min[0]) {
            return 'Число должно быть больше' . $min[0];
        }
    }

    return null;
}

function validateDate(array $allData, string $field): ?string
{
    if (empty($allData[$field])) {
        return null;
    }

    if (is_date_valid($allData[$field]) === false) {
        return 'Введите дату в формате ГГГГ-ММ-ДД';
    }

    return null;
}

function validateImage(array $allData, string $field): ?string
{
    if (empty($field)) {
        return null;
    }
    if (empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return 'Загрузите изображение';
    }

    if ($_FILES[$field]['size'] > 62914560) {
        return 'Размер файла не должен превышать 7,5 МБ';
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return 'Ошибка загрузки файла';
    }

    $type = mime_content_type($_FILES[$field]['tmp_name']);
    if (!in_array($type, ['image/png','image/jpeg'], true)) {
        return 'Файл должен иметь формат png, jpg или jpeg';
    }

    return null;
}

function validateTomorrow(array $allData, string $field): ?string
{
    if (empty($allData[$field])) {
        return null;
    }
    if(is_date_valid($allData[$field])&& date('Y-m-d') >= $allData[$field]) {
          return 'Дата должна быть хотя бы на 1 день больше текущей';
    }
    return null;
}

function validateExists(array $allData, string $field, array $table, mysqli $link): ?string
{
    if (empty($allData[$field])) {
        return null;
    }

    if (validateUnique($allData, $field, $table, $link) === null) {
        return 'Пользователь с таким '. $field . ' не найден';
    }
    return null;
}

function validateMatches(array $allData, string $field, array $table, mysqli $link): ?string
{
    if (empty($allData[$field])) {
        return null;
    }

    if (validateExists($allData, $table[3], $table, $link) !== null) {
        return null;
    }

    $sql = 'SELECT ' . $table[2] . ' FROM ' . $table[0] . ' WHERE ' . $table[1] . ' = ?';
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, 's', $allData[$table[3]]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $password = mysqli_fetch_array($result);
    if (password_verify($allData[$field] ,$password[0]) !== true) {
        return 'Вы ввели неверный пароль';
    }

    return null;
}
