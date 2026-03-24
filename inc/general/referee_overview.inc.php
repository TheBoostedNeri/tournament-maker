<?php
include __DIR__ . '/../../Private/Connection.php';

if(isset($_SESSION['roleid']) ){
    if ($_SESSION['roleid'] != 1) {
        echo "Access denied";
        exit();
    }
}
else {
    echo "Access denied";
    exit();
}


$sql = "SELECT * FROM users WHERE active = 1 AND roleid = 2";
$stmt = $pdo->query($sql);
$referees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="referee-container">

    <div class="referee-header">
        <div>
            <h1>Referee Management</h1>
            <p class="referee-subtitle">Overview of active referees in the system.</p>
        </div>

        <a href="index.php?page=general/referee_create" class="btn-create">Create New Referee</a>
    </div>

    <div class="referee-table-wrap">
        <table class="referee-table">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

        <?php if(!empty($referees)) {
            foreach($referees as $row) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['firstname']); ?></td>
                    <td><?php echo htmlspecialchars($row['middlename']); ?></td>
                    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <a class="btn-edit" href="index.php?page=general/referee_edit&userid=<?php echo $row['userid']; ?>">Edit</a>

                            <a class="btn-delete"
                               href="php/referee_delete.php?userid=<?php echo $row['userid']; ?>"
                               onclick="return confirm('Delete this referee?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } } else { ?>
                <tr>
                    <td colspan="5" class="referee-empty">No referees found.</td>
                </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>

</div>
