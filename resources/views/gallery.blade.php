<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>IT-EL Midterm</title>
</head>
<body>
    <nav>
        <div class="nav-container">
            <h2 class="logo">Dakoykoy, Jhon Michael</h2>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="cv">CV</a></li>
                <li><a href="gallery"class="active">Gallery</a></li>
            </ul>
        </div>
    </nav>
      <div class="container">
    <h1>My Gallery</h1>
    <div class="gallery-grid">
   <img src="{{ asset('images/me1.jfif') }}" alt="Photo 1">
    <img src="{{ asset('images/me2.jfif') }}" alt="Photo 2">
    <img src="{{ asset('images/me3.jfif') }}" alt="Photo 3">
    <img src="{{ asset('images/me4.jfif') }}" alt="Photo 4">
    <img src="{{ asset('images/me5.jfif') }}" alt="Photo 5">
    <img src="{{ asset('images/me6.jfif') }}" alt="Photo 6">
    <img src="{{ asset('images/me7.jfif') }}" alt="Photo 7">
    <img src="{{ asset('images/me8.jfif') }}" alt="Photo 8">
    <img src="{{ asset('images/me9.jfif') }}" alt="Photo 9">
    <img src="{{ asset('images/me10.jfif') }}" alt="Photo 10">
    <img src="{{ asset('images/me11.jfif') }}" alt="Photo 11">
    <img src="{{ asset('images/me12.jfif') }}" alt="Photo 12">
    <img src="{{ asset('images/me13.jfif') }}" alt="Photo 13">
    <img src="{{ asset('images/me14.jfif') }}" alt="Photo 14">
    <img src="{{ asset('images/me15.jfif') }}" alt="Photo 15">
</div>
</body>
</html>