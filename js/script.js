document.addEventListener("DOMContentLoaded", function () {

    const raceStorageKey = "marathon.selectedRace:" + new URL(".", window.location.href).pathname;
    function rememberRace(id) {
        try {
            if (/^[1-9]\d*$/.test(id)) sessionStorage.setItem(raceStorageKey, id);
            else sessionStorage.removeItem(raceStorageKey);
        } catch (_) {}
    }
    // Pamti se samo ID trke, nikada ime, email ili ostali lični podaci.
    document.addEventListener("click", function (event) {
        const link = event.target.closest("a[href]");
        if (!link) return;
        const target = new URL(link.href, window.location.href);
        if (target.origin === window.location.origin && target.pathname.endsWith("/prijava.php") && target.searchParams.has("trka")) {
            rememberRace(target.searchParams.get("trka"));
        }
    });

    // =====================================
    // VALIDACIJA FORME ZA PRIJAVU NA TRKU
    // =====================================

    const registrationForm = document.getElementById("registrationForm");

    if (registrationForm) {

        const raceSelect = registrationForm.querySelector("#race_id");
        if (registrationForm.dataset.registrationSuccess === "true") {
            rememberRace("");
        } else {
            if (registrationForm.dataset.restoreRace === "true"
                && !new URLSearchParams(window.location.search).has("trka") && raceSelect.value === "") {
                try {
                    const savedRace = sessionStorage.getItem(raceStorageKey);
                    if (savedRace && Array.from(raceSelect.options).some(function (option) { return option.value === savedRace; })) {
                        raceSelect.value = savedRace;
                    } else if (savedRace) {
                        rememberRace("");
                    }
                } catch (_) {}
            }
            if (raceSelect.value !== "") rememberRace(raceSelect.value);
        }
        raceSelect.addEventListener("change", function () { rememberRace(raceSelect.value); });

        function focusRegistrationForm() {
            if (window.location.hash === "#prijavni-formular") {
                registrationForm.querySelector("#first_name").focus({ preventScroll: true });
            }
        }

        focusRegistrationForm();
        window.addEventListener("hashchange", focusRegistrationForm);

        // Ponovni klik na isti link ne pokreće hashchange.
        document.addEventListener("click", function (event) {
            const link = event.target.closest("a[href]");
            if (!link) return;

            const target = new URL(link.href, window.location.href);
            if (
                target.origin === window.location.origin &&
                target.pathname === window.location.pathname &&
                target.search === window.location.search &&
                target.hash === window.location.hash
            ) {
                focusRegistrationForm();
            }
        });

        registrationForm.addEventListener("submit", function (event) {

            let isValid = true;

            function showError(input, message) {
                const formGroup = input.closest(".form-group");
                const errorElement = formGroup.querySelector(".field-error");

                errorElement.textContent = message;
                input.classList.add("input-error");

                isValid = false;
            }

            function clearError(input) {
                const formGroup = input.closest(".form-group");
                const errorElement = formGroup.querySelector(".field-error");

                errorElement.textContent = "";
                input.classList.remove("input-error");
            }

            // Ime
            const firstName = document.getElementById("first_name");

            clearError(firstName);

            if (Array.from(firstName.value.trim()).length < 2 || Array.from(firstName.value.trim()).length > 100) {
                showError(firstName, "Ime mora imati od 2 do 100 karaktera.");
            }

            // Prezime
            const lastName = document.getElementById("last_name");

            clearError(lastName);

            if (Array.from(lastName.value.trim()).length < 2 || Array.from(lastName.value.trim()).length > 100) {
                showError(lastName, "Prezime mora imati od 2 do 100 karaktera.");
            }

            // Email
            const email = document.getElementById("email");

            clearError(email);

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email.value.trim()) || email.value.trim().length > 150) {
                showError(email, "Unesite ispravnu email adresu.");
            }

            // Godina rođenja
            const birthYear = document.getElementById("birth_year");

            clearError(birthYear);

            const currentYear = new Date().getFullYear();
            const year = Number(birthYear.value);

            if (
                birthYear.value.trim() === "" ||
                !Number.isInteger(year) ||
                year < 1900 ||
                year > currentYear
            ) {
                showError(birthYear, "Unesite ispravnu godinu rođenja.");
            }

            // Pol
            const genderInputs = document.querySelectorAll('input[name="gender"]');
            const genderError = document.getElementById("genderError");

            genderError.textContent = "";

            let genderSelected = false;

            genderInputs.forEach(function (input) {
                if (input.checked) {
                    genderSelected = true;
                }
            });

            if (!genderSelected) {
                genderError.textContent = "Izaberite pol.";
                isValid = false;
            }

            // Izbor trke
            const race = document.getElementById("race_id");

            clearError(race);

            if (race.value === "") {
                showError(race, "Izaberite jednu od ponuđenih trka.");
            }

            // Veličina majice
            const shirtSize = document.getElementById("shirt_size");

            clearError(shirtSize);

            if (shirtSize.value === "") {
                showError(shirtSize, "Izaberite veličinu majice.");
            }

            // Prihvatanje uslova
            const terms = document.getElementById("terms");
            const termsError = document.getElementById("termsError");

            termsError.textContent = "";

            if (!terms.checked) {
                termsError.textContent = "Morate prihvatiti uslove prijave.";
                isValid = false;
            }

            // Sprečavanje slanja forme ako postoje greške
            if (!isValid) {
                event.preventDefault();
            }

        });

        // Uklanjanje grešaka prilikom ispravljanja podataka
        const registrationInputs = registrationForm.querySelectorAll("input, select");

        registrationInputs.forEach(function (input) {

            input.addEventListener("input", function () {
                clearRegistrationError(input);
            });

            input.addEventListener("change", function () {
                clearRegistrationError(input);

                if (input.name === "gender") {
                    document.getElementById("genderError").textContent = "";
                }

                if (input.id === "terms") {
                    document.getElementById("termsError").textContent = "";
                }
            });

        });

        function clearRegistrationError(input) {

            const formGroup = input.closest(".form-group");

            if (formGroup) {
                const error = formGroup.querySelector(".field-error");

                if (error) {
                    error.textContent = "";
                }

                input.classList.remove("input-error");
            }

        }

    }


    // =====================================
    // VALIDACIJA KONTAKT FORME
    // =====================================

    const contactForm = document.getElementById("contactForm");

    if (contactForm) {

        contactForm.addEventListener("submit", function (event) {

            let isValid = true;

            function showContactError(input, message) {

                const formGroup = input.closest(".form-group");
                const errorElement = formGroup.querySelector(".field-error");

                errorElement.textContent = message;
                input.classList.add("input-error");

                isValid = false;
            }

            function clearContactError(input) {

                const formGroup = input.closest(".form-group");
                const errorElement = formGroup.querySelector(".field-error");

                errorElement.textContent = "";
                input.classList.remove("input-error");
            }

            const name = document.getElementById("contact_name");
            const email = document.getElementById("contact_email");
            const subject = document.getElementById("subject");
            const message = document.getElementById("message");
            const feedback = document.getElementById("contactFeedback");

            feedback.textContent = "";
            feedback.className = "form-feedback";

            // Ime i prezime
            clearContactError(name);

            if (Array.from(name.value.trim()).length < 2 || Array.from(name.value.trim()).length > 100) {
                showContactError(name, "Unesite ime i prezime.");
            }

            // Email
            clearContactError(email);

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email.value.trim()) || email.value.trim().length > 150) {
                showContactError(email, "Unesite ispravnu email adresu.");
            }

            // Tema poruke
            clearContactError(subject);

            if (subject.value === "") {
                showContactError(subject, "Izaberite temu poruke.");
            }

            // Poruka
            clearContactError(message);

            if (Array.from(message.value.trim()).length < 10 || Array.from(message.value.trim()).length > 5000) {
                showContactError(message, "Poruka mora imati od 10 do 5000 karaktera.");
            }

            if (!isValid) {
                event.preventDefault();
            }

        });

        // Uklanjanje grešaka prilikom unosa
        const contactInputs = contactForm.querySelectorAll("input, select, textarea");

        contactInputs.forEach(function (input) {

            input.addEventListener("input", function () {
                clearContactField(input);
            });

            input.addEventListener("change", function () {
                clearContactField(input);
            });

        });

        function clearContactField(input) {

            const formGroup = input.closest(".form-group");

            if (formGroup) {
                const error = formGroup.querySelector(".field-error");

                if (error) {
                    error.textContent = "";
                }

                input.classList.remove("input-error");
            }

        }

    }

});
