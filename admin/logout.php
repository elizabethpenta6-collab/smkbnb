<?php
require_once __DIR__ . '/../config/database.php';

unset($_SESSION['admin_user']);
session_regenerate_id(true);
set_flash('success', 'Anda telah keluar dari panel admin.');
header('Location: ' . base_url('admin/login.php'));
exit;
