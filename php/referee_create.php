<?php
include __DIR__ . '/../Private/Connection.php';
session_start();

if(isset($_POST['submit'])){

    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    $checkStmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();

    if ($checkStmt->rowCount() > 0) {
        $_SESSION['message'] = 'This email is already taken.';
        header('Location: ../index.php?page=general/referee_create');
        exit();
    }

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
(firstname, middlename, lastname, email, password, roleid)
VALUES 
('$firstname','$middlename','$lastname','$email','$password',2)";

    $pdo->query($sql);

    header('Location: ../index.php?page=general/referee_overview');
}
?>
