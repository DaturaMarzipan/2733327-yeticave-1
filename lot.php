<?php


/** @var array<array{id: int, name: string, code: string}> $categories */
/** @var array $lot_inf */
/** @var int $bids_amount */
/** @var int $new_bid */
/** @var array $bids */

declare(strict_types=1);

$is_auth = rand(0, 1);

$user_name = 'Sleepy cat';

require_once __DIR__ . '/init.php';
require_once __DIR__ . '/templates/lot_data.php';

$page_content = include_template('lot_content.php', compact(
    'categories',
    'lot_inf',
    'new_bid',
    'bids_amount',
    'bids'
));

$page_header = include_template('layouts/_main-header.php', compact(
    'is_auth',
    'user_name'
));

$page_footer = include_template('layouts/_main-footer.php', compact(
    'categories'
));

$layout_content = include_template('layout.php', ['content' => $page_content, 'title' => htmlspecialchars($lot_inf['name']), 'header' => $page_header, 'footer' => $page_footer]);

print $layout_content;
