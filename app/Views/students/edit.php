<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="page-title">Edit Student</h1>

<div class="card">
    <?php foreach($errors as $error): ?>

        <div class="error">
            <?= e($error) ?>
        </div>
    <?php endforeach; ?>
    <form action="?url=students/update" method="POST">
        <input type="hidden" name="id" value="<?= e($student['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="form-group">
            <label for="">Student Name</label>
            <input type="text" name="name" value="<?= e($student['name']) ?>" maxlength="100" required>
        </div>
        <div class="form-group">
            <label for="">Email</label>
            <input type="email" name="email" value="<?= e($student['email']) ?>" maxlength="150" required>
        </div>
        <div class="form-group">
            <label for="">Phone</label>
            <input type="text" name="phone" value="<?= e($student['phone']) ?>" required>
        </div>
        <div class="form-group">
            <label for="">Course</label>
            <select name="course" id="course" required>
                <option value="">Select Coure</option>
                <?php $courses=[
                    'PHP',
                    'React JS',
                    'Angular',
                    'Database',
                    'Networking'
                ]; 
                ?>
                <?php foreach($courses as $course): ?>
                    <option 
                        value="<?= e($course) ?>"
                        <?= $student['course'] === $course ? 'selected' : '' ?>>
                        <?= e($course) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="?url=students" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>