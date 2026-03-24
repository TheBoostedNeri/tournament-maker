<?php
session_start();
include __DIR__ . '/../Private/Connection.php';

// Check of tournamentid bestaat
if (!isset($_GET['tournamentid']) || !is_numeric($_GET['tournamentid'])) {
    echo "Invalid request";
    exit();
}

$tournamentid = (int) $_GET['tournamentid'];

try {
    // Soft delete: active = 0
    $sql = "UPDATE tournament SET active = :active WHERE tournamentid = :tournamentid";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'active' => 0,
        'tournamentid' => $tournamentid
    ]);

    // Redirect terug naar overzicht
    $_SESSION['message'] = "You have successfully deleted the tournament.";
    header("Location: ../index.php?page=general/tournament_overview");
    exit();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}