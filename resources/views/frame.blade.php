<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frame Layout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .frame-box {
            background-color: #fde2d3;
            border: 1px solid #fff;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }
        .frame-header {
            background-color: #f28c50;
            color: #fff;
            padding: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4 mb-4">

    <!-- First Frame -->
    <div class="frame-header">First Frame: Name and Address</div>
    <div class="frame-box bg-white text-dark">
        <p>Name: <strong>Rijalul Awal</strong></p>
        <p>Address: 123 Flower Street, Bandung</p>
        <p>Email: Awal@example.com</p>
    </div>

    <!-- Second & Third -->
    <div class="row mt-3">
        <div class="col-md-6 frame-box">
            <p>Second Frame</p>
            <ul class="text-start fw-normal">
                <li>HTML, CSS, JavaScript</li>
                <li>Laravel Framework</li>
                <li>Responsive Design</li>
            </ul>
        </div>
        <div class="col-md-6 frame-box">
            <p>Third Frame</p>
            <ul class="text-start fw-normal">
                <li><a href="https://www.google.com" target="_blank">Google</a></li>
                <li><a href="https://www.github.com" target="_blank">GitHub</a></li>
                <li><a href="https://www.wikipedia.org" target="_blank">Wikipedia</a></li>
            </ul>
        </div>
    </div>

    <!-- Fourth, Fifth, Sixth -->
    <div class="row mt-3">
        <div class="col-md-4 frame-box">
            <p>Fourth Frame</p>
            <marquee>Welcome to my website — Semangat Belajar Web Enterprise nya</marquee>
        </div>
        <div class="col-md-4 frame-box">
            <p>Fifth Frame</p>
            <p><span id="blinkText">Don't forget to submit your task!</span></p>
        </div>
        <div class="col-md-4 frame-box">
            <p>Sixth Frame</p>
            <img src="{{ asset('images/flo1.jpg') }}" alt="Flower" class="img-fluid rounded">
        </div>
    </div>

    <!-- Navigation Button -->
    <div class="text-end mt-4">
        <a href="{{ route('dom') }}" class="btn btn-primary">Next →</a>
    </div>

</div>

<script>
    // Efek blinking text di Fifth Frame
    setInterval(() => {
        const blink = document.getElementById('blinkText');
        blink.style.visibility = (blink.style.visibility === 'hidden') ? 'visible' : 'hidden';
    }, 600);
</script>

</body>
</html>
