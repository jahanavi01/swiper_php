<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Swiper No Loop</title>

<style>
    body {
        background: #f4f4f4;
        font-family: Arial;
        margin: 0;
        padding: 0;
    }

    .heading {
        text-align: center;
        font-size: 40px;
        font-weight: 700;
        margin-top: 30px;
    }

    .swiper-container {
        width: 92%;
        margin: 40px auto;
        background: #777;
        padding: 35px 0;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .swiper-track {
        display: flex;
        gap: 30px;
        transition: transform 0.35s ease;
    }

    .card {
        width: 190px;
        min-width: 190px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.25);
    }

    .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .card p {
        padding: 12px;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 0;
    }

    /* Swiper arrows */
    .nav-btn {
        width: 48px;
        height: 48px;
        background: white;
        border-radius: 50%;
        box-shadow: 0px 3px 6px rgba(0,0,0,0.3);
        display: flex;
        justify-content: center;
        align-items: center;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 22px;
        user-select: none;
        z-index: 10;
    }

    .nav-btn.disabled {
        opacity: 0.4;
        pointer-events: none;
    }

    .left-btn { left: 10px; }
    .right-btn { right: 10px; }

    /* Download icon button */
    .download-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 10px 12px 14px;
        padding: 10px;
        background: #007bff;
        border-radius: 6px;
        cursor: pointer;
        border: none;
        width: calc(100% - 24px);
    }

    .download-btn:hover {
        background: #0056c7;
    }
</style>
</head>

<body>

<h1 class="heading">My Swiper Component</h1>

<div class="swiper-container">

    <div class="nav-btn left-btn disabled" id="leftBtn">&#8249;</div>
    <div class="nav-btn right-btn" id="rightBtn">&#8250;</div>

    <div class="swiper-track" id="track">

        @foreach($cards as $c)
            <div class="card">

                <img src="{{ $c['download_url'] }}" alt="image">

                <p>{{ $c['author'] }}</p>

                <!-- ✅ Download button with icon only -->
                <button class="download-btn"
                        onclick="downloadImage('{{ $c['download_url'] }}', 'image_{{ $c['id'] }}.jpg')">
                    
                    <!-- SVG Download Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         width="20" height="20" 
                         fill="white" 
                         viewBox="0 0 16 16">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5h14V10.4a.5.5 0 0 1 1 0v2.5A1.5 1.5 0 0 1 14.5 14H1.5A1.5 1.5 0 0 1 0 12.9V10.4a.5.5 0 0 1 .5-.5z"/>
                        <path d="M7.646 10.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 1 0-.708-.708L8.5 9.293V1.5a.5.5 0 0 0-1 0v7.793L5.354 7.146a.5.5 0 1 0-.708.708l3 3z"/>
                    </svg>

                </button>
            </div>
        @endforeach

    </div>
</div>

<script>
    // ✅ Forced Download Function (Prevent Image Opening)
    async function downloadImage(url, filename) {
        try {
            const response = await fetch(url, { mode: "cors" });
            const blob = await response.blob();
            const objectUrl = URL.createObjectURL(blob);

            const a = document.createElement("a");
            a.href = objectUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();

            URL.revokeObjectURL(objectUrl);
        } catch (error) {
            alert("Download failed!");
            console.error(error);
        }
    }

    // ✅ Swiper Logic
    let track = document.getElementById("track");
    let leftBtn = document.getElementById("leftBtn");
    let rightBtn = document.getElementById("rightBtn");

    let cardWidth = 220; 
    let total = {{ count($cards) }};
    let visibleCount = Math.floor((window.innerWidth * 0.92) / cardWidth);

    let maxIndex = total - visibleCount;
    let index = 0;

    function updateButtons() {
        leftBtn.classList.toggle("disabled", index === 0);
        rightBtn.classList.toggle("disabled", index === maxIndex);
    }

    rightBtn.onclick = function () {
        if (index < maxIndex) {
            index++;
            track.style.transform = `translateX(-${index * cardWidth}px)`;
            updateButtons();
        }
    };

    leftBtn.onclick = function () {
        if (index > 0) {
            index--;
            track.style.transform = `translateX(-${index * cardWidth}px)`;
            updateButtons();
        }
    };

    updateButtons();
</script>

</body>
</html>
