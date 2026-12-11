<?php

declare(strict_types=1);

$con = mysqli_connect("mysql", "root", "password", "yeticave");
if ($con === false) {
    print("Connection error: " . mysqli_connect_error());
}
else {
    print("Connection successful");
    mysqli_set_charset($con, "utf8mb4");

    $sql = "SELECT l.name, l.starting_bid, l.image_path, l.expire_time, c.name AS cat, MAX(b.price) AS current_price
            FROM lots l
            JOIN categories c ON l.category_id = c.id
            LEFT JOIN bids b ON b.lot_id = l.id
            WHERE l.expire_time > CURRENT_TIMESTAMP
            GROUP BY l.name, l.starting_bid, l.image_path, l.expire_time, cat
            ORDER BY l.expire_time ASC LIMIT 6";
    $result = mysqli_query($con, $sql);
    $lots = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $sql = "SELECT name, code FROM categories";
    $result = mysqli_query($con, $sql);
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
