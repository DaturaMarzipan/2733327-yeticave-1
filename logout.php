<?php

require_once __DIR__ . '/init.php';

unset($_SESSION['user']);
header("Location: /index.php");
