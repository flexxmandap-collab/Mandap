<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Portfolio</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f7f7f7;
        color: #333;
    }

    header {
        padding: 40px 20px;
        background: #ffffff;
        border-bottom: 1px solid #ddd;
        position: relative;
    }

    header h1 {
        margin: 0;
        font-size: 2.2rem;
    }

    header p {
        font-size: 1rem;
        margin-top: 8px;
        color: #555;
    }

    /* Added: top-right picture styling */
    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 8px;
        object-fit: cover;
        position: absolute;
        top: 20px;
        right: 20px;
        border: 1px solid #ccc;
    }

    section {
        padding: 40px 20px;
        max-width: 900px;
        margin: auto;
    }

    .title {
        font-size: 1.6rem;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }

    .project {
        background: #fff;
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    footer {
        text-align: center;
        padding: 20px;
        background: #222;
        color: #fff;
        margin-top: 40px;
    }
</style>

</head>
<body>

<header>
    <h1>Mandap, Jeff Laurence B.</h1>
    <p>Web Developer | Programmer | Designer</p>

    <!-- Image placed top-right -->
    <img src="tatang.jpg" alt="My Photo" class="profile-img">
</header>

<section>
    <div class="title">About Me</div>
    <p>
        Hello! I am a simple and passionate web developer who enjoys building clean and functional websites.
        I specialize in Laravel and front-end development.
    </p>
</section>

<section>
    <div class="title">Projects</div>

    <div class="project">
        <h3>Project One</h3>
        <p>A simple description of your project.</p>
    </div>

    <div class="project">
        <h3>Project Two</h3>
        <p>Another small project description.</p>
    </div>

    <div class="project">
        <h3>Project Three</h3>
        <p>Short details about this project.</p>
    </div>
</section>

<section>
    <div class="title">Contact</div>
    <p>
        If you want to reach me, feel free to send an email at:
        <strong>flexx.mandap@gmail.com</strong>
    </p>
</section>

<footer>
    © {{ date('Y') }} Your Name — All Rights Reserved
</footer>

</body>
</html>
