<?php
session_start();

require_once __DIR__ . '/../Private/Connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email !== '' && $password !== '') {

        $stmt = $pdo->prepare('
            SELECT userid, email, password, roleid
            FROM users
            WHERE email = :email
            LIMIT 1
        ');

        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['userid'] = $user['userid'];
            $_SESSION['roleid'] = $user['roleid'];
            $_SESSION['email'] = $user['email'];

            header('Location: ../index.php');
            exit();
        }

        $_SESSION['message'] = "Invalid email or password";
        header("Location: ../index.php?page=general/login");
        exit();
    }

    $_SESSION['message'] = "Please fill all the fields";
    header("Location: ../index.php?page=general/login");
    exit();
}

header('Location: ../index.php?page=general/login');
exit();
