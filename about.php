<?php
require_once 'includes/config.php';
$pageTitle = 'About';
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1 class="page-hero-title">About DevOrbit</h1>
        <p class="page-hero-desc">Submitted to Maharaja Surajmal Institute of Technology</p>
    </div>
</div>

<div class="container">
    <div class="about-content">
        <p style="font-size:21px;font-style:italic;color:var(--ink-light);line-height:1.6;margin-bottom:32px;">
            DevOrbit is a full-stack blogging platform developed as a project submission for the Department of Computer Science at Maharaja Surajmal Institute of Technology, New Delhi.
        </p>

        <h2>Project Submission</h2>
        <p>
            This project has been submitted in partial fulfilment of the requirements for the Bachelor of Technology degree in Computer Science and Engineering at Maharaja Surajmal Institute of Technology (MSIT), affiliated with Guru Gobind Singh Indraprastha University (GGSIPU).
        </p>

        <h2>Developed By</h2>
        <p>
            This project was designed and developed by <strong>Chrishna (01096302723)</strong> and <strong>Kunal Chaudhary (00896302723)</strong>, students of the Computer Science department. The project demonstrates practical knowledge of full-stack web development using PHP, MySQL, HTML, and CSS.
        </p>

        <h2>Technologies Used</h2>
        <p>
            DevOrbit is built using core web technologies: PHP for server-side logic, MySQL for database management, HTML5 for structure, and CSS3 for styling. The project follows an MVC-inspired architecture with clean separation of concerns across includes, admin, and public-facing pages.
        </p>

        <h2>Features</h2>
        <p>
            The platform includes user authentication (registration and login), a full blog post system with categories and tags, a comment system with admin moderation, an admin dashboard for managing all content, and a fully responsive design that works across all screen sizes.
        </p>

        <div style="background:var(--parchment-dark);border-left:4px solid var(--gold);padding:24px 28px;margin-top:40px;">
            <p style="font-size:15px;margin:0;color:var(--ink-light);">
                <strong>Institution:</strong> Maharaja Surajmal Institute of Technology, New Delhi<br>
                <strong>Department:</strong> Computer Science &amp; Engineering<br>
                <strong>Submitted by:</strong> Chrishna(01096302723) &amp; Kunal Chaudhary(00896302723)<br>
                <strong>University:</strong> Guru Gobind Singh Indraprastha University (GGSIPU)
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>