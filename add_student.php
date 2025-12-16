<?php
require 'functions.php';
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Name is required.');
        }

        $email = validateEmail($_POST['email'] ?? '');
        $skills = cleanSkills($_POST['skills'] ?? '');

        saveStudent($name, $email, $skills);
        $message = 'Student information saved successfully.';
    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}

require 'header.php';
?>
<section>
    <h2>Add Student Info</h2>
    <?php if ($message): ?>
        <div><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="Jane Doe" required>
        </br></br>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="jane@example.com" required>
        </br></br>
        <label for="skills">Skills (comma-separated)</label></br>
        <textarea id="skills" name="skills" rows="3" placeholder="PHP, HTML, CSS" required></textarea>
        </br></br>
        <button type="submit">Save Student</button>
        </br></br>
    </form>
</section>
<?php require 'footer.php'; ?>

