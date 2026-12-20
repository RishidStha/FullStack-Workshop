<?php

function formatDuration($weeks) {
	$weeks = (int) $weeks;
	return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
	return array_filter(
		$courses,
		fn($course) => $course["LevelName"] === $level
	);
}

function getCourseSummaries($courses) {
	return array_map(
		fn($course) => $course["Title"] . " (" . formatDuration($course["LengthWeeks"]) . ")",
		$courses
	);
}

function getTotalWeeks($courses) {
	return array_reduce(
		$courses,
		fn($total, $course) => $total + (int) $course["LengthWeeks"],
		0
	);
}

// Uploaded images store only filename, which is in Uploads.
function courseImageUrl($imagePath) {
	if (empty($imagePath)) {
		return null;
	}
	if (strpos($imagePath, '/') !== false) {
		return $imagePath;
	}
	return 'Uploads/' . rawurlencode($imagePath);
}