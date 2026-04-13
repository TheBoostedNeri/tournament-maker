<?php

if (!isset($_SESSION)) {
    session_start();
}

include __DIR__ . '/../Private/Connection.php';

if($_SESSION['roleid'] != 1){
    echo "Access denied";
    exit();
}

if(isset($_POST['sportname'], $_POST['minplayers'])) {

    $sportname = $_POST['sportname'];
    $minplayers = $_POST['minplayers'];

    if(!empty($sportname) && !empty($minplayers)) {

        $stmt = $pdo->prepare("
            INSERT INTO sport (sportname, minimumplayercount)
            VALUES (?, ?)
        ");

        if($stmt->execute([$sportname, $minplayers])) {
            $_SESSION['message'] = "Sport successfully added";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to add sport";
            $_SESSION['message_type'] = "error";
        }

    } else {
        $_SESSION['message'] = "Please fill in all fields";
        $_SESSION['message_type'] = "error";
    }
}

header("Location: /tournament-maker/index.php?page=general/sport_overview");
exit();

?>