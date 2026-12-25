<?php


/** @var $con */
/** @var array<array{id: int, name: string, code: string}> $categories */

require_once 'init.php';

$errors = [];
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


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $required = ['email', 'password', 'name', 'message'];

    $user = filter_input_array(
        INPUT_POST,
        [
            'email' => FILTER_DEFAULT,
            'password' => FILTER_DEFAULT,
            'name' => FILTER_DEFAULT,
            'message' => FILTER_DEFAULT
        ]
    );

    if (filter_var($user['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Введите корректный email';
    };

    foreach ($required as $field) {
        if (empty($user[$field])) {
            $errors[$field] = 'Поле не заполнено';
        }
    }

    if (empty($errors['email'])) {

        $sql = 'SELECT EXISTS
            (SELECT 1 FROM users WHERE email = ?)';
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, 's', $user['email']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $check = mysqli_fetch_row($result);
        $check = (int)$check[0];

        if ($check === 1) {
            $errors['email'] = 'Пользователь с таким email уже существует';
        }
    }


    if (count($errors)) {

        $page_content = include_template('sign-up-error.php', compact(
            'categories',
            'errors',
            'user'
        ));

        $layout_content = include_template('layout.php', ['content' => $page_content, 'title' => 'Регистрация', 'header' => $page_header, 'footer' => $page_footer]);

        print $layout_content;

    } else {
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

        if ($result) {
            header('Location: ../pages/login.html');
        } else
            print mysqli_stmt_error($con) . mysqli_error($con);
        die ();
    }

} else {
    $layout_content = include_template('layout.php', ['content' => $page_content, 'title' => 'Регистрация', 'header' => $page_header, 'footer' => $page_footer]);

    print $layout_content;
}
