<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VSHOP</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <div class="logo">VSHOP</div>
                <ul class="nav-menu">
                    <li><a href="#popular">인기 상품</a></li>
                    <li><a href="#set">세트스킨</a></li>
                    <li><a href="#single">단품</a></li>
                    <li><a href="#limited">한정판</a></li>
                </ul>
            </div>
            <button class="login-btn"><a href="login.php">로그인</a></button>
            <button class="signup-btn"><a href="signup.php">회원가입</a></button>
        </div>
    </nav>

    <!-- 캐러셀 -->
    <div class="carousel-container">
        <div class="carousel">
            <button class="carousel-btn prev" onclick="moveSlide(-1)">←</button>
            <button class="carousel-btn next" onclick="moveSlide(1)">→</button>
            
            <div class="carousel-track" id="carouselTrack">
                <div class="carousel-slide">
                    <img src="img/champions21.jpg" alt="슬라이드 1">
                    <div class="slide-overlay">
                        <div class="slide-title">챔피언스 2021</div>
                        <div class="slide-description">한정판 특가 진행중</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="img/champions22.jpg" alt="슬라이드 2">
                    <div class="slide-overlay">
                        <div class="slide-title">챔피언스 2022</div>
                        <div class="slide-description">지금 바로 만나보세요</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="img/champions23.jpg" alt="슬라이드 3">
                    <div class="slide-overlay">
                        <div class="slide-title">챔피언스 2023</div>
                        <div class="slide-description">놓치지 마세요</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="img/champions24.jpg" alt="슬라이드 4">
                    <div class="slide-overlay">
                        <div class="slide-title">챔피언스 2024</div>
                        <div class="slide-description">최고의 퀄리티를 경험하세요</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="img/champions25.jpg" alt="슬라이드 5">
                    <div class="slide-overlay">
                        <div class="slide-title">챔피언스 2025</div>
                        <div class="slide-description">최대 70% 할인 혜택</div>
                    </div>
                </div>
            </div>

            <div class="carousel-indicators">
                <span class="indicator active" onclick="goToSlide(0)"></span>
                <span class="indicator" onclick="goToSlide(1)"></span>
                <span class="indicator" onclick="goToSlide(2)"></span>
                <span class="indicator" onclick="goToSlide(3)"></span>
                <span class="indicator" onclick="goToSlide(4)"></span>
            </div>
        </div>
    </div>

    <!-- 콘텐츠 영역 -->
    <div class="content">
        <h2 class="section-title">🔥 인기 상품</h2>
        <div class="product-grid">
            <div class="product-card">
                <div class="product-image">레전더리 스킨</div>
                <div class="product-info">
                    <div class="product-name">드래곤 슬레이어 세트</div>
                    <div class="product-price">₩29,900</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">에픽 스킨</div>
                <div class="product-info">
                    <div class="product-name">사이버펑크 컬렉션</div>
                    <div class="product-price">₩19,900</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">레어 스킨</div>
                <div class="product-info">
                    <div class="product-name">나이트 워리어 팩</div>
                    <div class="product-price">₩14,900</div>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">한정판</div>
                <div class="product-info">
                    <div class="product-name">골든 에디션</div>
                    <div class="product-price">₩49,900</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');
        const totalSlides = slides.length;

        function updateCarousel() {
            const track = document.getElementById('carouselTrack');
            track.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentSlide);
            });
        }

        function moveSlide(direction) {
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = totalSlides - 1;
            if (currentSlide >= totalSlides) currentSlide = 0;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        // 자동 슬라이드
        setInterval(() => {
            moveSlide(1);
        }, 5000);
    </script>
</body>
</html>