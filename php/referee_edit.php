<?php
include __DIR__ . '/../Private/Connection.php';
session_start();

if (isset($_POST['userid']) && !empty($_POST['userid'])) {

    $userid = $_POST['userid'];

    if (isset($_POST['submit'])) {

        $firstname  = $_POST['firstname'];
        $middlename = $_POST['middlename'];
        $lastname   = $_POST['lastname'];
        $email      = $_POST['email'];

        // Check if email already exists for another user
        $check = $pdo->prepare("SELECT * FROM users WHERE email = ? AND userid != ?");
        $check->execute([$email, $userid]);

        if ($check->rowCount() > 0) {

            $_SESSION['message'] = "Email already exists.";
            header("Location: ../index.php?page=general/referee_edit&userid=" . $userid);
            exit();

        } else {

            $update = $pdo->prepare("UPDATE users 
                                     SET firstname = ?, middlename = ?, lastname = ?, email = ? 
                                     WHERE userid = ?");

            $success = $update->execute([$firstname, $middlename, $lastname, $email, $userid]);

            if ($success) {
                header("Location: ../index.php?page=general/referee_overview");
                exit();
            } else {
                echo "Error updating referee.";
            }

        }
    }

} else {
    echo "No user selected.";
    exit();
}
?>