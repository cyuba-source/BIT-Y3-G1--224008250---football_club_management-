<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user_id()) {
    redirect('dashboard.php');
}
redirect('login.php');
