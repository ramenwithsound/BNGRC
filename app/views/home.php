<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BNGRC — Système de Gestion des Crises et Dons">
    <title>BNGRC — Accueil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        .carousel-container {
            position: relative;
            width: 100%;
            height: 90vh;
            overflow: hidden;
        }

        .carousel-slides {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
            background-size: cover;
            background-position: center;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        /* Overlay gradient sombre */
        .carousel-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.4) 0%, rgba(0, 0, 0, 0.2) 100%);
            z-index: 1;
        }

        /* Texte BNGRC */
        .carousel-content {
            position: absolute;
            top: 50%;
            left: 60px;
            transform: translateY(-50%);
            z-index: 2;
            color: white;
        }

        .carousel-title {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1;
            text-shadow: 3px 6px 12px rgba(0, 0, 0, 0.6);
            margin-bottom: 15px;
            letter-spacing: -0.02em;
        }

        .carousel-subtitle {
            font-size: 0.95rem;
            font-weight: 500;
            text-shadow: 1px 2px 4px rgba(0, 0, 0, 0.5);
            opacity: 0.95;
            max-width: 400px;
            line-height: 1.4;
        }

        /* Navigation points */
        .carousel-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 3;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.7);
        }

        .dot.active {
            background-color: white;
            width: 30px;
            border-radius: 6px;
        }

        .dot:hover {
            background-color: rgba(255, 255, 255, 0.8);
        }

        /* Boutons navigation */
        .carousel-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 3;
            pointer-events: none;
        }

        .carousel-btn {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
            pointer-events: auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .carousel-btn:hover {
            background-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        .carousel-btn:active {
            transform: scale(0.95);
        }

        /* Bouton Entrée */
        .enter-btn {
            position: absolute;
            bottom: 30px;
            right: 60px;
            z-index: 3;
            padding: 14px 40px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.4);
        }

        .enter-btn:hover {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 58, 138, 0.5);
        }

        .enter-btn:active {
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .carousel-title {
                font-size: 3rem;
            }

            .carousel-subtitle {
                font-size: 0.85rem;
            }

            .carousel-content {
                left: 30px;
            }

            .carousel-dots {
                bottom: 100px;
            }

            .enter-btn {
                bottom: 40px;
                right: 30px;
                padding: 12px 30px;
                font-size: 0.9rem;
            }

            .carousel-btn {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .carousel-nav {
                padding: 0 15px;
            }
        }

        @media (max-width: 480px) {
            .carousel-title {
                font-size: 2rem;
            }

            .carousel-subtitle {
                font-size: 0.75rem;
                max-width: 280px;
            }

            .carousel-content {
                left: 20px;
            }

            .carousel-dots {
                bottom: 90px;
                gap: 8px;
            }

            .dot {
                width: 10px;
                height: 10px;
            }

            .dot.active {
                width: 24px;
            }

            .enter-btn {
                bottom: 30px;
                right: 20px;
                padding: 10px 20px;
                font-size: 0.8rem;
            }

            .carousel-btn {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }

            .carousel-nav {
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>
    <div class="carousel-container">
        <!-- Slides -->
        <div class="carousel-slides" id="carouselSlides">
            <?php foreach ($images as $index => $image): ?>
                <div class="carousel-slide <?= $index === 0 ? 'active' : '' ?>" 
                     style="background-image: url('<?= htmlspecialchars($image) ?>');">
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Contenu texte -->
        <div class="carousel-content">
            <div class="carousel-title">BNGRC</div>
            <div class="carousel-subtitle">Bureau National de Gestion des Risques et des Crises</div>
        </div>

        <!-- Navigation boutons -->
        <div class="carousel-nav">
            <button class="carousel-btn" id="prevBtn" onclick="previousSlide()">❮</button>
            <button class="carousel-btn" id="nextBtn" onclick="nextSlide()">❯</button>
        </div>

        <!-- Points de navigation -->
        <div class="carousel-dots" id="dots">
            <?php foreach ($images as $index => $image): ?>
                <div class="dot <?= $index === 0 ? 'active' : '' ?>" 
                     onclick="currentSlide(<?= $index ?>)"></div>
            <?php endforeach; ?>
        </div>

        <!-- Bouton Entrée -->
        <a href="/attribution" class="enter-btn">
            Accéder à l'application
            <span>→</span>
        </a>
    </div>

    <script>
        let currentIndex = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = slides.length;
        let autoPlayInterval;

        function showSlide(index) {
            // Boucler les indices
            if (index >= totalSlides) currentIndex = 0;
            if (index < 0) currentIndex = totalSlides - 1;

            // Mettre à jour l'affichage des slides
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slides[currentIndex].classList.add('active');
            dots[currentIndex].classList.add('active');
        }

        function nextSlide() {
            currentIndex++;
            showSlide(currentIndex);
            resetAutoPlay();
        }

        function previousSlide() {
            currentIndex--;
            showSlide(currentIndex);
            resetAutoPlay();
        }

        function currentSlide(index) {
            currentIndex = index;
            showSlide(currentIndex);
            resetAutoPlay();
        }

        function autoPlay() {
            currentIndex++;
            showSlide(currentIndex);
        }

        function startAutoPlay() {
            autoPlayInterval = setInterval(autoPlay, 6000); // Changement tous les 6 secondes
        }

        function resetAutoPlay() {
            clearInterval(autoPlayInterval);
            startAutoPlay();
        }

        // Démarrer le carousel au chargement
        window.addEventListener('load', () => {
            showSlide(currentIndex);
            startAutoPlay();
        });

        // Pause au survol (optionnel)
        document.querySelector('.carousel-container').addEventListener('mouseenter', () => {
            clearInterval(autoPlayInterval);
        });

        document.querySelector('.carousel-container').addEventListener('mouseleave', () => {
            startAutoPlay();
        });
    </script>
</body>
</html>
