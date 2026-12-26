<?php


/** @var $con */
/** @var array<array{id: int, name: string, code: string}> $categories */

require_once 'init.php';
require_once "templates/validate.php";

$is_auth = rand(0, 1);
$user_name = 'Sleepy cat';

$page_content = include_template('sign-up-content.php', compact(
    'categories'
));
$page_header = include_template('layouts/_main-header.php', compact(
    'is_auth',
    'user_name'
));
$page_footer = include_template('layouts/_main-footer.php', compact(
    'categories'
));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $layout_content = include_template('layout.php', ['content' => $page_content, 'title' => 'Регистрация', 'header' => $page_header, 'footer' => $page_footer]);
    print $layout_content;
    die();
}

$user = filter_input_array(
    INPUT_POST,
    [
        'email' => FILTER_DEFAULT,
        'password' => FILTER_DEFAULT,
        'name' => FILTER_DEFAULT,
        'message' => FILTER_DEFAULT
    ]
);
$setRules =
    [
        'email'    => ['Required', 'Unique:users', 'Email'],
        'password' => ['Required'],
        'name'     => ['Required'],
        'message'  => ['Required']
    ];
$errors = validate($setRules, $user, $con);

if (count($errors)) {
    $page_content = include_template('sign-up-error.php', compact(
        'categories',
        'errors',
        'user'
    ));
    $layout_content = include_template('layout.php', ['content' => $page_content, 'title' => 'Регистрация', 'header' => $page_header, 'footer' => $page_footer]);
    print $layout_content;
    die();

}

$insert_user = [
    'email' => $user['email'],
    'username' => $user['name'],
    'password' => password_hash($user['password'], PASSWORD_DEFAULT),
    'contact' => $user['message']
];
 $sql = 'INSERT INTO users (email, username, password, contact)
         VALUES (?, ?, ?, ?)';
 $stmt = db_get_prepare_stmt($con, $sql, $insert_user);
 $result = mysqli_stmt_execute($stmt);
 if (!$result) {
     print mysqli_stmt_error($con) . mysqli_error($con);;
     die();
 }

header('Location: /pages/login.html');
