<?php
session_start();

if (isset($_SESSION['id'])) { 
    header("Location: menu.php");
} else {
    header("Location: login.php");
}
exit();
?>