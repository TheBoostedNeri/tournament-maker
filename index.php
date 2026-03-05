<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$showNavbar = true;

include __DIR__ . '/Private/ConnectionTournament.php';


$page = $_GET['page'] ?? 'general/homepage';

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament Maker</title>
    <link rel="icon" href="img/tournamentmaker-logo.png">
    <link rel="stylesheet" href="Style.css">
</head>
<body>

<?php
$file = __DIR__ . '/inc/' . $page . '.inc.php';

if (file_exists($file)) {
    include $file;
} else {
    echo "Page not found";
}

if ($showNavbar) {
    include __DIR__ . '/inc/navbar.inc.php';
}
?>

</body>
</html>
