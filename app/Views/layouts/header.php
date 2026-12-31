<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP MVC Student Management</title>

    <link rel="stylesheet" href="assets/style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="container nav-content">

        <a href="?url=students" class="brand">
            <span class="brand-icon">🎓</span>
            <span>Student<span class="brand-highlight">Management</span></span>
        </a>

        <?php if (isset($_SESSION['user'])): ?>

            <div class="nav-user">

                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr(e($_SESSION['user']['name']), 0, 1)) ?>
                    </div>

                    <div class="user-details">
                        <span class="welcome-text">Welcome back,</span>
                        <strong><?= e($_SESSION['user']['name']) ?></strong>
                    </div>
                </div>

                <form action="?url=logout" method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"
                    >

                    <button type="submit" class="logout-btn">
                        <span>↪</span> Logout
                    </button>
                </form>

            </div>

        <?php endif; ?>

    </div>
</nav>

<main class="container main-content">