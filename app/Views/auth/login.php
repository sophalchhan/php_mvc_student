
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <h2>Login</h2>

    <?php if (!empty($message)): ?>
        <p class="<?= e($message['type']) ?>">
            <?= e($message['message']) ?>
        </p>
    <?php endif; ?>

    <form action="?url=login" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['csrf_token']) ?>"
        >

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="?url=register">Register</a>
    </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
