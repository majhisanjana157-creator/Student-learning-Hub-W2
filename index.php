
<?php
require_once __DIR__ . '/functions.php';

// Course data stored in an array
$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn how to create the structure of web pages using HTML.",
        "image" => "images/html.jpeg",
        "alt" => "HTML programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "CSS Fundamentals",
        "description" => "Learn styling, colours, layouts and responsive web design.",
        "image" => "images/css.jpeg",
        "alt" => "CSS web design",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "JavaScript",
        "description" => "Understand programming concepts and interactive websites.",
        "image" => "images/javascript.jpeg",
        "alt" => "JavaScript programming code",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

// Get beginner courses using array_filter
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Get course summaries using array_map
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time using array_reduce
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning HUB</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header">

        <nav class="navbar">

            <h2 class="logo">STUDENT LEARNING HUB</h2>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

        </nav>

    </header>


    <!-- MAIN CONTENT -->
    <main id="home">

        <div class="content">

            <!-- HERO SECTION -->
            <section class="hero">

                <div class="hero-text">

                    <p class="tagline">WELCOME TO LEARNHUB</p>

                    <h1>Learn Something New Every Day</h1>

                    <p>
                        Explore educational resources, online courses,
                        tutorials and study materials to improve your skills.
                    </p>

                    <a href="#courses" class="button">
                        Explore Courses
                    </a>

                </div>

              <img src="images/grp learning.jpeg"
             alt="Students studying together">

            </section>


            <!-- POPULAR COURSES -->
            <section class="courses" id="courses">

                <h2>Popular Courses</h2>

                <p class="section-description">
                    Explore our popular learning categories.
                </p>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <div class="card-content">

                                <h3>
                                    <?= htmlspecialchars($course['title']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course['description']) ?>
                                </p>

                                <p>
                                    Level:
                                    <?= htmlspecialchars($course['category']['Level']) ?>
                                </p>

                                <p>
                                    Duration:
                                    <?= htmlspecialchars($course['category']['Length']) ?>
                                </p>

                                <a href="#resources">Learn More</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


           

            </section>


            <!-- COURSE SUMMARY USING ARRAY_MAP -->
            <section class="resources">

                <h2>Course at a Glance</h2>

                <p>Explore our available learning courses.</p>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= htmlspecialchars($summary) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>


                <!-- ARRAY_REDUCE -->
                <h3>Total Study Time</h3>

                <p>
                    Total study time:
                    <?= htmlspecialchars((string)$totalWeeks) ?> weeks
                </p>

            </section>


            <!-- LEARNING RESOURCES -->
            <section class="resources" id="resources">

                <h2>Learning Resources</h2>

                <div class="resource-list">

                    <article class="resource-item">

                        <h3>HTML Study Notes</h3>

                        <p>Basic HTML tags and webpage structure.</p>

                        <a href="https://www.w3schools.com/html/" target="_blank">
                            Read HTML Tutorial
                        </a>

                    </article>


                    <article class="resource-item">

                        <h3>CSS Study Notes</h3>

                        <p>Learn styling, selectors and layouts.</p>

                        <a href="https://www.w3schools.com/css/" target="_blank">
                            Read CSS Tutorial
                        </a>

                    </article>


                    <article class="resource-item">

                        <h3>JavaScript Study Notes</h3>

                        <p>Learn variables, functions and events.</p>

                        <a href="https://www.w3schools.com/js/" target="_blank">
                            Read JavaScript Tutorial
                        </a>

                    </article>

                </div>

            </section>


            <!-- MULTIMEDIA SECTION -->
            <section class="media">

                <h2>Multimedia Learning</h2>

                <div class="media-box">

                    <h3>Educational Video</h3>

<video controls width="100%">
    <source src="Educational for kids.mp4" type="video/mp4">
    Your browser does not support video.
</video>

<h3>Educational Audio</h3>

<audio controls>
    <source src="den.den.mpeg" type="audio/mpeg">
    Your browser does not support audio.
</audio>
                    </audio>

                </div>

            </section>

        </div>


        <!-- SIDEBAR -->
        <aside id="about">

            <h2>About Learn Hub</h2>

            <figure>

                <img
                    src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=500"
                    alt="Students learning in a classroom"
                >

                <figcaption>
                    Learning and growing together.
                </figcaption>

            </figure>


            <p>
                LearnHub is a student learning platform that provides
                useful educational materials, tutorials and resources
                to help students improve their knowledge and skills.
            </p>


            <h3>Available Subjects</h3>

            <ul class="subject-list">

                <li>Web Development</li>
                <li>Programming</li>
                <li>Database Management</li>
                <li>Computer Science</li>
                <li>Software Engineering</li>

            </ul>


            <h3>Useful Websites</h3>

            <ul class="subject-list">

                <li>
                    <a href="https://www.w3schools.com/">W3Schools</a>
                </li>

                <li>
                    <a href="https://developer.mozilla.org/">MDN Web Docs</a>
                </li>

                <li>
                    <a href="https://www.freecodecamp.org/">freeCodeCamp</a>
                </li>

            </ul>

        </aside>

    </main>


    <!-- FOOTER -->
    <footer id="contact">

        <h3>LearnHub</h3>

        <p>Learn Today, Lead Tomorrow.</p>

        <p>Email: learnhub@example.com</p>

        <small>
            &copy; 2026 LearnHub. All Rights Reserved.
        </small>

    </footer>

</body>

</html>
