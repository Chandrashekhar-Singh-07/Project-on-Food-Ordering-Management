<?php
// Include this at the top of any admin page that requires login
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
