
        document.addEventListener('DOMContentLoaded', () => {
            const bannercarousel = document.getElementById('bannercarousel');
            const slides = document.querySelectorAll('.bannercarousel-slide');
            const prevBtn = document.getElementById('prev');
            const nextBtn = document.getElementById('next');
            const indicatorsContainer = document.getElementById('indicators');
            
            let currentIndex = 0;
            let interval;
            let startX;
            let isDragging = false;
            
            // Clone first and last slides for infinite effect
            const firstSlideClone = slides[0].cloneNode(true);
            const lastSlideClone = slides[slides.length - 1].cloneNode(true);
            
            bannercarousel.appendChild(firstSlideClone);
            bannercarousel.insertBefore(lastSlideClone, slides[0]);
            
            // Update slides after cloning
            const updatedSlides = document.querySelectorAll('.bannercarousel-slide');
            
            // Set initial position
            bannercarousel.style.transform = `translateX(-${100}%)`;
            
            // Create indicators
            for (let i = 0; i < slides.length; i++) {
                const bannerindicator = document.createElement('div');
                bannerindicator.classList.add('bannerindicator');
                if (i === 0) bannerindicator.classList.add('active');
                bannerindicator.addEventListener('click', () => {
                    goToSlide(i);
                });
                indicatorsContainer.appendChild(bannerindicator);
            }
            
            const indicators = document.querySelectorAll('.bannerindicator');
            
            function updateIndicators() {
                indicators.forEach((bannerindicator, index) => {
                    bannerindicator.classList.remove('active');
                    if (index === currentIndex) {
                        bannerindicator.classList.add('active');
                    }
                });
            }
            
            function goToSlide(index) {
                clearInterval(interval);
                currentIndex = index;
                updateIndicators();
                bannercarousel.style.transition = 'transform 0.5s ease-in-out';
                bannercarousel.style.transform = `translateX(-${(index + 1) * 100}%)`;
                startAutoSlide();
            }
            
            function nextSlide() {
                if (currentIndex >= slides.length - 1) {
                    // Jump to first slide (clone) without transition
                    bannercarousel.style.transition = 'none';
                    bannercarousel.style.transform = `translateX(-${100}%)`;
                    
                    // Force reflow
                    bannercarousel.offsetHeight;
                    
                    // Reset index and continue with transition
                    currentIndex = 0;
                    setTimeout(() => {
                        bannercarousel.style.transition = 'transform 0.5s ease-in-out';
                        bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                    }, 10);
                } else {
                    currentIndex++;
                    bannercarousel.style.transition = 'transform 0.5s ease-in-out';
                    bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                }
                updateIndicators();
            }
            
            function prevSlide() {
                if (currentIndex <= 0) {
                    // Jump to last slide (clone) without transition
                    bannercarousel.style.transition = 'none';
                    bannercarousel.style.transform = `translateX(-${slides.length * 100}%)`;
                    
                    // Force reflow
                    bannercarousel.offsetHeight;
                    
                    // Reset index and continue with transition
                    currentIndex = slides.length - 1;
                    setTimeout(() => {
                        bannercarousel.style.transition = 'transform 0.5s ease-in-out';
                        bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                    }, 10);
                } else {
                    currentIndex--;
                    bannercarousel.style.transition = 'transform 0.5s ease-in-out';
                    bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                }
                updateIndicators();
            }
            
            function startAutoSlide() {
                interval = setInterval(nextSlide, 5000);
            }
            
            // Handle touch events for mobile
            bannercarousel.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                isDragging = true;
                clearInterval(interval);
            });
            
            bannercarousel.addEventListener('touchmove', (e) => {
                if (!isDragging) return;
                
                const currentX = e.touches[0].clientX;
                const diff = startX - currentX;
                
                // Prevent overscrolling
                const offset = -((currentIndex + 1) * 100) - (diff / bannercarousel.clientWidth * 100);
                
                bannercarousel.style.transition = 'none';
                bannercarousel.style.transform = `translateX(${offset}%)`;
            });
            
            bannercarousel.addEventListener('touchend', (e) => {
                if (!isDragging) return;
                
                isDragging = false;
                const currentX = e.changedTouches[0].clientX;
                const diff = startX - currentX;
                
                // Threshold for slide change (30px or 10% of container width)
                const threshold = Math.max(30, bannercarousel.clientWidth * 0.1);
                
                if (diff > threshold) {
                    nextSlide();
                } else if (diff < -threshold) {
                    prevSlide();
                } else {
                    // Return to original position
                    bannercarousel.style.transition = 'transform 0.3s ease-in-out';
                    bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                }
                
                startAutoSlide();
            });
            
            // Handle button clicks
            nextBtn.addEventListener('click', () => {
                clearInterval(interval);
                nextSlide();
                startAutoSlide();
            });
            
            prevBtn.addEventListener('click', () => {
                clearInterval(interval);
                prevSlide();
                startAutoSlide();
            });
            
            // Start automatic sliding
            startAutoSlide();
            
            // Handle animation end for infinite loop
            bannercarousel.addEventListener('transitionend', () => {
                // If we're at the cloned last slide, jump to the real last slide
                if (currentIndex === -1) {
                    bannercarousel.style.transition = 'none';
                    currentIndex = slides.length - 1;
                    bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                }
                
                // If we're at the cloned first slide, jump to the real first slide
                if (currentIndex === slides.length) {
                    bannercarousel.style.transition = 'none';
                    currentIndex = 0;
                    bannercarousel.style.transform = `translateX(-${(currentIndex + 1) * 100}%)`;
                }
            });
        });
