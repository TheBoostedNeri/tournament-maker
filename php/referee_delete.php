<?php
require_once __DIR__ . '/../Private/Connection.php';

if (isset($_GET['userid'])) {

    $userid = $_GET['userid'];

    $updateUser = $pdo->prepare("UPDATE users SET active = 0 WHERE userid = ?");
    $updateUser->execute([$userid]);

    header("Location: ../index.php?page=general/referee_overview");
    exit();
}
?>