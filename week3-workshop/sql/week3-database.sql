CREATE TABLE Level (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(30) NOT NULL UNIQUE
);


INSERT INTO Level (LevelName) VALUES
('Beginner'),
('Intermediate');


CREATE TABLE Course (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(100) NOT NULL,
    Description TEXT NOT NULL,
    ImagePath VARCHAR(255),
    ImageAlt VARCHAR(150),
    ExternalLink VARCHAR(255),
    LengthWeeks INT NOT NULL,
    LevelID INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES Level(LevelID)
);


INSERT INTO Course (Title, Description, ImagePath, ImageAlt, ExternalLink, LengthWeeks, LevelID) VALUES
('Machine Learning', 'Learn how machine learning models are created and how they operate.', 'assets/images/workflow.png', 'Machine learning workflow diagram', 'https://scikit-learn.org/stable/', 3, 1),
('Python', 'Learn Python code and functions.', 'assets/images/python.jpeg', 'Basic Python code', 'https://docs.python.org/3/tutorial/', 5, 1),
('Introduction to Databases', 'Design tables, write SQL queries and connect a database to a website.', 'assets/images/database.jpeg', 'Database tables', 'https://www.w3schools.com/sql/', 5, 1),
('Programming with JavaScript', 'Make pages interactive with variables, functions, events and the DOM.', 'assets/images/Javascript.png', 'JavaScript code example', 'https://developer.mozilla.org/en-US/docs/Learn/JavaScript', 10, 2),
('HTML and CSS', 'Build and style web pages as a newbie without issues.', NULL, NULL, 'https://www.w3schools.com/html/', 4, 1);


CREATE TABLE Resource (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    Title VARCHAR(100) NOT NULL,
    ResourceType VARCHAR(20) NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID)
);

INSERT INTO Resource (CourseID, Title, ResourceType) VALUES
(1, 'Introduction to Machine Learning', 'File'),
(1, 'Training and Testing Models', 'File'),
(1, 'Machine Learning Workflow Explained', 'Video'),
(2, 'Python Basics Notes', 'File'),
(2, 'Python Functions Practice', 'File'),
(2, 'Python Coding Walkthrough', 'Video'),
(5, 'HTML Lecture', 'Video'),
(5, 'CSS Audio Lesson', 'Audio'),
(5, 'HTML and CSS Cheat Sheet', 'File');


SELECT c.Title AS CourseTitle, r.Title AS ResourceTitle, r.ResourceType
FROM Course c
INNER JOIN Resource r ON c.CourseID = r.CourseID;


SELECT c.Title AS CourseTitle, r.Title AS ResourceTitle, r.ResourceType
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID;


CREATE VIEW course_resource_details AS
SELECT c.Title AS CourseTitle,
       l.LevelName,
       c.LengthWeeks,
       r.Title AS ResourceTitle,
       r.ResourceType
FROM Course c
INNER JOIN Level l ON c.LevelID = l.LevelID
INNER JOIN Resource r ON c.CourseID = r.CourseID;


SELECT * FROM course_resource_details;


SELECT c.Title AS CourseTitle, COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title;


WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM Resource
    GROUP BY CourseID
)
SELECT c.Title AS CourseTitle, l.LevelName, rc.ResourceCount
FROM ResourceCounts rc
INNER JOIN Course c ON rc.CourseID = c.CourseID
INNER JOIN Level l ON c.LevelID = l.LevelID
WHERE rc.ResourceCount >= 3;