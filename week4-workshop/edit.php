<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImagePath, ImageAlt, ExternalLink, LengthWeeks, LevelID
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$validLevelIds = array_column($levels, 'LevelID');

$errors = [];
$title        = $record['Title'];
$description  = $record['Description'];
$lengthWeeks  = (string) $record['LengthWeeks'];
$levelId      = (string) $record['LevelID'];
$externalLink = $record['ExternalLink'] ?? '';
$alt          = $record['ImageAlt'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $lengthWeeks  = trim($_POST['length_weeks'] ?? '');
    $levelId      = trim($_POST['level_id'] ?? '');
    $externalLink = trim($_POST['external_link'] ?? '');
    $alt          = trim($_POST['alt'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    $weeks = filter_var($lengthWeeks, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52]
    ]);
    if ($weeks === false) {
        $errors[] = 'Length must be a whole number of weeks between 1 and 52.';
    }

    $levelIdInt = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelIdInt === false || !in_array($levelIdInt, $validLevelIds, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    if ($externalLink !== '') {
        $isUrl = filter_var($externalLink, FILTER_VALIDATE_URL)
            && preg_match('#^https?://#i', $externalLink);
        if (!$isUrl || mb_strlen($externalLink) > 255) {
            $errors[] = 'Extra resource link must be a valid http or https URL (max 255 characters).';
        }
    }

    if (mb_strlen($alt) > 150) {
        $errors[] = 'Image description must be 150 characters or fewer.';
    }

    // Secure Image Upload
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/Uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title,
                     Description = :description,
                     ImagePath = COALESCE(:image, ImagePath),
                     ImageAlt = COALESCE(:alt, ImageAlt),
                     ExternalLink = :link,
                     LengthWeeks = :weeks,
                     LevelID = :level
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $imageFile !== null ? ($alt !== '' ? $alt : $title) : null,
                'link'        => $externalLink === '' ? null : $externalLink,
                'weeks'       => $weeks,
                'level'       => $levelIdInt,
                'id'          => $id,
            ]);
            // files are uploaded in plain filenames 
            if ($imageFile !== null
                && !empty($record['ImagePath'])
                && strpos($record['ImagePath'], '/') === false) {
                $oldPath = __DIR__ . '/Uploads/' . basename($record['ImagePath']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

// For the preview in the form (functions.php builds the right path)
require_once __DIR__ . '/functions.php';
$currentImage = courseImageUrl($record['ImagePath']);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Course - Codex Encyclopedia</title>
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
			<h2>Edit Course</h2>

			<?php if ($errors): ?>
				<ul class="errors">
					<?php foreach ($errors as $error): ?>
						<li><?= htmlspecialchars($error) ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<form method="post" enctype="multipart/form-data">
				<label for="title">Title</label>
				<input type="text" id="title" name="title" maxlength="100"
					   value="<?= htmlspecialchars($title) ?>">

				<label for="description">Description</label>
				<textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

				<label for="length_weeks">Length (weeks)</label>
				<input type="number" id="length_weeks" name="length_weeks" min="1" max="52"
					   value="<?= htmlspecialchars($lengthWeeks) ?>">

				<label for="level_id">Level</label>
				<select id="level_id" name="level_id">
					<option value=""> Choose a Level </option>
					<?php foreach ($levels as $level): ?>
						<option value="<?= (int) $level['LevelID'] ?>"
							<?= (string) $level['LevelID'] === (string) $levelId ? 'selected' : '' ?>>
							<?= htmlspecialchars($level['LevelName']) ?>
						</option>
					<?php endforeach; ?>
				</select>

				<label for="external_link">Extra resource link (optional)</label>
				<input type="text" id="external_link" name="external_link" maxlength="255"
					   value="<?= htmlspecialchars($externalLink) ?>">
					   				<?php if ($currentImage): ?>
				<p>Current image:</p>
				<img src="<?= htmlspecialchars($currentImage) ?>"
						 alt="<?= htmlspecialchars($record['ImageAlt'] ?? '') ?>" class="preview">
				<?php endif; ?>

				<label for="file">Replace image (JPG, PNG or WEBP, maximum 2 MB)</label>
				<input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
				<label for="alt">Image description (optional, used for screen readers)</label>
				<input type="text" id="alt" name="alt" maxlength="150" value="<?= htmlspecialchars($alt) ?>">
				<button type="submit">Save changes</button>
				<a href="index.php">Cancel</a>
			</form>
		</section>
	</main>

	<footer>
		<p>&copy; 2026 Codex Encyclopedia</p>
	</footer>
	</div>
</body>
</html>=