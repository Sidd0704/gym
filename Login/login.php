<?php
session_start();
include '../connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $sql = "SELECT * FROM users where email = '{$_POST['email']}'";
        $query = mysqli_query($conn, $sql);
        if ($query) {
            $data = mysqli_fetch_array($query);
            if (password_verify($_POST['password'], $data['password'])) {
                $_SESSION['users'] = $data;
                header('location:../index.php');
            } else {
                echo 'invalid password';
            }
        } else {
            echo 'Invalid Email';
        }
    } else {
        echo 'please enter valid details';
    }
} else {
    echo 'method not supported';
}
