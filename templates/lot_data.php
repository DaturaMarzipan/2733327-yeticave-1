<?php

/** @var $con */

if (isset($_GET['tab'])) {
    $tab = filter_input(INPUT_GET, 'tab',  FILTER_SANITIZE_NUMBER_INT);
    if (!$tab) {
        die (http_response_code(404));
    }
}


$sql = "SELECT
        l.id,
        l.name,
        l.description,
        l.starting_bid,
        l.image_path,
        l.expire_time,
        l.bid_increase,
        c.name AS cat,
    COALESCE((SELECT MAX(b.price) FROM bids b WHERE b.lot_id = l.id), l.starting_bid) AS current_price
    FROM lots l
    JOIN categories c ON l.category_id = c.id
    WHERE l.id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $tab);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    $error = mysqli_error($con) . mysqli_stmt_error($con);
    print("MySQL error: " . $error);
    die();
}
$lot_inf = mysqli_fetch_assoc($result);
if (!$lot_inf) {
    die (http_response_code(404));
}
$new_bid = $lot_inf['current_price'] + $lot_inf['bid_increase'];

$sql = "SELECT
        b.placing_time,
        b.price,
        u.username
        FROM bids b
        JOIN users u ON u.id = b.bidder_id
        WHERE b.lot_id = ?
        ORDER BY b.placing_time ASC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $tab);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    $error = mysqli_error($con) . mysqli_stmt_error($con);
    print("MySQL error: " . $error);
    die();
}

$bids = mysqli_fetch_all($result, MYSQLI_ASSOC);
$bids_amount = mysqli_num_rows($result);
