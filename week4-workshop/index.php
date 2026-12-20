<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// Levels for the filter dropdown
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$validLevelIds = array_column($levels, 'LevelID');

// Read search, filter and page from the URL
$search = trim($_GET['q'] ?? '');

$filter = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
$filter = ($filter !== false && in_array($filter, $validLevelIds, true)) ? (string) $filter : '';

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// WHERE Part build
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    // Escape % and _ so they are searched as normal characters
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c INNER JOIN Level l ON c.LevelID = l.LevelID';

// Matching rows count
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get this page of courses
$sql = 'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
               c.ExternalLink, c.LengthWeeks, c.LevelID, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// All courses, for the Beginner and "at a glance" sections
$allCourses = $pdo->query(
    'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
            c.ExternalLink, c.LengthWeeks, c.LevelID, l.LevelName
     FROM Course c
     INNER JOIN Level l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID DESC'
)->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Learning Resource Platform</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div id="page">
	<header>
		<nav>
			<h1 id="main-title">Codex Encyclopedia <img src="assets/images/codex.jpeg" alt="Codex Encyclopedia Logo">
			</h1>
			<ul id="nav-links">
				<li><a href="#dashboard">Dashboard</a></li>
				<li><a href="#enrolled">Enrolled Courses</a></li>
				<li><a href="#browse">Browse Courses</a></li>
				<li><a href="add.php">Add Course</a></li>
				<li><a href="#beginner">Beginner Courses</a></li>
				<li><a href="#glance">Course at a glance</a></li>
				<li><a href="#media">Lectures &amp; Audio</a></li>
				<li><a href="#bookmarks">Bookmarks</a></li>
			</ul>
		</nav>
		<div id="help-box">
			<h3>Need Assistance?</h3>
		</div>
	</header>

	<main>
		<section id="dashboard">
			<div>
			<h2>Welcome back, Student</h2>
				<p>New courses on machine learning and Python materials are available.</p>
				<a class="button" href="#browse">Browse courses</a>
			</div>
			<img src="assets/images/codex.jpeg" alt="Codex Encyclopedia Logo">
			</section>

			<section id="enrolled">
				<h2>Enrolled Courses</h2>
				<div class="cards">
					<article class="card dark">
						<h3>Machine Learning</h3>
						<p>Learn how machine learning models are designed via reading or by watching videos.</p>
						<p>10 files + 2 videos available</p>
					</article>
					<article class="card mid">
						<h3>Python</h3>
						<p>Practice machine learning through Python coding.</p>
						<p>12 files + 3 sample videos with explanations.</p>
					</article>
					<article class="card light">
						<h3>HTML and CSS</h3>
						<p>Build and style web pages as a newbie without issues.</p>
						<p>16 files + 5 videos</p>
					</article>
				</div>

			</section>

			<section id="browse">
				<h2>Browse Courses</h2>
				<form method="get" action="index.php#browse" class="search-form">
					<input type="search" name="q" placeholder="Search courses" value="<?= htmlspecialchars($search) ?>">
					<select name="filter">
						<option value="">All levels</option>
						<?php foreach ($levels as $level): ?>
							<option value="<?= (int) $level['LevelID'] ?>"
								<?= (string) $level['LevelID'] === $filter ? 'selected' : '' ?>>
								<?= htmlspecialchars($level['LevelName']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<button type="submit">Search</button>
					<a href="index.php#browse" class="reset">Reset</a>
				</form>

				<p class="result-count"><?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> found</p>

				<div class="cards">
					<?php if (!$rows): ?>
						<p>No records found.</p>
					<?php endif; ?>
					<?php foreach ($rows as $course): ?>
						<article class="resource">
							<?php $img = courseImageUrl($course['ImagePath']); ?>
							<?php if ($img): ?>
								<img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
							<?php endif; ?>
							<h3><?= htmlspecialchars($course['Title']) ?></h3>
							<p><?= htmlspecialchars($course['Description']) ?></p>
							<ul>
								<li>Level: <?= htmlspecialchars($course['LevelName']) ?></li>
								<li>Length: <?= htmlspecialchars(formatDuration($course['LengthWeeks'])) ?></li>
							</ul>
							<?php if (!empty($course['ExternalLink'])): ?>
								<a href="<?= htmlspecialchars($course['ExternalLink']) ?>" target="_blank" rel="noopener noreferrer">Extra resource</a>
							<?php endif; ?>
							<div class="actions">
								<a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
								<a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ($totalPages > 1): ?>
					<nav class="pagination" aria-label="Course pages">
						<?php for ($i = 1; $i <= $totalPages; $i++):
							$linkParams = ['page' => $i];
							if ($search !== '') {
								$linkParams['q'] = $search;
							}
							if ($filter !== '') {
								$linkParams['filter'] = $filter;
							}
							$url = 'index.php?' . http_build_query($linkParams) . '#browse';
						?>
							<a href="<?= htmlspecialchars($url) ?>"
							   class="<?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
						<?php endfor; ?>
					</nav>
				<?php endif; ?>
			</section>

			<section id="beginner">
				<h2>Beginner Courses</h2>
				<div class="cards">
					<?php if (!$beginnerCourses): ?>
						<p>No records found.</p>
					<?php endif; ?>
					<?php foreach ($beginnerCourses as $course): ?>
						<article class="resource">
							<?php $img = courseImageUrl($course['ImagePath']); ?>
							<?php if ($img): ?>
								<img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
							<?php endif; ?>
							<h3><?= htmlspecialchars($course['Title']) ?></h3>
							<p><?= htmlspecialchars($course['Description']) ?></p>
							<ul>
								<li>Level: <?= htmlspecialchars($course['LevelName']) ?></li>
								<li>Length: <?= htmlspecialchars(formatDuration($course['LengthWeeks'])) ?></li>
							</ul>
							<?php if (!empty($course['ExternalLink'])): ?>
								<a href="<?= htmlspecialchars($course['ExternalLink']) ?>" target="_blank" rel="noopener noreferrer">Extra resource</a>
							<?php endif; ?>
							<div class="actions">
								<a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
								<a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="glance">
				<h2>Course at a glance</h2>
				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
						<li><?= htmlspecialchars($summary) ?></li>
					<?php endforeach; ?>
				</ul>
				<p><strong>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong></p>
			</section>

			<section id="media">
				<h2>Lectures and Audio</h2>
				<div class="media_row">
					<figure>
						<img src="assets/images/python.jpeg" alt="basic Python Code">
						<figcaption>Basic python code</figcaption>
					</figure>
					<figure>
						<img src="assets/images/workflow.png" alt="Machine Learning workflow">
						<figcaption>Machine learning workflow</figcaption>
					</figure>
				</div>

				<h3>Lecture Video</h3>
				<video src="assets/HTML.mp4" controls></video>

				<h3>Audio Lesson</h3>
				<audio src="assets/CSS.mp3" controls></audio>
			</section>

			<section id="bookmarks">
				<h2>Bookmarks</h2>
				<ul>
					<li><a href="#enrolled">Machine Learning - Week 2 notes</a></li>
					<li><a href="#media">Python lecture video</a></li>
					<li><a href="https://docs.python.org/3/" target="_blank" rel="noopener noreferrer">Python documentation</a></li>
				</ul>
			</section>
	</main>

	<aside>
		<h2>Profile</h2>
		<img src="assets/images/profile.jpeg" alt="Profile photo of the student">
		<h3>Student Name</h3>
		<p>Student</p>
		<h3>Reminders</h3>
		<ul id="reminders">
			<li>Python quiz this Friday</li>
			<li>Workshop2 due next Monday</li>
			<li>HTML and CSS project - Next week</li>
			<li>Viva for Javascript Functions this coming Tuesday</li>
		</ul>
	</aside>

	<footer>
		<p>&copy; 2026 Codex Encyclopedia</p>
	</footer>
	</div>
</body>
</html>