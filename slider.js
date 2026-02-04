let currentIdx = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.dot');

function showHeroSlide(index) {
    // Wrap around logic
    if (index >= slides.length) index = 0;
    if (index < 0) index = slides.length - 1;
    currentIdx = index;

    // Reset classes
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    // Set active
    slides[currentIdx].classList.add('active');
    dots[currentIdx].classList.add('active');
}

// Automatic Transition
let slideInterval = setInterval(() => {
    showHeroSlide(currentIdx + 1);
}, 5000);

// Manual Dot Navigation
function currentSlide(index) {
    clearInterval(slideInterval); // Stop auto-slide when user clicks
    showHeroSlide(index);
    // Restart interval
    slideInterval = setInterval(() => {
        showHeroSlide(currentIdx + 1);
    }, 5000);
}


// Function to handle reveal on scroll
const revealOnScroll = () => {
    const reveals = document.querySelectorAll('.reveal-left, .reveal-right');
    
    reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const revealPoint = 100;

        if (elementTop < windowHeight - revealPoint) {
            element.classList.add('reveal-active');
        }
    });
};

// Listen for scroll events
window.addEventListener('scroll', revealOnScroll);

// Check once on load in case the section is already visible
window.addEventListener('load', revealOnScroll);

// Add this to your existing scroll reveal logic in slider.js
const revealUp = () => {
    const reveals = document.querySelectorAll('.reveal-up');
    reveals.forEach(el => {
        const windowHeight = window.innerHeight;
        const revealTop = el.getBoundingClientRect().top;
        if (revealTop < windowHeight - 100) {
            el.classList.add('reveal-active');
        }
    });
};

window.addEventListener('scroll', revealUp);

let reviewIndex = 0;
const reviews = document.querySelectorAll('.testimonial-card');
const dot = document.querySelectorAll('.dot');

function showReview(n) {
    reviews.forEach(r => r.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    
    reviewIndex = (n + reviews.length) % reviews.length;
    
    reviews[reviewIndex].classList.add('active');
    dot[reviewIndex].classList.add('active');
}

function currentReview(n) {
    showReview(n);
}

// Auto-advance reviews every 5 seconds
setInterval(() => {
    reviewIndex++;
    showReview(reviewIndex);
}, 5000);

// Simple Reveal Animation
const observerOptions = {
    threshold: 0.2
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, observerOptions);

// Target all content blocks
document.querySelectorAll('.fade-in, .reveal-img').forEach((el) => {
    observer.observe(el);
});