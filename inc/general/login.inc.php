<div class="auth-container card">
    <h2 class="auth-title">Login</h2>
    <p class="auth-subtitle">Sign in to manage your tournaments and teams.</p>

    <?php
    if (isset($_SESSION['message'])) {
        ?>
        <div class="auth-message error">
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php
        unset($_SESSION['message']);
    }
    ?>

    <form action="php/login.php" method="POST" class="auth-form" autocomplete="off">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="btn-submit">Login</button>
    </form>
</div>
