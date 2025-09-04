<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $pass     = $_POST['password'];

    echo "User: $username <br>";
    echo "Email: $email <br>";
    echo "Password: $pass";
} else {
    echo "No data received!";
}