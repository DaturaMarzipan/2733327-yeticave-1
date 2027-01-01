<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Europe/Moscow');
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/templates/data.php';
require_once __DIR__ . '/templates/functions.php';
