// Join Us Pop-up

function openJoinForm() {
    document.getElementById("joinModal").style.display = "flex";
}

function closeJoinForm() {
    document.getElementById("joinModal").style.display = "none";
}


// Close the pop-up when clicking outside it

window.onclick = function(event) {

    const modal = document.getElementById("joinModal");

    if (event.target === modal) {
        modal.style.display = "none";
    }

};


// Cookie Notification

function acceptCookies() {
    document.getElementById("cookieBox").style.display = "none";

    localStorage.setItem("cookiesAccepted", "true");
}


// Check if cookies were already accepted

window.onload = function() {

    if (localStorage.getItem("cookiesAccepted") === "true") {
        document.getElementById("cookieBox").style.display = "none";
    }

};


// Renewable Energy Carousel

let currentSlide = 0;

function showSlide(index) {

    const slides = document.querySelectorAll(".slide");

    if (index >= slides.length) {
        currentSlide = 0;
    }

    if (index < 0) {
        currentSlide = slides.length - 1;
    }

    slides.forEach(function(slide) {
        slide.classList.remove("active");
    });

    slides[currentSlide].classList.add("active");
}


function changeSlide(direction) {

    currentSlide += direction;

    showSlide(currentSlide);
}


// Automatically change slides every 5 seconds

setInterval(function() {

    currentSlide++;

    showSlide(currentSlide);

}, 5000);