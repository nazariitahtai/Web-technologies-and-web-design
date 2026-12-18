<?php
require_once __DIR__ . '/includes/auth.php';
logoutUser();
session_start();
setFlash('ok', 'Ви вийшли із системи.');
redirect('login.php');
