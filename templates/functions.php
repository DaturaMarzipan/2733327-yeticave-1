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

function show_page(array $blocks, array $data, string $title): string
{
    $page_content = include_template ($blocks['page'], compact(
        $data['page']
    ));

    $page_header = include_template ($blocks['header'], compact(
        $data['header']
    ));

    $page_footer = include_template ($blocks['footer'], compact(
        $data['footer']
    ));

    return include_template ('layout.php', ['content' => $page_content, 'title' => $title, 'header' => $page_header, 'footer' => $page_footer]);

}
