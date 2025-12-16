<?php
require 'functions.php';
ensureStorage();
$students = [];

$lines = file(STUDENTS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    [$name, $email, $skills] = array_pad(explode('|', $line), 3, '');
    $students[] = [
        'name' => $name,
        'email' => $email,
        'skills' => $skills !== '' ? explode(',', $skills) : [],
    ];
}

require 'header.php';
?>
<section>
    <h2>Saved Students</h2>
    <?php if (empty($students)): ?>
        <p>No students saved yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Skills</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo htmlspecialchars(implode(', ', $student['skills'])); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require 'footer.php'; ?>

