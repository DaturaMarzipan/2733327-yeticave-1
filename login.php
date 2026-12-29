<?php

declare(strict_types=1);

/** @var $con */
/** @var array<array{id: int, name: string, code: string}> $categories */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/templates/data.php';
require_once __DIR__ . '/templates/validate.php';

$page_content = include_template ( 'login-content.php', compact(
    'categories'
));
$page_header = include_template ('layouts/_login-header.php');
$page_footer = include_template ('layouts/_main-footer.php', compact(
    'categories'
));
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $layout_content = include_template('layout.php', ['content' => $page_content, 'title' => 'Регистрация', 'header' => $page_header, 'footer' => $page_footer]);
    print $layout_content;
    die();
}

$user = array_merge($_POST, $_FILES, $_GET);
$rules =
    [
        'email' => ['Required', 'Exists:users,email'],
        'password' => ['Required', 'Matches:users,email,password,email'],
    ];
$errors = validate($rules, $user, $con);

if (count($errors)) {
    $page_content = include_template ( 'login-error.php', compact(
        'categories',
        'errors',
        'user'
    ));
    $layout_content = include_template ('layout.php', ['content' => $page_content, 'title' => 'Вход', 'header' => $page_header, 'footer' => $page_footer]);
    print $layout_content;
    die();
}

session_start();

$sql = 'SELECT * FROM users WHERE email = ?';
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 's', $user['email']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    print mysqli_stmt_error($stmt) . mysqli_error($con);;
    die();
}
$userdata = mysqli_fetch_array($result);

$_SESSION['user'] =
    [
        'id' => $userdata['id'],
        'username' => $userdata['username']
    ];
header("Location: /index.php");
exit();

