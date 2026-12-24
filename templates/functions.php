<?php

function format_price(int $lot_price): string
{
    $lot_price = ceil($lot_price);

    if ($lot_price >= 1000) {
        $lot_price = number_format($lot_price, 0, ' ', ' ');
    }

    return $lot_price . ' &#8381';
}

function count_time($expire_date): array
{
    $final_date = strtotime($expire_date);
    $diff = max(0, $final_date - time());

    return $time_left = [
        'hours'   => str_pad(floor($diff/3600), 2, "0", STR_PAD_LEFT),
        'minutes' => str_pad(floor(($diff%3600)/60), 2, "0", STR_PAD_LEFT),
    ];
}

function count_bid_time($placed_date): string
{
    $user_date = strtotime($placed_date);
    if ($user_date === false) {
        return 'Только что';
    }

    $diff = time() - $user_date;

    if ($diff < 60) {
        return 'Только что';
    }

    $minutes = (int) floor($diff/60);
    if ($minutes < 60) {
        return $minutes . get_noun_plural_form($minutes, ' минуту назад', ' минуты назад', ' минут назад');
    }

    $hours = (int)floor($diff/3600);
    if ($hours < 60) {
        return $hours . get_noun_plural_form($hours, ' час назад', ' часа назад', ' часов назад');
    }

    $days = (int)floor($diff/86400);
    return $days . get_noun_plural_form($days, ' день назад', ' дня назад', ' дней назад');

}

function validateImage(string $img_path): string|null
{
    if (!is_uploaded_file($_FILES[$img_path]['tmp_name'])) {
        return 'Загрузите изображение';
    }

    if ($_FILES[$img_path]['size'] > 62914560) {
        return 'Размер файла не должен превышать 7,5 МБ';
    }

    if ($_FILES[$img_path]['error'] !== UPLOAD_ERR_OK) {
        return 'Ошибка загрузки файла';
    };

    $type = mime_content_type($_FILES[$img_path]['tmp_name']);
    if (!in_array($type, ['image/png','image/jpeg'], true)) {
        return 'Файл должен иметь формат png, jpg или jpeg';
    }

    return null;

}

function validatePrice($price): string|null
{
    if (filter_var($price, FILTER_VALIDATE_INT) === false) {
        return 'Введите целое число';
    }
    if ($price <= 0) {
        return 'Число должно быть больше нуля';
    }
    return null;

}

function validateDate(string $date): string|null
{
    if (is_date_valid($date) === false) {
        return 'Дата должна иметь формат «ГГГГ-ММ-ДД» ';
    }

    if ((strtotime($date) - time()) < 86400) {
        return 'Срок аукциона не может быть меньше 1 дня';
    }

    return null;
}
