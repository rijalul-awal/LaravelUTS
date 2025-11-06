<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal No 2: Document Object Model</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            padding: 30px;
        }

        .flower-container img {
            width: 180px;
            height: 130px;
            object-fit: cover;
            margin: 5px;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .flower-container img:hover {
            border: 2px solid #f39c12;
        }

        .basket {
            border: 2px solid #ccc;
            padding: 15px;
            min-height: 160px;
            background-color: #fff;
        }

        .basket img {
            width: 120px;
            height: 90px;
            margin: 5px;
            cursor: pointer;
        }

        .controls button {
            margin: 5px;
        }

        p {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>

    <div class="container">

        <h4 class="text-primary fw-bold mb-3">Soal No 2: Document Object Model</h4>

        <!-- Bagian atas: gambar bunga -->
        <div class="flower-container d-flex justify-content-center flex-wrap mb-4">
            <img src="{{ asset('images/flo1.jpg') }}" alt="Bunga 1" class="flower">
            <img src="{{ asset('images/flo2.jpg') }}" alt="Bunga 2" class="flower">
            <img src="{{ asset('images/flo3.jpg') }}" alt="Bunga 3" class="flower">
        </div>

        <!-- Paragraf teks -->
        <p id="text" class="text-center">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>

        <!-- Tombol ubah warna -->
        <div class="controls text-center mb-3">
            <button id="changeTextColor" class="btn btn-outline-primary">Change Text Color</button>
            <button id="changeBgColor" class="btn btn-outline-warning">Change Background Color</button>
        </div>

        <!-- Teks jumlah bunga -->
        <p id="countText" class="text-center fw-semibold">The flower basket currently contains 0 flowers.</p>

        <!-- Area keranjang bunga -->
        <div id="basket" class="basket d-flex flex-wrap justify-content-center mb-4"></div>

        <!-- Tombol Back -->
        <div class="text-center">
            <a href="{{ route('frame') }}" class="btn btn-secondary">&laquo; Back</a>
        </div>

    </div>

    <script>
        const flowers = document.querySelectorAll('.flower');
        const basket = document.getElementById('basket');
        const countText = document.getElementById('countText');
        const text = document.getElementById('text');
        const btnText = document.getElementById('changeTextColor');
        const btnBg = document.getElementById('changeBgColor');

        let flowerCount = 0;

        flowers.forEach(flower => {
            flower.addEventListener('click', () => {
                const clone = flower.cloneNode(true);
                clone.addEventListener('click', () => {
                    basket.removeChild(clone);
                    flowerCount--;
                    updateCount();
                });
                basket.appendChild(clone);
                flowerCount++;
                updateCount();
            });
        });

        function updateCount() {
            countText.textContent = `The flower basket currently contains ${flowerCount} flower${flowerCount !== 1 ? 's' : ''}.`;
        }

        btnText.addEventListener('click', () => {
            const color = prompt("Input your text color:");
            if (color) text.style.color = color;
        });

        btnBg.addEventListener('click', () => {
            const color = prompt("Input your background color:");
            if (color) document.body.style.backgroundColor = color;
        });
    </script>

</body>
</html>
