<?php

require_once __DIR__ . '/includes/auth.php';

logout_user();
session_start();
flash('Ви вийшли з облікового запису.');
redirect('index.php');
