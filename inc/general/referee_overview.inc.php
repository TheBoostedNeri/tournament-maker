<?php
include __DIR__ . '/../../Private/Connection.php';

if($_SESSION['roleid'] != 1){
   echo "Access denied";
   exit();
}


$sql = "SELECT * FROM users WHERE active = 1 AND roleid = 2";
$stmt = $pdo->query($sql);
$referees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="referee-container">

    <h1>Referee Management</h1>

    <a href="index.php?page=general/referee_create" class="btn-create">Create New Referee</a>

    <table>
        <tr>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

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
                <td colspan="5">No referees found.</td>
            </tr>
        <?php } ?>

    </table>

</div>