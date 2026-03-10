<title>Create Referee</title>
<div class="form-container">

    <h2>Create Referee</h2>

    <form action="php/referee_create.php" method="post" enctype="multipart/form-data" >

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

        <label>First Name</label>
        <input type="text" name="firstname" required>

        <label>Middle Name</label>
        <input type="text" name="middlename">

        <label>Last Name</label>
        <input type="text" name="lastname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="submit">Create Referee</button>

    </form>

    <a class="back-link" href="index.php?page=general/referee_overview">← Back to Referees</a>

</div>
