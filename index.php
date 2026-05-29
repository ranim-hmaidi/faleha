<?php
require_once __DIR__ . '/includes/auth.php';
session_start_once();
header('Location: ' . (current_user() ? '/home.php' : '/welcome.php'));
exit;
