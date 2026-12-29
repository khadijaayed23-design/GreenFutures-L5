// Join Us Pop-up

function openJoinForm() {

    const modal = document.getElementById("joinModal");

    if (modal) {
        modal.style.display = "flex";
    } else {
        window.location.href = "index.php#join";
    }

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

window.addEventListener("load", function () {

    const cookieBox =
        document.getElementById("cookieBox");

    if (
        cookieBox &&
        localStorage.getItem("cookiesAccepted") === "true"
    ) {
        cookieBox.style.display = "none";
    }

});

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

if (document.querySelectorAll(".slide").length > 1) {

    setInterval(function () {

        changeSlide(1);

    }, 5000);

}

document.addEventListener("DOMContentLoaded", function () {

    // MOBILE MENU

    const menuToggle = document.getElementById("menuToggle");
    const mainNav = document.getElementById("mainNav");

    if (menuToggle && mainNav) {

        menuToggle.addEventListener("click", function () {

            mainNav.classList.toggle("active");

            const isOpen = mainNav.classList.contains("active");

            menuToggle.setAttribute("aria-expanded", isOpen);

            menuToggle.textContent = isOpen ? "✕" : "☰";

            
const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

if (menuToggle && mainNav) {

    menuToggle.addEventListener("click", function () {

        const isOpen = mainNav.classList.toggle("menu-open");

        menuToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );

        menuToggle.textContent = isOpen ? "✕" : "☰";

    });

    mainNav.querySelectorAll("a").forEach(function (link) {

        link.addEventListener("click", function () {

            mainNav.classList.remove("menu-open");

            menuToggle.setAttribute("aria-expanded", "false");

            menuToggle.textContent = "☰";

        });

    });

}


        });

        mainNav.querySelectorAll("a").forEach(function (link) {

            link.addEventListener("click", function () {

                mainNav.classList.remove("active");

                menuToggle.setAttribute("aria-expanded", "false");

                menuToggle.textContent = "☰";

            });

        });

    }


    // COOKIE NOTICE

    const cookieNotice = document.getElementById("cookieNotice");

    if (cookieNotice) {

        const acceptCookies = document.getElementById("acceptCookies");

        if (!localStorage.getItem("greenFuturesCookiesAccepted")) {

            cookieNotice.style.display = "block";

        }

        if (acceptCookies) {

            acceptCookies.addEventListener("click", function () {

                localStorage.setItem(
                    "greenFuturesCookiesAccepted",
                    "true"
                );

                cookieNotice.style.display = "none";

            });

        }

    }


    // PROJECT CAROUSEL

    const carousel = document.getElementById("projectCarousel");

    if (carousel) {

        const slides = carousel.querySelectorAll(".project-slide");

        if (slides.length > 0) {

            let currentSlide = 0;

            function showSlide(index) {

                slides.forEach(function (slide) {
                    slide.classList.remove("active");
                });

                slides[index].classList.add("active");

            }

            const nextButton = document.getElementById("nextSlide");

            const previousButton =
                document.getElementById("previousSlide");

            if (nextButton) {

                nextButton.addEventListener("click", function () {

                    currentSlide = (currentSlide + 1) % slides.length;

                    showSlide(currentSlide);

                });

            }

            if (previousButton) {

                previousButton.addEventListener("click", function () {

                    currentSlide =
                        (currentSlide - 1 + slides.length) % slides.length;

                    showSlide(currentSlide);

                });

            }

            // Start automatic carousel only when slides exist.

            if (slides.length > 1) {

                setInterval(function () {

                    currentSlide = (currentSlide + 1) % slides.length;

                    showSlide(currentSlide);

                }, 5000);

            }

        }

    }


//     function openJoinForm() {
//     document.getElementById("joinModal").style.display = "flex";
// }

// function closeJoinForm() {
//     document.getElementById("joinModal").style.display = "none";
// }


// // Close the pop-up when clicking outside it

// window.onclick = function(event) {

//     const modal = document.getElementById("joinModal");

//     if (event.target === modal) {
//         modal.style.display = "none";
//     }

// };


// // Cookie Notification

// function acceptCookies() {
//     document.getElementById("cookieBox").style.display = "none";

//     localStorage.setItem("cookiesAccepted", "true");
// }


// // Check if cookies were already accepted

// window.onload = function() {

//     if (localStorage.getItem("cookiesAccepted") === "true") {
//         document.getElementById("cookieBox").style.display = "none";
//     }

// };


// // Renewable Energy Carousel

// let currentSlide = 0;

// function showSlide(index) {

//     const slides = document.querySelectorAll(".slide");

//     if (index >= slides.length) {
//         currentSlide = 0;
//     }

//     if (index < 0) {
//         currentSlide = slides.length - 1;
//     }

//     slides.forEach(function(slide) {
//         slide.classList.remove("active");
//     });

//     slides[currentSlide].classList.add("active");
// }


// function changeSlide(direction) {

//     currentSlide += direction;

//     showSlide(currentSlide);
// }


// // Automatically change slides every 5 seconds

// setInterval(function() {

//     currentSlide++;

//     showSlide(currentSlide);

// }, 5000);

});

if (
    window.location.hash === "#join" &&
    document.getElementById("joinModal")
) {
    openJoinForm();
}


const cookieBox = document.getElementById("cookieBox");
const acceptCookies = document.getElementById("acceptCookies");

if (cookieBox && acceptCookies) {

    try {
        cookieBox.hidden =
            localStorage.getItem("greenFuturesCookiesAccepted") === "yes";
    } catch (error) {
        cookieBox.hidden = false;
    }

    acceptCookies.addEventListener("click", function () {
        try {
            localStorage.setItem(
                "greenFuturesCookiesAccepted",
                "yes"
            );
        } catch (error) {
            // Storage may be disabled.
        }

        cookieBox.hidden = true;
    });
}

