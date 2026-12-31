<?php require __DIR__ . '/../layouts/header.php'?>

<div class="auth-container">
    <h2>Create Acount</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= e($message['type']) ?>">
            <?= e($message['message']) ?>
        </div>
    <?php endif; ?>

    <form action="?url=register" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <label for="">Name</label>
        <input type="text" name="name" required maxlength="100">

        <label for="">Email</label>
        <input type="email" name="email" required>

        <label for="">Password</label>
        <input type="password" name="password" required minlength="8">

        <label for="">Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
    <p>
        Already have an account?
        <a href="?url=login">Login</a>
    </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>