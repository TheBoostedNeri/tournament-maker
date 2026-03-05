<div class="auth-container card">
    <h2 class="auth-title">Login</h2>

    <form action="php/login.php" method="POST" class="auth-form" autocomplete="off">

        <div class="form-group">
            <label for="identifier">Email</label>
            <input type="email" name="identifier" id="identifier" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="auth-btn">Login</button>
    </form>