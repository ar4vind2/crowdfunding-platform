const slides = document.querySelector('.slides');
const slide = document.querySelectorAll('.slide');
const prev = document.querySelector('.prev');
const next = document.querySelector('.next');

let index = 0;
const totalSlides = slide.length;

function updateSlidePosition() {
    slides.style.transform = `translateX(${-index * 100}%)`;
}

function nextSlide() {
    index = (index + 1) % totalSlides;
    updateSlidePosition();
}

function prevSlide() {
    index = (index - 1 + totalSlides) % totalSlides;
    updateSlidePosition();
}

// Button event listeners
next.addEventListener('click', nextSlide);
prev.addEventListener('click', prevSlide);
