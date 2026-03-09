<?php
include 'connection.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $sql = "INSERT INTO users_data(Bench,Squat,Dead,Date) VALUES('{$_POST['bench-pr']}','{$_POST['squat-pr']}','{$_POST['deadlift-pr']}','{$_POST['date']}')";
  $query = mysqli_query($conn, $sql);
  if($query)
  {
    echo 'entered succesfully';
  }
  else{
    echo "failed";
  }
}
?>