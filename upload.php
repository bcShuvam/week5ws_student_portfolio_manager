<?php
require 'functions.php';
$message = null;
$savedFile = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new RuntimeException('No file uploaded.');
        }
        $savedFile = uploadPortfolioFile($_FILES['portfolio']);
        $message = 'File uploaded successfully as ' . htmlspecialchars($savedFile);
    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}

require 'header.php';
?>
<section>
    <h2>Upload Portfolio File</h2>
    <?php if ($message): ?>
        <div><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <label for="portfolio">Select File (PDF, JPG, PNG — max 2MB)</label>
        </br></br>
        <input type="file" id="portfolio" name="portfolio" accept=".pdf,.jpg,.jpeg,.png" required>
        </br></br>
        <button type="submit">Upload</button>
    </form>
    <?php if ($savedFile): ?>
        <p>Stored in <code>uploads/<?php echo htmlspecialchars($savedFile); ?></code></p>
    <?php endif; ?>
</section>
<?php require 'footer.php'; ?>

