<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>IT-EL Midterm | Home</title>
</head>
<body>
    <nav>
        <div class="nav-container">
            <h2 class="logo">Dakoykoy, Jhon Michael</h2>
            <ul class="nav-links">
                <li><a href="/" class="active">Home</a></li>
                <li><a href="cv">CV</a></li>
                <li><a href="gallery">Gallery</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1>Welcome to My IT-EL Midterm Project 💻</h1>
        <p class="intro">
            This website demonstrates basic Laravel routing and templating, styled with a soft pink theme for a modern aesthetic.
        </p>

        <section class="info-section">
            <h2>What is Laravel?</h2>
            <p>
                Laravel is a free, open-source PHP web framework that helps developers build web applications easily
                by providing a structured starting point and handling common tasks like routing, database access, and authentication.
            </p>
        </section>

        <section class="guide-section">
            <h2>Setup Guide using Herd</h2>
            <ol class="setup-list">
                <li>Download Herd</li>
                <li>Run Herd</li>
                <li>Activate Services</li>
                <li>Open your CLI of choice</li>
                <li>Type <code>cd Herd</code></li>
                <li>Type <code>laravel new [your project name]</code></li>
                <li>Configure your desired settings</li>
            </ol>
            <p class="done-text">🎉 Done! Your Laravel project is ready.</p>
        </section>
    </div>
</body>
</html>
