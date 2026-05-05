<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Signage - {{ $screen->name }}</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            background-color: #000;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #slides-container {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            padding: 2rem;
            box-sizing: border-box;
            text-align: center;
        }

        .slide.active {
            opacity: 1;
        }

        .slide h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .slide p {
            font-size: 2rem;
            max-width: 80%;
            line-height: 1.5;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .slide img {
            max-width: 80%;
            max-height: 50vh;
            object-fit: contain;
            margin-top: 2rem;
            border-radius: 10px;
        }

        .web-tag {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: #e74c3c;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        #blocked-message {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
            background: #1a1a1a;
        }

        #blocked-message h1 {
            color: #e74c3c;
            font-size: 5rem;
        }
        
        #loading {
            font-size: 2rem;
            color: #aaa;
        }
    </style>
</head>
<body>

    <div id="loading">Carregant contingut...</div>

    <div id="blocked-message">
        <h1>Fora de servei</h1>
        <p>Aquesta pantalla està temporalment bloquejada.</p>
    </div>

    <div id="slides-container"></div>

    <script>
        const screenId = {{ $screen->id }};
        const apiUrl = `/api/screens/${screenId}/data`;
        let slides = [];
        let currentIndex = 0;
        let slideInterval;
        const SLIDE_DURATION = 8000; // 8 segons per diapositiva

        async function fetchSlides() {
            try {
                const response = await fetch(apiUrl);
                const data = await response.json();

                const loadingEl = document.getElementById('loading');
                const blockedEl = document.getElementById('blocked-message');
                const containerEl = document.getElementById('slides-container');

                if (loadingEl) loadingEl.style.display = 'none';

                if (data.status === 'blocked') {
                    blockedEl.style.display = 'flex';
                    containerEl.style.display = 'none';
                    clearInterval(slideInterval);
                    return;
                }

                blockedEl.style.display = 'none';
                containerEl.style.display = 'block';

                // Si les dades han canviat (comprovació bàsica), actualitzem i reiniciem
                if (JSON.stringify(slides) !== JSON.stringify(data.slides)) {
                    slides = data.slides;
                    renderSlides();
                    currentIndex = 0;
                    showSlide(currentIndex);
                    startSlideshow();
                }

            } catch (error) {
                console.error("Error fetching slides:", error);
            }
        }

        function renderSlides() {
            const container = document.getElementById('slides-container');
            container.innerHTML = '';

            if (slides.length === 0) {
                container.innerHTML = '<div class="slide active"><h1>Sense contingut</h1><p>No hi ha res per mostrar en aquesta pantalla.</p></div>';
                return;
            }

            slides.forEach((slide, index) => {
                const slideDiv = document.createElement('div');
                slideDiv.className = `slide ${index === 0 ? 'active' : ''}`;
                
                let html = '';
                if (slide.type === 'web') {
                    html += `<div class="web-tag">Notícia Web</div>`;
                }
                
                html += `<h1>${slide.title}</h1>`;
                
                if (slide.content) {
                    html += `<p>${slide.content}</p>`;
                }
                
                if (slide.image) {
                    html += `<img src="${slide.image}" alt="Imatge">`;
                }

                slideDiv.innerHTML = html;
                container.appendChild(slideDiv);
            });
        }

        function showSlide(index) {
            if (slides.length === 0) return;
            
            const slideEls = document.querySelectorAll('.slide');
            slideEls.forEach(el => el.classList.remove('active'));
            
            if (slideEls[index]) {
                slideEls[index].classList.add('active');
            }
        }

        function nextSlide() {
            if (slides.length <= 1) return;
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }

        function startSlideshow() {
            clearInterval(slideInterval);
            if (slides.length > 1) {
                slideInterval = setInterval(nextSlide, SLIDE_DURATION);
            }
        }

        // Fetch inicial
        fetchSlides();

        // Refrescar dades cada minut per detectar canvis o bloquejos
        setInterval(fetchSlides, 60000);

    </script>
</body>
</html>
