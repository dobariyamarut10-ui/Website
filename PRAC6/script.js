document.addEventListener("DOMContentLoaded", function () {

    /* Notification close button */

    const notification =
        document.getElementById("notification");

    const closeNotification =
        document.getElementById("closeNotification");

    if (notification && closeNotification) {

        closeNotification.addEventListener("click", function () {

            notification.style.display = "none";

        });

    }


    /* Mobile menu */

    const menuButton =
        document.getElementById("menuButton");

    const navbar =
        document.getElementById("navbar");

    if (menuButton && navbar) {

        menuButton.addEventListener("click", function () {

            navbar.classList.toggle("show-menu");

        });

    }


    /* Dark mode */

    const themeButton =
        document.getElementById("themeButton");

    if (themeButton) {

        themeButton.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            if (
                document.body.classList.contains("dark-mode")
            ) {

                themeButton.textContent =
                    "☀️ Light Mode";

            } else {

                themeButton.textContent =
                    "🌙 Dark Mode";

            }

        });

    }


    /* FAQ section */

    const faqContainer =
        document.getElementById("faqContainer");

    const searchInput =
        document.getElementById("searchInput");

    const sortSelect =
        document.getElementById("sortSelect");

    const pagination =
        document.getElementById("pagination");

    const loadingMessage =
        document.getElementById("loadingMessage");

    const errorMessage =
        document.getElementById("errorMessage");


    let faqData = [];

    let filteredFaqs = [];

    let currentPage = 1;

    const recordsPerPage = 5;


    if (
        faqContainer &&
        searchInput &&
        sortSelect &&
        pagination
    ) {

        /* Load FAQ data */

        fetch("faqs.json")

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        "Unable to load FAQ data."
                    );

                }

                return response.json();

            })

            .then(function (data) {

                faqData = data;

                filteredFaqs = [...faqData];

                if (loadingMessage) {

                    loadingMessage.style.display =
                        "none";

                }

                displayFAQs();

            })

            .catch(function (error) {

                if (loadingMessage) {

                    loadingMessage.style.display =
                        "none";

                }

                if (errorMessage) {

                    errorMessage.textContent =
                        "Error loading FAQs. Please try again.";

                }

                console.log(error);

            });


        /* Display FAQs */

        function displayFAQs() {

            faqContainer.innerHTML = "";

            const startIndex =
                (currentPage - 1) *
                recordsPerPage;

            const endIndex =
                startIndex +
                recordsPerPage;

            const currentFaqs =
                filteredFaqs.slice(
                    startIndex,
                    endIndex
                );


            if (currentFaqs.length === 0) {

                faqContainer.innerHTML =
                    "<p>No FAQs found.</p>";

                pagination.innerHTML = "";

                return;

            }


            currentFaqs.forEach(function (faq) {

                const faqItem =
                    document.createElement("div");

                faqItem.className =
                    "faq-item";


                faqItem.innerHTML = `

                    <button class="faq-question">

                        ${faq.id}. ${faq.question}

                        <span>+</span>

                    </button>

                    <div class="faq-answer">

                        <p>${faq.answer}</p>

                    </div>

                `;


                faqContainer.appendChild(
                    faqItem
                );


                const question =
                    faqItem.querySelector(
                        ".faq-question"
                    );


                question.addEventListener(
                    "click",
                    function () {

                        const answer =
                            question.nextElementSibling;


                        if (
                            answer.style.display ===
                            "block"
                        ) {

                            answer.style.display =
                                "none";

                            question.classList.remove(
                                "active"
                            );

                        } else {

                            answer.style.display =
                                "block";

                            question.classList.add(
                                "active"
                            );

                        }

                    }
                );

            });


            displayPagination();

        }


        /* FAQ pagination */

        function displayPagination() {

            pagination.innerHTML = "";

            const totalPages =
                Math.ceil(
                    filteredFaqs.length /
                    recordsPerPage
                );


            if (totalPages <= 1) {

                return;

            }


            const previousButton =
                document.createElement("button");

            previousButton.textContent =
                "Previous";

            previousButton.disabled =
                currentPage === 1;


            previousButton.addEventListener(
                "click",
                function () {

                    if (currentPage > 1) {

                        currentPage--;

                        displayFAQs();

                    }

                }
            );


            pagination.appendChild(
                previousButton
            );


            for (
                let page = 1;
                page <= totalPages;
                page++
            ) {

                const pageButton =
                    document.createElement("button");

                pageButton.textContent =
                    page;


                if (page === currentPage) {

                    pageButton.classList.add(
                        "active-page"
                    );

                }


                pageButton.addEventListener(
                    "click",
                    function () {

                        currentPage =
                            page;

                        displayFAQs();

                    }
                );


                pagination.appendChild(
                    pageButton
                );

            }


            const nextButton =
                document.createElement("button");

            nextButton.textContent =
                "Next";

            nextButton.disabled =
                currentPage === totalPages;


            nextButton.addEventListener(
                "click",
                function () {

                    if (
                        currentPage <
                        totalPages
                    ) {

                        currentPage++;

                        displayFAQs();

                    }

                }
            );


            pagination.appendChild(
                nextButton
            );

        }


        /* FAQ search */

        searchInput.addEventListener(
            "input",
            function () {

                const searchText =
                    searchInput.value
                        .toLowerCase()
                        .trim();


                filteredFaqs =
                    faqData.filter(
                        function (faq) {

                            return (
                                faq.question
                                    .toLowerCase()
                                    .includes(searchText)

                                ||

                                faq.answer
                                    .toLowerCase()
                                    .includes(searchText)
                            );

                        }
                    );


                currentPage = 1;

                displayFAQs();

            }
        );


        /* FAQ sorting */

        sortSelect.addEventListener(
            "change",
            function () {

                const sortValue =
                    sortSelect.value;


                if (sortValue === "az") {

                    filteredFaqs.sort(
                        function (a, b) {

                            return a.question.localeCompare(
                                b.question
                            );

                        }
                    );

                } else if (sortValue === "za") {

                    filteredFaqs.sort(
                        function (a, b) {

                            return b.question.localeCompare(
                                a.question
                            );

                        }
                    );

                } else {

                    filteredFaqs =
                        [...faqData];

                }


                currentPage = 1;

                displayFAQs();

            }
        );

    }


    /* Events section */

    const eventContainer =
        document.getElementById("eventsContainer");

    const eventSearch =
        document.getElementById("eventSearch");

    const eventCategory =
        document.getElementById("eventCategory");

    const eventSort =
        document.getElementById("eventSort");

    const eventLoading =
        document.getElementById("eventLoading");

    const eventError =
        document.getElementById("eventError");

    const eventPagination =
        document.getElementById("eventPagination");


    let eventData = [];

    let currentEventPage = 1;

    const eventsPerPage = 5;


    if (
        eventContainer &&
        eventSearch &&
        eventCategory &&
        eventSort &&
        eventPagination
    ) {

        /* Load events from events.json */

        fetch("events.json")

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        "Unable to load event data."
                    );

                }

                return response.json();

            })

            .then(function (data) {

                eventData = data;

                if (eventLoading) {

                    eventLoading.style.display =
                        "none";

                }

                displayEvents();

            })

            .catch(function (error) {

                if (eventLoading) {

                    eventLoading.style.display =
                        "none";

                }

                if (eventError) {

                    eventError.textContent =
                        "Error loading events. Please try again.";

                }

                console.log(error);

            });


        /* Display events */

        function displayEvents() {

            let filteredEvents =
                [...eventData];


            const searchText =
                eventSearch.value
                    .toLowerCase()
                    .trim();


            const selectedCategory =
                eventCategory.value;


            /* Search and category filter */

            filteredEvents =
                filteredEvents.filter(
                    function (event) {

                        const matchesSearch =
                            event.name
                                .toLowerCase()
                                .includes(searchText)

                            ||

                            event.description
                                .toLowerCase()
                                .includes(searchText)

                            ||

                            event.venue
                                .toLowerCase()
                                .includes(searchText);


                        const matchesCategory =
                            selectedCategory === "all"

                            ||

                            event.category ===
                            selectedCategory;


                        return (
                            matchesSearch &&
                            matchesCategory
                        );

                    }
                );


            /* Sort events */

            const sortValue =
                eventSort.value;


            if (sortValue === "nameAsc") {

                filteredEvents.sort(
                    function (a, b) {

                        return a.name.localeCompare(
                            b.name
                        );

                    }
                );

            } else if (sortValue === "nameDesc") {

                filteredEvents.sort(
                    function (a, b) {

                        return b.name.localeCompare(
                            a.name
                        );

                    }
                );

            } else if (sortValue === "dateAsc") {

                filteredEvents.sort(
                    function (a, b) {

                        return new Date(a.date) -
                            new Date(b.date);

                    }
                );

            } else if (sortValue === "dateDesc") {

                filteredEvents.sort(
                    function (a, b) {

                        return new Date(b.date) -
                            new Date(a.date);

                    }
                );

            }


            /* Calculate total pages */

            const totalPages =
                Math.ceil(
                    filteredEvents.length /
                    eventsPerPage
                );


            if (
                currentEventPage > totalPages &&
                totalPages > 0
            ) {

                currentEventPage = 1;

            }


            /* Get events for current page */

            const startIndex =
                (currentEventPage - 1) *
                eventsPerPage;


            const endIndex =
                startIndex +
                eventsPerPage;


            const currentEvents =
                filteredEvents.slice(
                    startIndex,
                    endIndex
                );


            eventContainer.innerHTML = "";


            /* Show message when no events are found */

            if (currentEvents.length === 0) {

                eventContainer.innerHTML =
                    "<p>No events found.</p>";

                eventPagination.innerHTML =
                    "";

                return;

            }


            /* Create event cards */

            currentEvents.forEach(
                function (event) {

                    const eventCard =
                        document.createElement(
                            "div"
                        );


                    eventCard.className =
                        "event-card";


                    eventCard.innerHTML = `

                        <h2>
                            ${event.name}
                        </h2>

                        <p>
                            <strong>Date:</strong>
                            ${event.date}
                        </p>

                        <p>
                            <strong>Venue:</strong>
                            ${event.venue}
                        </p>

                        <p>
                            <strong>Category:</strong>
                            ${event.category}
                        </p>

                        <p>
                            ${event.description}
                        </p>

                    `;


                    eventContainer.appendChild(
                        eventCard
                    );

                }
            );


            displayEventPagination(
                totalPages
            );

        }


        /* Event pagination */

        function displayEventPagination(
            totalPages
        ) {

            eventPagination.innerHTML = "";


            if (totalPages <= 1) {

                return;

            }


            const previousButton =
                document.createElement(
                    "button"
                );


            previousButton.textContent =
                "Previous";


            previousButton.disabled =
                currentEventPage === 1;


            previousButton.addEventListener(
                "click",
                function () {

                    if (currentEventPage > 1) {

                        currentEventPage--;

                        displayEvents();

                    }

                }
            );


            eventPagination.appendChild(
                previousButton
            );


            /* Page number buttons */

            for (
                let page = 1;
                page <= totalPages;
                page++
            ) {

                const pageButton =
                    document.createElement(
                        "button"
                    );


                pageButton.textContent =
                    page;


                if (
                    page === currentEventPage
                ) {

                    pageButton.classList.add(
                        "active-page"
                    );

                }


                pageButton.addEventListener(
                    "click",
                    function () {

                        currentEventPage =
                            page;

                        displayEvents();

                    }
                );


                eventPagination.appendChild(
                    pageButton
                );

            }


            /* Next button */

            const nextButton =
                document.createElement(
                    "button"
                );


            nextButton.textContent =
                "Next";


            nextButton.disabled =
                currentEventPage ===
                totalPages;


            nextButton.addEventListener(
                "click",
                function () {

                    if (
                        currentEventPage <
                        totalPages
                    ) {

                        currentEventPage++;

                        displayEvents();

                    }

                }
            );


            eventPagination.appendChild(
                nextButton
            );

        }


        /* Event search */

        eventSearch.addEventListener(
            "input",
            function () {

                currentEventPage = 1;

                displayEvents();

            }
        );


        /* Event category filter */

        eventCategory.addEventListener(
            "change",
            function () {

                currentEventPage = 1;

                displayEvents();

            }
        );


        /* Event sorting */

        eventSort.addEventListener(
            "change",
            function () {

                currentEventPage = 1;

                displayEvents();

            }
        );

    }


    /* Registration modal */

    const modal =
        document.getElementById(
            "registrationModal"
        );

    const openModal =
        document.getElementById(
            "openModal"
        );

    const closeModal =
        document.getElementById(
            "closeModal"
        );

    const goToSignup =
        document.getElementById(
            "goToSignup"
        );


    if (openModal && modal) {

        openModal.addEventListener(
            "click",
            function () {

                modal.style.display =
                    "block";

            }
        );

    }


    if (closeModal && modal) {

        closeModal.addEventListener(
            "click",
            function () {

                modal.style.display =
                    "none";

            }
        );

    }


    /* Close modal by clicking outside */

    window.addEventListener(
        "click",
        function (event) {

            if (event.target === modal) {

                modal.style.display =
                    "none";

            }

        }
    );


    /* Go to signup page */

    if (goToSignup) {

        goToSignup.addEventListener(
            "click",
            function () {

                window.location.href =
                    "Courses.html";

            }
        );

    }


    /* Image slider */

    const sliderImage =
        document.getElementById(
            "sliderImage"
        );

    const sliderTitle =
        document.getElementById(
            "sliderTitle"
        );

    const sliderText =
        document.getElementById(
            "sliderText"
        );

    const previousSlide =
        document.getElementById(
            "previousSlide"
        );

    const nextSlide =
        document.getElementById(
            "nextSlide"
        );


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


    /* Show slider image */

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


        /* Next slide */

        nextSlide.addEventListener(
            "click",
            function () {

                currentSlide++;

                if (
                    currentSlide >=
                    slides.length
                ) {

                    currentSlide = 0;

                }

                showSlide(currentSlide);

            }
        );


        /* Previous slide */

        previousSlide.addEventListener(
            "click",
            function () {

                currentSlide--;

                if (currentSlide < 0) {

                    currentSlide =
                        slides.length - 1;

                }

                showSlide(currentSlide);

            }
        );


        /* Automatic slider */

        setInterval(
            function () {

                currentSlide++;

                if (
                    currentSlide >=
                    slides.length
                ) {

                    currentSlide = 0;

                }

                showSlide(currentSlide);

            },
            4000
        );

    }


    /* Signup form validation */

    const signupForm =
        document.getElementById(
            "signupForm"
        );


    if (signupForm) {

        signupForm.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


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
                        .getElementById(
                            "signupPassword"
                        )
                        .value;


                const confirmPassword =
                    document
                        .getElementById(
                            "confirmPassword"
                        )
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


                /* Clear previous errors */

                document
                    .querySelectorAll(
                        ".error-message"
                    )
                    .forEach(
                        function (error) {

                            error.textContent = "";

                        }
                    );


                let valid = true;


                /* Validate name */

                if (!nameRegex.test(name)) {

                    document
                        .getElementById("nameError")
                        .textContent =
                        "Enter a valid name (letters and spaces only).";

                    valid = false;

                }


                /* Validate email */

                if (!emailRegex.test(email)) {

                    document
                        .getElementById("emailError")
                        .textContent =
                        "Enter a valid email address.";

                    valid = false;

                }


                /* Validate mobile */

                if (!mobileRegex.test(mobile)) {

                    document
                        .getElementById("mobileError")
                        .textContent =
                        "Enter a valid 10-digit mobile number.";

                    valid = false;

                }


                /* Validate password */

                if (!passwordRegex.test(password)) {

                    document
                        .getElementById("passwordError")
                        .textContent =
                        "Password must be 8+ characters with uppercase, lowercase and number.";

                    valid = false;

                }


                /* Confirm password */

                if (
                    password !==
                    confirmPassword
                ) {

                    document
                        .getElementById(
                            "confirmPasswordError"
                        )
                        .textContent =
                        "Passwords do not match.";

                    valid = false;

                }


                /* Validate course */

                if (course === "") {

                    document
                        .getElementById("courseError")
                        .textContent =
                        "Please select a course.";

                    valid = false;

                }


                /* Validate year */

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


                /* Validate gender */

                if (!gender) {

                    document
                        .getElementById("genderError")
                        .textContent =
                        "Please select your gender.";

                    valid = false;

                }


                /* Validate terms */

                if (!terms) {

                    document
                        .getElementById("termsError")
                        .textContent =
                        "You must accept the Terms & Conditions.";

                    valid = false;

                }


                /* Submit signup form */

                if (valid) {

                    alert("Signup successful!");

                    signupForm.reset();

                }

            }
        );

    }


    /* Login form validation */

    const loginForm =
        document.getElementById(
            "loginForm"
        );


    if (loginForm) {

        loginForm.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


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
                        .getElementById(
                            "loginPassword"
                        )
                        .value;


                /* Clear login errors */

                document
                    .getElementById(
                        "loginEmailError"
                    )
                    .textContent = "";


                document
                    .getElementById(
                        "loginPasswordError"
                    )
                    .textContent = "";


                let valid = true;


                /* Validate login email */

                if (!emailRegex.test(email)) {

                    document
                        .getElementById(
                            "loginEmailError"
                        )
                        .textContent =
                        "Enter a valid email address.";

                    valid = false;

                }


                /* Validate login password */

                if (
                    !passwordRegex.test(password)
                ) {

                    document
                        .getElementById(
                            "loginPasswordError"
                        )
                        .textContent =
                        "Password must be 8+ characters with uppercase, lowercase and number.";

                    valid = false;

                }


                /* Submit login form */

                if (valid) {

                    alert("Login successful!");

                }

            }
        );

    }

});