<?php
session_start();
include "config.php";

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}
function isLoggedIn() {
    return isset($_SESSION['username']);
}
function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
?>