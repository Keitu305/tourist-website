
let currentSlideIndex = 0;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');
const progressBar = document.getElementById('progressBar');
let autoSlideInterval;
let progressInterval;
const slideDuration = 5000; // 5 seconds

function showSlide(index) {
    // Remove active class from all slides and indicators
    slides.forEach(slide => slide.classList.remove('active'));
    indicators.forEach(indicator => indicator.classList.remove('active'));

    // Add active class to current slide and indicator
    slides[index].classList.add('active');
    indicators[index].classList.add('active');

    currentSlideIndex = index;
    resetProgressBar();
}

function changeSlide(direction) {
    currentSlideIndex += direction;

    if (currentSlideIndex >= slides.length) {
        currentSlideIndex = 0;
    } else if (currentSlideIndex < 0) {
        currentSlideIndex = slides.length - 1;
    }

    showSlide(currentSlideIndex);
}

function currentSlide(index) {
    showSlide(index - 1);
}

function nextSlide() {
    changeSlide(1);
}

function resetProgressBar() {
    progressBar.style.width = '0%';
    clearInterval(progressInterval);
    
    let progress = 0;
    progressInterval = setInterval(() => {
        progress += 100 / (slideDuration / 100);
        progressBar.style.width = progress + '%';
        
        if (progress >= 100) {
            clearInterval(progressInterval);
        }
    }, 100);
}

function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, slideDuration);
    resetProgressBar();
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
    clearInterval(progressInterval);
}

// Initialize slider
document.addEventListener('DOMContentLoaded', function() {
    startAutoSlide();
});

// Pause auto-slide on hover
const sliderContainer = document.querySelector('.slider-container');
sliderContainer.addEventListener('mouseenter', stopAutoSlide);
sliderContainer.addEventListener('mouseleave', startAutoSlide);

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft') {
        changeSlide(-1);
    } else if (e.key === 'ArrowRight') {
        changeSlide(1);
    }
});

// Touch/swipe support for mobile
let touchStartX = 0;
let touchEndX = 0;

sliderContainer.addEventListener('touchstart', function(e) {
    touchStartX = e.changedTouches[0].screenX;
});

sliderContainer.addEventListener('touchend', function(e) {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
});

function handleSwipe() {
    const swipeThreshold = 50;
    const swipeDistance = touchEndX - touchStartX;

    if (Math.abs(swipeDistance) > swipeThreshold) {
        if (swipeDistance > 0) {
            changeSlide(-1); // Swipe right - previous slide
        } else {
            changeSlide(1);  // Swipe left - next slide
        }
    }
}
document.querySelectorAll('.category-card .card-button').forEach(button => {
    button.addEventListener('click', function() {
        const category = this.getAttribute('data-category'); // Get the data-category attribute
        let targetUrl = '';

        if (category === 'restaurants') {
            targetUrl = './images/restaurants.html'; // Link to the new restaurants page
        } else if (category === 'attractions') {
            targetUrl = '../images/attractions.html'; // Assuming you'll create this later
        } else if (category === 'shopping') {
            targetUrl = '/shopping.html'; // Assuming you'll create this later
        } else if (category === 'nightlife') {
            targetUrl = '../images/nightlife.html'; // Assuming you'll create this later
        } else if (category === 'parks-outdoors') {
            targetUrl = '..images/parks-outdoors.html'; // Assuming you'll create this later
        } else if (category === 'arts-culture') {
            targetUrl = '/arts-culture.html'; // Assuming you'll create this later
        }
        // Add more conditions for other buttons, ensure data-category matches your new pages

        if (targetUrl) {
            window.location.href = targetUrl;
        } else {
            console.warn(`No target URL defined for category: ${category}`);
            // Optionally, show an alert or a message
        }
    });
});
