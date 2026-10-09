document.addEventListener("DOMContentLoaded", function () {

    // NOTIFICATION

    const notification =
        document.getElementById("notification");

    const closeNotification =
        document.getElementById("closeNotification");

    if (notification && closeNotification) {

        closeNotification.addEventListener("click", function () {

            notification.style.display = "none";

        });

    }


    // HAMBURGER MENU

    const menuButton =
        document.getElementById("menuButton");

    const navbar =
        document.getElementById("navbar");

    if (menuButton && navbar) {

        menuButton.addEventListener("click", function () {

            navbar.classList.toggle("show-menu");

        });

    }


    // DARK / LIGHT MODE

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


    // FAQ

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


    // MODAL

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


    // Close modal when user clicks outside modal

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


    // IMAGE SLIDER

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


    // SIGNUP FORM VALIDATION

    const signupForm =
        document.getElementById("signupForm");


    if (signupForm) {

        signupForm.addEventListener("submit", function (event) {

            const nameRegex =
                /^[A-Za-z ]{2,50}$/;

            const emailRegex =
                /^[\w.-]+@[\w.-]+\.\w{2,}$/;

            const mobileRegex =
                /^[6-9]\d{9}$/;

            const passwordRegex =
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;


            const name =
                document
                    .getElementById("fullName")
                    .value
                    .trim();


            const email =
                document
                    .getElementById("signupEmail")
                    .value
                    .trim();


            const mobile =
                document
                    .getElementById("mobile")
                    .value
                    .trim();


            const password =
                document
                    .getElementById("signupPassword")
                    .value;


            const confirmPassword =
                document
                    .getElementById("confirmPassword")
                    .value;


            const course =
                document
                    .getElementById("course")
                    .value;


            const year =
                document
                    .getElementById("year")
                    .value;


            const gender =
                document.querySelector(
                    'input[name="gender"]:checked'
                );


            const terms =
                document
                    .getElementById("terms")
                    .checked;


            document
                .querySelectorAll(".error-message")
                .forEach(function (error) {

                    error.textContent = "";

                });


            let valid = true;


            // NAME VALIDATION

            if (!nameRegex.test(name)) {

                document
                    .getElementById("nameError")
                    .textContent =
                    "Enter a valid name (letters and spaces only).";

                valid = false;

            }


            // EMAIL VALIDATION

            if (!emailRegex.test(email)) {

                document
                    .getElementById("emailError")
                    .textContent =
                    "Enter a valid email address.";

                valid = false;

            }


            // MOBILE NUMBER VALIDATION

            if (!mobileRegex.test(mobile)) {

                document
                    .getElementById("mobileError")
                    .textContent =
                    "Enter a valid 10-digit mobile number.";

                valid = false;

            }


            // PASSWORD VALIDATION

            if (!passwordRegex.test(password)) {

                document
                    .getElementById("passwordError")
                    .textContent =
                    "Password must be 8+ characters with uppercase, lowercase and number.";

                valid = false;

            }


            // CONFIRM PASSWORD VALIDATION

            if (password !== confirmPassword) {

                document
                    .getElementById("confirmPasswordError")
                    .textContent =
                    "Passwords do not match.";

                valid = false;

            }


            // COURSE VALIDATION

            if (course === "") {

                document
                    .getElementById("courseError")
                    .textContent =
                    "Please select a course.";

                valid = false;

            }


            // YEAR VALIDATION

            if (
                year === "" ||
                Number(year) < 1 ||
                Number(year) > 4
            ) {

                document
                    .getElementById("yearError")
                    .textContent =
                    "Enter a valid year from 1 to 4.";

                valid = false;

            }


            // GENDER VALIDATION

            if (!gender) {

                document
                    .getElementById("genderError")
                    .textContent =
                    "Please select your gender.";

                valid = false;

            }


            // TERMS AND CONDITIONS VALIDATION

            if (!terms) {

                document
                    .getElementById("termsError")
                    .textContent =
                    "You must accept the Terms & Conditions.";

                valid = false;

            }


            // STOP SUBMISSION ONLY IF VALIDATION FAILS

            if (!valid) {

                event.preventDefault();

            }

        });

    }


    // LOGIN FORM VALIDATION

    const loginForm =
        document.getElementById("loginForm");


    if (loginForm) {

        loginForm.addEventListener("submit", function (event) {

            const emailRegex =
                /^[\w.-]+@[\w.-]+\.\w{2,}$/;

            const passwordRegex =
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;


            const email =
                document
                    .getElementById("loginEmail")
                    .value
                    .trim();


            const password =
                document
                    .getElementById("loginPassword")
                    .value;


            document
                .getElementById("loginEmailError")
                .textContent = "";


            document
                .getElementById("loginPasswordError")
                .textContent = "";


            let valid = true;


            // EMAIL VALIDATION

            if (!emailRegex.test(email)) {

                document
                    .getElementById("loginEmailError")
                    .textContent =
                    "Enter a valid email address.";

                valid = false;

            }


            // PASSWORD VALIDATION

            if (!passwordRegex.test(password)) {

                document
                    .getElementById("loginPasswordError")
                    .textContent =
                    "Password must be 8+ characters with uppercase, lowercase and number.";

                valid = false;

            }


            // STOP SUBMISSION ONLY IF VALIDATION FAILS

            if (!valid) {

                event.preventDefault();

            }

        });

    }

});