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
			<h1 id="main-title">Codex Encyclopedia <img src="assets/images/codex.jpeg">
			</h1>
			<ul id="nav-links">
				<li><a href="#dashboard">Dashboard</a></li>
				<li><a href="#enrolled">Enrolled Courses</a></li>
				<li><a href="#browse">Browse Courses</a></li>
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
			<img src="assets/images/codex.jpeg">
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

			<?php
				$resources = [
						[
						"name" => "Machine Learning",
						"description" => "Learn how machine learning models are created and how they operate.",
						"level" => "Beginner",
						"length" => "3 weeks",
						"image" => "assets/images/workflow.png",
						"alt" => "Machine learning workflow diagram",
						"link" => "https://scikit-learn.org/stable/"
						],
						[
						"name" => "Python",
						"description" => "Learn Python code and functions.",
						"level" => "Beginner",
						"length" => "5 weeks",
						"image" => "assets/images/python.jpeg",
						"alt" => "Basic Python code",
						"link" => "https://docs.python.org/3/tutorial/"
					],
					[
						"name" => "Introduction to Databases",
						"description" => "Design tables, write SQL queries and connect a database to a website.",
						"level" => "Beginner",
						"length" => "5 weeks",
						"image" => "assets/images/database.jpeg",
						"alt" => "Database tables",
						"link" => "https://www.w3schools.com/sql/"
					],
					[
						"name" => "Programming with JavaScript",
						"description" => "Make pages interactive with variables, functions, events and the DOM.",
						"level" => "Intermediate",
						"length" => "10 weeks",
						"image" => "assets/images/javascript.jpeg",
						"alt" => "JavaScript code example",
						"link" => "https://developer.mozilla.org/en-US/docs/Learn/JavaScript"
					]
				];

				$begineerCourses = array_filter($courses, fn($course) =>$course["level"]==="Beginner")
				?>

			<section id="browse">
				<h2>Browse Courses</h2>
				<div class="cards">
					<?php foreach ($resources as $resource): ?>
						<article class="resource">
							<img src="<?= $resource['image'] ?>" alt="<?= $resource['alt'] ?>">
							<h3><?= $resource['name'] ?></h3>
							<p><?= $resource['description'] ?></p>
							<ul>
								<li>Level: <?= $resource['level'] ?></li>
								<li>Length: <?= $resource['length'] ?></li>
							</ul>
							<a href="<?= $resource['link'] ?>" target="_blank">Extra resource</a>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="media">
				<h2>Lectures and Audio</h2>
				<div class="media_row">
					<figure>
						<img src="assets/images/python.jpeg">
						<figcaption>Basic python code</figcaption>
					</figure>
					<figure>
						<img src="assets/images/workflow.png">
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
		<p> 2026 Codex Encyclopedia</p>
	</footer>
	</div>
</body>
</html>