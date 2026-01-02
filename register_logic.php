<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host,$username,$password,$database_name);

if(isset($_POST["register"])){
    $username_from = $_POST["username"];
    $email_from = $_POST["email"];
    $password_from = $_POST["password"];

    $hased_password = password_hash($password_from,PASSWORD_BCRYPT);

    $insert_sql = "INSERT INTO users (username,email,password) VAlUES ('$username_from','$email_from','$hased_password') ";
    $result = $conn->query($insert_sql);
    if($result ==true){
        echo "insertion done ";
    }
}
?>