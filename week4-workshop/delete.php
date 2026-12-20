<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ImagePath FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Resources point at the course and must go first
        $delResources = $pdo->prepare('DELETE FROM Resource WHERE CourseID = :id');
        $delResources->execute(['id' => $id]);

        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        $pdo->commit();
        // Remove uploaded image file
        if (!empty($record['ImagePath']) && strpos($record['ImagePath'], '/') === false) {
            $path = __DIR__ . '/Uploads/' . basename($record['ImagePath']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete Course - Codex Encyclopedia</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div id="page">
	<header>
		<nav>
			<h1 id="main-title">Codex Encyclopedia <img src="assets/images/codex.jpeg" alt="Codex Encyclopedia Logo"></h1>
			<ul id="nav-links">
				<li><a href="index.php">Home</a></li>
				<li><a href="add.php">Add Course</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="add-course">
			<h2>Delete Course</h2>

			<?php if ($error): ?>
				<p class="errors"><?= htmlspecialchars($error) ?></p>
			<?php endif; ?>

			<p>Are you sure you want to delete
				<strong><?= htmlspecialchars($record['Title']) ?></strong>?
				Its resources will be deleted too.</p>

			<form method="post">
				<button type="submit" class="danger">Yes, delete</button>
				<a href="index.php">Cancel</a>
			</form>
		</section>
	</main>

	<footer>
		<p>&copy; 2026 Codex Encyclopedia</p>
	</footer>
	</div>
</body>
</html>