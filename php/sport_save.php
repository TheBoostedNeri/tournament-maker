<?php

if (!isset($_SESSION)) {
    session_start();
}

include __DIR__ . '/../Private/Connection.php';

if($_SESSION['roleid'] != 1){
    echo "Access denied";
    exit();
}

$sportId = $_POST['sportid'] ?? null;
$sportName = $_POST['sportname'] ?? '';
$minPlayers = $_POST['minplayers'] ?? 0;

//safe check so sport can't be changed if values are not hit
if (!$sportId || empty($sportName) || $minPlayers <= 0) {
    $_SESSION['message'] = "Invalid input";
    $_SESSION['message_type'] = "error";
    header("Location: /tournament-maker/php/sport_overview.inc.php");
    exit();
}
//update sport in database
$stmt = $pdo->prepare("
    UPDATE sport 
    SET sportname = :name, minimumplayercount = :minplayers
    WHERE sportid = :id
");

//from FORM to QUERY
$stmt->execute([
    ':name' => $sportName,
    ':minplayers' => $minPlayers,
    ':id' => $sportId
]);

$_SESSION['message'] = "Sport updated successfully";
$_SESSION['message_type'] = "success";

header("Location: /tournament-maker/index.php?page=general/sport_overview");
exit();

?>
