<?php
include __DIR__ . '/../Private/Connection.php';
session_start();

//if($_SESSION['roleid'] != 1){
 //   echo "Access denied";
 //   exit();
//}

if(isset($_POST['submit'])){

    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
(firstname, middlename, lastname, email, password, roleid)
VALUES 
('$firstname','$middlename','$lastname','$email','$password',2)";

    $pdo->query($sql);

    header('Location: ../index.php?page=general/referee_overview');
}
?>
