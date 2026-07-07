<?php
require_once __DIR__ . '/php/auth.php';
logout_user();
header('Location: index.php');
exit;
