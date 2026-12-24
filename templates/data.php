<?php

declare(strict_types=1);

$con = mysqli_connect("mysql", "root", "password", "yeticave");
if (!$con) {
    print("Connection error: " . mysqli_connect_error());
    die();
}

mysqli_set_charset($con, "utf8mb4");

$sql = "SELECT
        l.id,
        l.name,
        l.starting_bid,
        l.image_path,
        l.expire_time,
        c.name AS cat,
        l.id,
    COALESCE((SELECT MAX(b.price) FROM bids b WHERE b.lot_id = l.id), l.starting_bid) AS current_price
    FROM lots l
    JOIN categories c ON l.category_id = c.id
    WHERE l.expire_time > CURRENT_TIMESTAMP
    ORDER BY l.expire_time ASC
    LIMIT 6;";
$result = mysqli_query($con, $sql);

if (!$result) {
    $error = mysqli_error($con);
    print("MySQL error: " . $error);
    die();
}
$lots = mysqli_fetch_all($result, MYSQLI_ASSOC);


$sql = "SELECT id, name, code FROM categories";
$result = mysqli_query($con, $sql);

if (!$result) {
    $error = mysqli_error($con);
    print("MySQL error: " . $error);
    die();
}
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);


