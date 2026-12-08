<?php
require_once "functions.php";

// Task 1: courses stored in an array, each with a nested category array
$featuredCourses = [
    [
        "title" => "Full Stack Web Development",
        "description" => "Build modern websites from the ground up: HTML, CSS, JavaScript, databases and deployment. This is our most popular course.",
        "image" => "images/web.svg",
        "alt" => "Illustration of a browser window with HTML code",
        "link" => "https://developer.mozilla.org/en-US/docs/Learn",
        "linkText" => "Explore MDN Learn",
        "wide" => true,
        "highlights" => ["12 weekly modules", "Weekly hands-on workshops", "Final deployed project"],
        "category" => ["Level" => "Intermediate", "Length" => 12]
    ],
    [
        "title" => "Database Systems",
        "description" => "Learn relational design, SQL queries and normalisation.",
        "image" => "images/database.svg",
        "alt" => "Illustration of a database with connected tables",
        "link" => "#resources",
        "linkText" => "View notes",
        "category" => ["Level" => "Beginner", "Length" => 8]
    ],
    [
        "title" => "Algorithms & Data Structures",
        "description" => "Master sorting, searching, trees and graphs with practical examples.",
        "image" => "images/algorithms.svg",
        "alt" => "Illustration of a flowchart representing an algorithm",
        "link" => "#tutorials",
        "linkText" => "See tutorials",
        "category" => ["Level" => "Intermediate", "Length" => 10]
    ],
    [
        "title" => "UI/UX Design",
        "description" => "Understand layout, colour, typography and user-centred design.",
        "image" => "images/design.svg",
        "alt" => "Illustration of colour palette and design tools",
        "link" => "#multimedia",
        "linkText" => "Watch lesson",
        "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
        "title" => "Computer Networks",
        "description" => "Explore protocols, IP addressing and how the internet really works.",
        "image" => "images/networking.svg",
        "alt" => "Illustration of connected network nodes",
        "link" => "#resources",
        "linkText" => "View notes",
        "category" => ["Level" => "Beginner", "Length" => 8]
    ]
];

