<?php
include __DIR__ . '/../../Private/Connection.php';

if (isset($_GET['userid']) && !empty($_GET['userid'])) {
    $userid = $_GET['userid'];


    $sql = "SELECT firstname, middlename, lastname, email, userid 
            FROM users 
            WHERE userid = :userid";

    $statement = $pdo->prepare($sql);
    $statement->bindParam(':userid', $userid, PDO::PARAM_INT);
    $statement->execute();

    $data = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo "No data found for the provided userid.";
        exit;
    }
} else {
    echo "No userid provided.";
    exit;
}
?>

<title>Edit Referee</title>

<div class="form-container">

    <h2>Edit Referee</h2>

    <form action="php/referee_edit.php" method="post" class="referee-form">

        <?php
        if (isset($_SESSION['message'])) {
            ?>
            <div class="alert-box">
                <?php echo $_SESSION['message']; ?>
            </div>
            <?php
            unset($_SESSION['message']);
        }
        ?>


        <div class="field-group">
            <label>First Name</label>
            <input type="text" name="firstname" value="<?php echo htmlspecialchars($data['firstname']); ?>" required>
        </div>

        <div class="field-group">
            <label>Middle Name</label>
            <input type="text" name="middlename" value="<?php echo htmlspecialchars($data['middlename']); ?>">
        </div>

        <div class="field-group">
            <label>Last Name</label>
            <input type="text" name="lastname" value="<?php echo htmlspecialchars($data['lastname']); ?>" required>
        </div>

        <div class="field-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
        </div>

        <input type="hidden" name="userid" value="<?php echo htmlspecialchars($data['userid']); ?>">
        <button class="btn-submit" type="submit" name="submit">Update</button>

    </form>

    <a class="back-link" href="index.php?page=general/referee_overview">← Back to Referees</a>

</div>
