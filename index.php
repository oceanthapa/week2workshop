
<?php
require_once 'functions.php';

// TASK 2: Store courses in a PHP array

$featuredCourses = [

    [
        "title" => "HTML Web Development",
        "description" => "Learn HTML and create your first beautiful website.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Laptop showing web development work",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "CSS Creative Design",
        "description" => "Learn colours, layouts, styling and creative website design.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=600",
        "alt" => "Creative computer workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "JavaScript Programming",
        "description" => "Make websites interactive using JavaScript.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a computer",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "PHP Backend Development",
        "description" => "Learn PHP, functions and dynamic website development.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
        "alt" => "Computer screen displaying programming code",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];

// TASK 3: Built-in array functions

// 3.1 Filter beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// 3.2 Create course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// 3.3 Calculate total study weeks
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PinkBloom | Student Learning Hub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1>🌸 PinkBloom</h1>
        <p>Your little corner of knowledge and creativity!</p>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#resources">Resources</a>
        <a href="#about">About</a>
    </nav>

    <!-- HOME SECTION -->
    <section class="hero" id="home">

        <div>
            <h2>Learn Something Beautiful Every Day! 🌷</h2>

            <p>
                Explore new ideas, discover your talents
                and grow your knowledge.
                Your learning journey begins here!
            </p>

            <a href="#courses" class="btn">Explore Courses →</a>
        </div>

        <img
            src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700"
            alt="Student studying with a laptop"
        >

    </section>

    <!-- TASK 2: FEATURED COURSES USING FOREACH -->
    <section class="section" id="courses">

        <h2>🌸 Featured Courses</h2>

        <p>Discover new skills and explore your interests.</p>

        <div class="course-container">

            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <div class="card-content">

                        <span class="category">
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($course["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course["description"]) ?>
                        </p>

                        <p class="duration">
                            ⏰ <?= formatDuration((int)$course["category"]["Length"]) ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- TASK 3.1: BEGINNER COURSES -->
    <section class="section beginner-section" id="beginner">

        <h2>🌷 Beginner Courses</h2>

        <p>Start your learning journey here!</p>

        <div class="course-container">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <div class="card-content">

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <span class="category">Beginner</span>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- TASK 3.2: COURSE SUMMARIES -->
    <section class="section" id="resources">

        <h2>📚 Course at a Glance</h2>

        <ul class="summary-list">

            <?php foreach ($courseSummaries as $summary): ?>

                <li>
                    ✨ <?= htmlspecialchars($summary) ?>
                </li>

            <?php endforeach; ?>

        </ul>

        <!-- TASK 3.3: TOTAL STUDY TIME -->

        <div class="total-box">

            <h3>📖 Total Study Time</h3>

            <p>
                Total study time:
                <strong><?= $totalWeeks ?> weeks</strong>
            </p>

        </div>

    </section>

    <!-- ABOUT -->
    <section class="section about-section" id="about">

        <h2>💗 About PinkBloom</h2>

        <p>
            PinkBloom is a student learning platform designed
            to encourage creativity, knowledge and continuous learning.
            Learn new skills and make every day meaningful!
        </p>

    </section>

    <!-- FOOTER -->
    <footer>

        <h3>🌸 PinkBloom Student Learning Hub</h3>

        <p>Learn • Create • Grow • Shine</p>

        <p>© 2026 PinkBloom. All Rights Reserved.</p>

    </footer>

</body>
</html>
