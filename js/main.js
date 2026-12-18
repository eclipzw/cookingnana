document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.querySelector(".menu-toggle");
    const navigation = document.querySelector(".site-nav");

    if (toggle && navigation) {
        toggle.addEventListener("click", function () {
            const isOpen = toggle.getAttribute("aria-expanded") === "true";
            toggle.setAttribute("aria-expanded", String(!isOpen));
            navigation.classList.toggle("is-open", !isOpen);
        });

        navigation.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                toggle.setAttribute("aria-expanded", "false");
                navigation.classList.remove("is-open");
            });
        });
    }

    const dateInput = document.querySelector("#date");
    if (dateInput) {
        const today = new Date();
        const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
            .toISOString()
            .slice(0, 10);
        dateInput.min = localToday;
    }

    const reservationForm = document.querySelector("#reservation-form");
    if (reservationForm) {
        const reservationType = document.querySelector("#reservation-type");

        document.querySelectorAll("[data-reservation-type]").forEach(function (link) {
            link.addEventListener("click", function () {
                if (reservationType) {
                    reservationType.value = link.getAttribute("data-reservation-type");
                    validateWeekend();
                }
            });
        });

        function validateWeekend() {
            const day = dateInput.valueAsDate?.getUTCDay();
            dateInput.setCustomValidity(reservationType.value === "brunch" && day > 0 && day < 6
                ? "Choisissez un samedi ou un dimanche pour le brunch." : "");
        }
        reservationType.addEventListener("change", validateWeekend);
        dateInput.addEventListener("input", validateWeekend);

        reservationForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const formData = new FormData(reservationForm);
            const day = dateInput.valueAsDate;
            const shortDate = day.toLocaleDateString("fr-FR", { timeZone: "UTC" });
            const longDate = day.toLocaleDateString("fr-FR", { timeZone: "UTC", weekday: "long", day: "numeric", month: "long", year: "numeric" });
            const subject = "Demande de réservation — " + formData.get("name") + " — " + shortDate;
            const message = [
                "Bonjour Cooking Nana,",
                "",
                "Je souhaite réserver une table.",
                "",
                "Réservation : " + reservationType.options[reservationType.selectedIndex].text,
                "Nom : " + formData.get("name"),
                "E-mail : " + formData.get("email"),
                "Salon : " + formData.get("location"),
                "Date souhaitée : " + longDate,
                "Nombre de personnes : " + formData.get("guests"),
            ].join("\n");
            const mailto = "mailto:" + reservationForm.getAttribute("data-recipient")
                + "?subject=" + encodeURIComponent(subject)
                + "&body=" + encodeURIComponent(message);

            const status = document.querySelector("#form-status");
            status.classList.remove("is-error");
            status.classList.add("is-success");
            status.textContent = "Votre e-mail est prêt dans votre messagerie. Envoyez-le pour nous transmettre votre demande.";
            window.location.href = mailto;
        });
    }

    const contactForm = document.querySelector("#contact-form");
    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const formData = new FormData(contactForm);
            const subject = formData.get("subject");
            const message = [
                "Bonjour Cooking Nana,",
                "",
                String(formData.get("message")),
                "",
                "Nom : " + formData.get("name"),
                "E-mail : " + formData.get("email"),
            ].join("\n");
            const mailto = "mailto:" + contactForm.getAttribute("data-recipient")
                + "?subject=" + encodeURIComponent(String(subject))
                + "&body=" + encodeURIComponent(message);

            document.querySelector("#contact-form-status").textContent =
                "Votre e-mail est prêt dans votre messagerie. Envoyez-le pour nous transmettre votre demande.";
            window.location.href = mailto;
        });
    }
});

document.querySelectorAll(".collection").forEach(section => {
    const tiles = section.querySelector(".tiles");
    const [previous, next] = section.querySelectorAll(".arrows button");
    function rotateProducts(direction) {
        if (direction > 0) tiles.append(tiles.firstElementChild);
        else tiles.prepend(tiles.lastElementChild);
        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

        for (const tile of Array.from(tiles.children).slice(0, 4)) {
            tile.getAnimations().filter(animation => animation.id === "slide").forEach(animation => animation.cancel());
            tile.animate([
                { transform: "translateX(" + direction * 18 + "px)", opacity: 0.55 },
                { transform: "translateX(0)", opacity: 1 }
            ], { id: "slide", duration: 320, easing: "ease-out" });
        }
    }
    previous.addEventListener("click", () => rotateProducts(-1));
    next.addEventListener("click", () => rotateProducts(1));
});

document.addEventListener("keydown", event => {
    const toggle = document.querySelector('.menu-toggle[aria-expanded="true"]');
    if (event.key === "Escape" && toggle) {
        toggle.click();
        toggle.focus();
    }
});

document.addEventListener("click", event => {
    const opener = event.target.closest("[data-dialog]");
    const dialog = opener && document.getElementById(opener.dataset.dialog);
    if (dialog) dialog.showModal();
    else if (event.target.closest("[data-close]")) event.target.closest("dialog").close();
    else if (event.target.matches(".legal-dialog")) {
        const box = event.target.getBoundingClientRect();
        const outside = event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
        if (outside) event.target.close();
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".cookie-options");
    if (!form) return;
    let saved = {};
    try { saved = JSON.parse(localStorage.getItem("cookie-consent")) || {}; } catch (error) {}
    form.statistics.checked = !!saved.statistics;
    form.marketing.checked = !!saved.marketing;
    form.addEventListener("submit", () => {
        try {
            localStorage.setItem("cookie-consent", JSON.stringify({ statistics: form.statistics.checked, marketing: form.marketing.checked }));
        } catch (error) {}
    });
});
