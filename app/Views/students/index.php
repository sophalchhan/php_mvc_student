<?php
require __DIR__ . '/../layouts/header.php';
?>

<h2>Student Management</h2>

<p>
    Welcome,
    <?= e($_SESSION['user']['name']) ?>
</p>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>

    <a href="?url=students/create" class="btn btn-primary">
        Add Student
    </a>

<?php endif; ?>

<h1 class="page-title">Student List</h1>
<?php if (!empty($message)): ?>
    <div class="alert">
        <?= e($message) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= e($student['id']) ?></td>
                            <td><?= e($student['name']) ?></td>
                            <td><?= e($student['email']) ?></td>
                            <td><?= e($student['phone']) ?></td>
                            <td><?= e($student['course']) ?></td>
                            <td>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                                    <a href="?url=students/edit&id=<?= (int) $student['id'] ?>" class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form method="POST" action="?url=students/delete">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']) ?>">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $student['id'] ?>">

                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>

                                <?php else: ?>

                                    <span>View Only</span>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>