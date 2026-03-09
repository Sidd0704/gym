<?php
include '../connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $error=array();
    if (isset($_POST['submit'])) {
        if (empty($_POST['name']) OR empty($_POST['email']) OR empty($_POST['password'])) {
        echo "All fields are required";
        }
        else{
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $sql = "INSERT INTO users(name,email,password) VALUES('{$_POST['name']}','{$_POST['email']}','$password')";
            $query = mysqli_query($conn, $sql);
            if ($query) {
                $_SESSION['success'] = "Registered Successfully Please Login";
                // $userId   = $sql['id'];
                $username = $_POST['name'];
                include 'connection.php';
                $tableName = 'users_' .($username) . '_data';
                $sqlCreate = "CREATE TABLE `{$tableName}`(`Bench` VARCHAR(100),`Squat` VARCHAR(100),`Dead` VARCHAR(100));";
                if ($conn->query($sqlCreate) === FALSE) {
                    echo "Error creating table: " . $conn->error;
                    $conn->close();
                    exit;
                }
                header('location:login-page.php');
            }
        }
    }
}
