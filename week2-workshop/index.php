<?php
require_once 'functions.php';

$featuredCourses = [
	[
		"title" => "Machine Learning",
		"description" => "Learn how machine learning models are created and how they operate.",
		"image" => "assets/images/workflow.png",
		"alt" => "Machine learning workflow diagram",
		"link" => "https://scikit-learn.org/stable/",
		"category" => [
			"Level" => "Beginner",
			"Length" => "3 weeks"
		]
	],
	[
		"title" => "Python",
		"description" => "Learn Python code and functions.",
		"image" => "assets/images/python.jpeg",
		"alt" => "Basic Python code",
		"link" => "https://docs.python.org/3/tutorial/",
		"category" => [
			"Level" => "Beginner",
			"Length" => "5 weeks"
		]
	],
	[
		"title" => "Introduction to Databases",
		"description" => "Design tables, write SQL queries and connect a database to a website.",
		"image" => "assets/images/database.jpeg",
		"alt" => "Database tables",
		"link" => "https://www.w3schools.com/sql/",
		"category" => [
			"Level" => "Beginner",
			"Length" => "5 weeks"
		]
	],
	[
		"title" => "Programming with JavaScript",
		"description" => "Make pages interactive with variables, functions, events and the DOM.",
		"image" => "assets/images/javascript.png",
		"alt" => "JavaScript code example",
		"link" => "https://developer.mozilla.org/en-US/docs/Learn/JavaScript",
		"category" => [
			"Level" => "Intermediate",
			"Length" => "10 weeks"
		]
	]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
				<div class="cards">
					<?php foreach ($featuredCourses as $course): ?>
						<article class="resource">
							<img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
							<h3><?= $course['title'] ?></h3>
							<p><?= $course['description'] ?></p>
							<ul>
								<li>Level: <?= $course['category']['Level'] ?></li>
								<li>Length: <?= $course['category']['Length'] ?></li>
							</ul>
							<a href="<?= $course['link'] ?>" target="_blank">Extra resource</a>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="beginner">
				<h2>Beginner Courses</h2>
				<div class="cards">
					<?php foreach ($beginnerCourses as $course): ?>
						<article class="resource">
							<img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
							<h3><?= $course['title'] ?></h3>
							<p><?= $course['description'] ?></p>
							<ul>
								<li>Level: <?= $course['category']['Level'] ?></li>
								<li>Length: <?= $course['category']['Length'] ?></li>
							</ul>
							<a href="<?= $course['link'] ?>" target="_blank">Extra resource</a>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="glance">
				<h2>Course at a glance</h2>
				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
						<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>
				<p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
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
					<li><a href="https://docs.python.org/3/" target="_blank">Python documentation</a></li>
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