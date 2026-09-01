document.addEventListener("DOMContentLoaded", function () {

    const notification =
        document.getElementById("notification");

    const closeNotification =
        document.getElementById("closeNotification");

    if (notification && closeNotification) {

        closeNotification.addEventListener("click", function () {

            notification.style.display = "none";

        });

    }


    const menuButton =
        document.getElementById("menuButton");

    const navbar =
        document.getElementById("navbar");

    if (menuButton && navbar) {

        menuButton.addEventListener("click", function () {

            navbar.classList.toggle("show-menu");

        });

    }


    const themeButton =
        document.getElementById("themeButton");

    if (themeButton) {

        themeButton.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {

                themeButton.textContent = "☀️ Light Mode";

            } else {

                themeButton.textContent = "🌙 Dark Mode";

            }

        });

    }


    const questions =
        document.querySelectorAll(".faq-question");

    questions.forEach(function (question) {

        question.addEventListener("click", function () {

            const answer =
                question.nextElementSibling;

            if (answer.style.display === "block") {

                answer.style.display = "none";

                question.classList.remove("active");

            } else {

                answer.style.display = "block";

                question.classList.add("active");

            }

        });

    });


    const modal =
        document.getElementById("registrationModal");

    const openModal =
        document.getElementById("openModal");

    const closeModal =
        document.getElementById("closeModal");

    const goToSignup =
        document.getElementById("goToSignup");


    if (openModal && modal) {

        openModal.addEventListener("click", function () {

            modal.style.display = "block";

        });

    }


    if (closeModal && modal) {

        closeModal.addEventListener("click", function () {

            modal.style.display = "none";

        });

    }


    window.addEventListener("click", function (event) {

        if (event.target === modal) {

            modal.style.display = "none";

        }

    });

if (goToSignup) {

    goToSignup.addEventListener("click", function () {

        window.location.href = "Courses.html";

    });

}


    const sliderImage =
        document.getElementById("sliderImage");

    const sliderTitle =
        document.getElementById("sliderTitle");

    const sliderText =
        document.getElementById("sliderText");

    const previousSlide =
        document.getElementById("previousSlide");

    const nextSlide =
        document.getElementById("nextSlide");


    const slides = [

        {
            image: "Charusat.jpg",
            title: "CHARUSAT",
            text: "Welcome to CHARUSAT campus."
        },

        {
            image: "Campus.jpg",
            title: "Campus",
            text: "Explore the beautiful campus."
        },

        {
            image: "Student.jpg",
            title: "Students",
            text: "A vibrant environment for students."
        }

    ];


    let currentSlide = 0;


    function showSlide(index) {

        sliderImage.src =
            slides[index].image;

        sliderImage.alt =
            slides[index].title;

        sliderTitle.textContent =
            slides[index].title;

        sliderText.textContent =
            slides[index].text;

    }


    if (
        sliderImage &&
        sliderTitle &&
        sliderText &&
        previousSlide &&
        nextSlide
    ) {

        showSlide(currentSlide);


        nextSlide.addEventListener("click", function () {

            currentSlide++;

            if (currentSlide >= slides.length) {

                currentSlide = 0;

            }

            showSlide(currentSlide);

        });


        previousSlide.addEventListener("click", function () {

            currentSlide--;

            if (currentSlide < 0) {

                currentSlide = slides.length - 1;

            }

            showSlide(currentSlide);

        });


        setInterval(function () {

            currentSlide++;

            if (currentSlide >= slides.length) {

                currentSlide = 0;

            }

            showSlide(currentSlide);

        }, 4000);

    }

});