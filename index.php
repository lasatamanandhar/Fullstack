<?php
require_once 'functions.php';
require_once 'functions.php'; //Included twice to verify no duplicate function error


$featuredCourses = [
  [
    "title" => "5CS045: Full Stack Web Development",
    "description" => "Learn HTML5, CSS Grid, Flexbox, PHP, and MySQL database integration.",
    "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
    "alt" => "Laptop showing HTML and CSS code",
    "link" => "https://www.w3schools.com",
    "linkText" => "Open W3Schools Docs",
    "featured" => true,
    "category" => [
      "Level" => "Beginner",
      "Length" => 6
    ]
  ],
  [
    "title" => "5CS021: Numerical Methods",
    "description" => "Weekly problem sets, Python lab sheets, and exam revision notes.",
    "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
    "alt" => "Mathematics formulas and notebook on desk",
    "link" => "#notes-5cs021",
    "linkText" => "View Notes",
    "featured" => false,
    "category" => [
      "Level" => "Intermediate",
      "Length" => 7
    ]
  ],
  [
    "title" => "5CS022: Distributed Systems",
    "description" => "Client-server architecture, networking basics, and socket programming.",
    "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
    "alt" => "Network server cables and switches",
    "link" => "#notes-5cs022",
    "linkText" => "View Notes",
    "featured" => false,
    "category" => [
      "Level" => "Beginner",
      "Length" => 6
    ]
  ]
];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Corner - Student Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="logo">Study Corner</div>
    <nav>
      <a href="#courses">Modules</a>
      <a href="#beginner-courses">Beginner</a>
      <a href="#media">Lectures</a>
      <a href="#notes">Notes</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <div class="page-container">
    
    <main>
      
      <section class="intro">
        <h1>Welcome to Semester 4 Study Portal</h1>
        <p>Find lecture slides, video tutorials, and weekly study guides for Full Stack Web Development.</p>
      </section>

      <section id="courses">
        <h2>Core Modules</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card <?= $course["featured"] ? "featured" : "" ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p>
                <strong>Level:</strong> <?= $course["category"]["Level"] ?> |
                <strong>Duration:</strong> <?= formatDuration($course["category"]["Length"]) ?>
              </p>
              <a href="<?= $course["link"] ?>" <?= str_starts_with($course["link"], "http") ? 'target="_blank"' : '' ?>>
                <?= $course["linkText"] ?>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

     
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p>
                <strong>Level:</strong> <?= $course["category"]["Level"] ?> |
                <strong>Duration:</strong> <?= formatDuration($course["category"]["Length"]) ?>
              </p>
              <a href="<?= $course["link"] ?>" <?= str_starts_with($course["link"], "http") ? 'target="_blank"' : '' ?>>
                <?= $course["linkText"] ?>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

 
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <section id="media" class="media-section">
        <h2>Multimedia Resources</h2>

        <figure>
          <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600" alt="Laptop showing HTML and CSS code on screen">
          <figcaption>Figure 1: Setting up semantic HTML and CSS layouts in Sublime Text.</figcaption>
        </figure>

        <div class="media-box">
          <h3>Sample Video Tutorial</h3>
          <video width="100%" controls>
            <source src="https://www.pexels.com/download/video/2516160/" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </div>

        <div class="media-box">
          <h3>Week 1 Audio Summary</h3>
          <audio controls>
            <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
            Your browser does not support the audio tag.
          </audio>
        </div>
      </section>
    </main>

    
    <aside id="notes">
      <h2>Study Notes</h2>

      <div id="notes-5cs021">
        <h3>5CS021 Notes</h3>
        <ul>
          <li>Review root-finding methods and error formulas.</li>
          <li>Practice basic Python lab scripts before class.</li>
        </ul>
      </div>

      <div id="notes-5cs022">
        <h3>5CS022 Notes</h3>
        <ul>
          <li>Revise client-server model and network layers.</li>
          <li>Check lab notes on ports and sockets.</li>
        </ul>
      </div>

      <h2>Quick Links</h2>
      <ul>
        <li><a href="https://flexboxfroggy.com/" target="_blank">Flexbox Froggy Practice</a></li>
        <li><a href="https://cssgridgarden.com/" target="_blank">CSS Grid Garden</a></li>
        <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
      </ul>

      <div class="notice">
        <h3>Upcoming Deadlines</h3>
        <p><strong>Week 1:</strong> Deploy portfolio &amp; workshop to Herald server.</p>
        <p><strong>Week 7:</strong> Practical PHP &amp; MySQL Exam.</p>
      </div>
    </aside>

  </div>

  
  <footer id="contact">
    <p>5CS045 Full Stack Web Development | Herald College Kathmandu</p>
  </footer>

</body>
</html>