// Task 4: array functions with arrow functions
$beginnerCourses = array_filter($featuredCourses, fn($course) => $course["category"]["Level"] === "Beginner");
$courseSummaries = array_map(fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")", $featuredCourses);
$totalWeeks = array_reduce($featuredCourses, fn($total, $course) => $total + $course["category"]["Length"], 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="LearnHub is a student learning resource platform with courses, study materials, tutorials and announcements.">
  <title>LearnHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="site-header" id="top">
    <div class="brand">
      <img src="images/logo.svg" alt="LearnHub logo: an open book with a graduation cap" class="logo">
      <div>
        <h1>LearnHub</h1>
        <p class="tagline">Your one-stop student learning resource platform</p>
      </div>
    </div>
    <p class="header-note">Semester 1 &middot; Academic Year 2026</p>
  </header>

  <!-- ===== NAVIGATION ===== -->
  <nav class="main-nav" aria-label="Main navigation">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Study Materials</a></li>
      <li><a href="#tutorials">Tutorials</a></li>
      <li><a href="#multimedia">Multimedia</a></li>
      <li><a href="#announcements">Announcements</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <!-- ===== PAGE LAYOUT (CSS Grid: main + sidebar) ===== -->
  <div class="page-layout">

    <main>

      <!-- Hero / welcome -->
      <section id="home" class="hero">
        <figure class="hero-figure">
          <img src="images/hero.svg" alt="Students collaborating around a laptop with books and notes">
          <figcaption>Learn together: study groups, shared notes and open resources.</figcaption>
        </figure>
        <div class="hero-text">
          <h2>Welcome to LearnHub</h2>
          <p>LearnHub brings lecture notes, tutorials, videos and podcasts together in one organised place so you can spend less time searching and more time learning.</p>
          <p>Whether you are revising for an exam or starting a new module, you will find something useful below.</p>
          <ul class="hero-list">
            <li>Free study materials for every module</li>
            <li>Step-by-step tutorials</li>
            <li>Video lectures and audio revision</li>
          </ul>
          <a class="btn" href="#courses">Browse courses</a>
        </div>
      </section>

      <!-- Courses: CSS Grid cards -->
      <section id="courses" class="content-section">
        <h2>Featured Courses</h2>
        <p class="section-intro">Pick a course to see its modules, notes and practice exercises.</p>
        <div class="card-grid">
<?php
// Task 2: one card for each course
foreach ($featuredCourses as $course) {
    renderCourseCard($course);
}
?>
        </div>
      </section>

      <!-- Beginner courses (array_filter) -->
      <section id="beginner" class="content-section">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
<?php
foreach ($beginnerCourses as $course) {
    renderCourseCard($course);
}
?>
        </div>
      </section>

      <!-- Course at a glance (array_map and array_reduce) -->
      <section id="glance" class="content-section">
        <h2>Course at a glance</h2>
        <ul>
<?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
<?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Study materials: flexbox group + table-like list -->
      <section id="resources" class="content-section">
        <h2>Study Materials</h2>
        <p class="section-intro">Download notes, cheat sheets and past questions, grouped by type.</p>
        <div class="resource-groups">

          <article class="resource-box">
            <h3>Lecture Notes</h3>
            <ul>
              <li><a href="#resources">HTML Basics (PDF)</a></li>
              <li><a href="#resources">CSS Flexbox &amp; Grid (PDF)</a></li>
              <li><a href="#resources">Intro to SQL (PDF)</a></li>
              <li><a href="#resources">Big-O Notation (PDF)</a></li>
            </ul>
          </article>

          <article class="resource-box">
            <h3>Cheat Sheets</h3>
            <ul>
              <li><a href="#resources">Semantic HTML Tags</a></li>
              <li><a href="#resources">CSS Selectors</a></li>
              <li><a href="#resources">Git Commands</a></li>
              <li><a href="#resources">Linux Terminal</a></li>
            </ul>
          </article>

          <article class="resource-box">
            <h3>Practice &amp; Past Papers</h3>
            <ol>
              <li><a href="#resources">Web Development Quiz 1</a></li>
              <li><a href="#resources">Database Mock Exam</a></li>
              <li><a href="#resources">Algorithms Problem Set</a></li>
              <li><a href="#resources">Networks Revision Questions</a></li>
            </ol>
          </article>

          <article class="resource-box">
            <h3>External Resources</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">Guide to Flexbox</a></li>
              <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">Guide to Grid</a></li>
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
            </ul>
          </article>

        </div>
      </section>

      <!-- Tutorials -->
      <section id="tutorials" class="content-section">
        <h2>Tutorials</h2>
        <article class="tutorial">
          <h3>Tutorial: Build a Responsive Layout in 4 Steps</h3>
          <p>A responsive page adapts to any screen. Follow these steps:</p>
          <ol>
            <li>Add the viewport meta tag to your HTML head.</li>
            <li>Structure your page with semantic elements (<code>header</code>, <code>nav</code>, <code>main</code>, <code>aside</code>, <code>footer</code>).</li>
            <li>Use CSS Grid for the overall page layout and Flexbox for rows of items.</li>
            <li>Add media queries to stack columns on smaller screens.</li>
          </ol>
          <p><strong>Tip:</strong> design for mobile first, then enhance for tablet and desktop.</p>
        </article>
        <article class="tutorial">
          <h3>Tutorial: Choosing Between Flexbox and Grid</h3>
          <p>Flexbox is one-dimensional: it lays items out in a row or a column. Grid is two-dimensional: it controls rows and columns together. Use Flexbox for navigation bars and card rows, and Grid for page layouts and galleries.</p>
        </article>
      </section>

      <!-- Multimedia -->
      <section id="multimedia" class="content-section">
        <h2>Multimedia Learning</h2>
        <p class="section-intro">Prefer watching or listening? Try these.</p>
        <div class="media-row">
          <figure class="media-box">
            <video controls poster="images/video-poster.svg" preload="metadata">
              <source src="media/lesson.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <figcaption>Video lesson: Introduction to the CSS box model.</figcaption>
          </figure>

          <figure class="media-box">
            <img src="images/podcast.svg" alt="Podcast microphone and headphones illustration">
            <audio controls preload="none">
              <source src="media/podcast.wav" type="audio/wav">
              Your browser does not support the audio element.
            </audio>
            <figcaption>Audio revision: 3-minute study tips podcast.</figcaption>
          </figure>
        </div>
      </section>

      <!-- Announcements -->
      <section id="announcements" class="content-section">
        <h2>Announcements</h2>
        <article class="announcement">
          <h3>Week 1 Workshop Released</h3>
          <p class="meta">Posted: 1 December 2026</p>
          <p>The Student Learning Resource Platform workshop is now available. Submit your deployed site through the BIC student server.</p>
        </article>
        <article class="announcement">
          <h3>Library Extended Hours</h3>
          <p class="meta">Posted: 28 November 2026</p>
          <p>The college library will stay open until 9 PM during the revision period.</p>
        </article>
      </section>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" aria-label="Secondary information">
      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#resources">Download notes</a></li>
          <li><a href="#tutorials">Latest tutorials</a></li>
          <li><a href="#contact">Ask for help</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Upcoming Deadlines</h2>
        <ul class="deadlines">
          <li><span>Web Dev Workshop</span><strong>8 Dec</strong></li>
          <li><span>Database Quiz</span><strong>12 Dec</strong></li>
          <li><span>Algorithms Test</span><strong>18 Dec</strong></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Study Tip</h2>
        <figure>
          <img src="images/tip.svg" alt="Lightbulb illustration representing a study tip">
          <figcaption>Study in 25-minute focused blocks, then take a 5-minute break.</figcaption>
        </figure>
      </section>
    </aside>

  </div>

  <!-- ===== FOOTER (CSS Grid) ===== -->
  <footer class="site-footer" id="contact">
    <div class="footer-grid">
      <section>
        <h2>LearnHub</h2>
        <p>Helping students learn better with organised, free resources.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Study Materials</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <address>
          Biratnagar International College<br>
          Biratnagar, Nepal<br>
          <a href="mailto:support@learnhub.example">support@learnhub.example</a>
        </address>
      </section>
    </div>
    <p class="copyright">&copy; 2026 LearnHub. Built with HTML, CSS and PHP for 5CS045 Full Stack Web Development. <a href="#top">Back to top &uarr;</a></p>
  </footer>

</body>
</html>
