<?php

if (!isset($_SESSION)) {
    session_start();
}

include __DIR__ . '/../Private/Connection.php';

if($_SESSION['roleid'] != 1){
    echo "Access denied";
    exit();
}
//checks if sportid is send from delete button when trying to delete a sport
if (!isset($_POST['sportid'])) {
    echo json_encode(['success' => false, 'message' => 'No sport ID provided']);
    exit();
}
//puts posted id in $sportid
$sportid = intval($_POST['sportid']);

//query to check if sport has connected tournaments or teams
$query = "
SELECT 
    (SELECT COUNT(*) FROM team t WHERE t.sportid = :sportid) AS team_count,
    (SELECT COUNT(*) FROM tournament tr WHERE tr.sportid = :sportid) AS tournament_count
";

$stmt = $pdo->prepare($query);
$stmt->execute(['sportid' => $sportid]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

//sort of fail save in case disable button doesnt work
if ($result['team_count'] > 0 || $result['tournament_count'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Sport cannot be deleted because it has teams or tournaments linked']);
    exit();
}

$deleteQuery = "DELETE FROM sport WHERE sportid = :sportid";
$deleteStmt = $pdo->prepare($deleteQuery);

header('Content-Type: application/json');

if($deleteStmt->execute(['sportid' => $sportid])) {
    $_SESSION['message'] = "Sport successfully deleted";
    $_SESSION['message_type'] = "success";

    echo json_encode(['success' => true]);
} else {
    $_SESSION['message'] = "Failed to delete sport";
    $_SESSION['message_type'] = "error";

    echo json_encode(['success' => false]);
}

exit();
?>