<?php
session_start();

require_once __DIR__ . '/../Private/Connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=general/register');
    exit();
}

$firstname = trim($_POST['firstname'] ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';

if ($firstname === '' || $lastname === '' || $email === '' || $password === '' || $passwordConfirm === '') {
    header('Location: ../index.php?page=general/register&error=' . urlencode('Please fill in all required fields.'));
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../index.php?page=general/register&error=' . urlencode('Please enter a valid email address.'));
    exit();
}

if (strlen($password) < 8) {
    header('Location: ../index.php?page=general/register&error=' . urlencode('Password must be at least 8 characters.'));
    exit();
}

if ($password !== $passwordConfirm) {
    header('Location: ../index.php?page=general/register&error=' . urlencode('Passwords do not match.'));
    exit();
}

try {
    $checkStmt = $pdo->prepare('SELECT userid FROM users WHERE email = :email LIMIT 1');
    $checkStmt->execute(['email' => $email]);

    if ($checkStmt->fetch()) {
        header('Location: ../index.php?page=general/register&error=' . urlencode('Email is already registered.'));
        exit();
    }

    $roleStmt = $pdo->query('SELECT roleid FROM role ORDER BY roleid ASC LIMIT 1');
    $roleRow = $roleStmt->fetch(PDO::FETCH_ASSOC);

    if (!$roleRow) {
        header('Location: ../index.php?page=general/register&error=' . urlencode('No user role exists. Please seed the role table first.'));
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $roleId = (int) $roleRow['roleid'];
    $middlenameValue = ($middlename === '') ? null : $middlename;

    $insertStmt = $pdo->prepare(
        'INSERT INTO users (firstname, middlename, lastname, email, password, roleid) VALUES (:firstname, :middlename, :lastname, :email, :password, :roleid)'
    );

    $insertStmt->execute([
        'firstname' => $firstname,
        'middlename' => $middlenameValue,
        'lastname' => $lastname,
        'email' => $email,
        'password' => $hashedPassword,
        'roleid' => $roleId,
    ]);
} catch (PDOException $e) {
    header('Location: ../index.php?page=general/register&error=' . urlencode('Registration failed. Please check database setup.'));
    exit();
}

header('Location: ../index.php?page=general/login&success=' . urlencode('Account created. You can now log in.'));
exit();
