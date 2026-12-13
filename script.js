// --- VANILLA JAVASCRIPT: Auto-Uppercase USN, Digits-Only Phone & Character Counter ---
document.addEventListener("DOMContentLoaded", function () {
    const usnInput = document.getElementById("usn");
    const phoneInput = document.getElementById("phone");
    const addressInput = document.getElementById("address");
    const charCount = document.getElementById("charCount");

    if (usnInput) {
        usnInput.addEventListener("input", function () {
            this.value = this.value.toUpperCase();
        });
    }

    if (phoneInput) {
        phoneInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 10);
        });
    }

    if (addressInput && charCount) {
        addressInput.addEventListener("input", function () {
            charCount.textContent = `(${this.value.length}/150)`;
        });
    }
});

// --- JQUERY: Client-Side Validation, Smooth PHP Output Reveal & Theme Switcher ---
$(document).ready(function () {
    $(".wrapper").hide().fadeIn(450);
    $("#outputCard").hide().slideDown(500);

    // Cycle themes: Sage + Concrete + Burnt Amber -> Mocha + Burgundy -> Navy + Coral
    const themes = ["", "theme-mocha", "theme-navy"];
    let currentTheme = 0;

    $("#themeToggle").on("click", function () {
        $("body").removeClass("theme-mocha theme-navy");
        currentTheme = (currentTheme + 1) % themes.length;
        if (themes[currentTheme]) {
            $("body").addClass(themes[currentTheme]);
        }
    });

    // Validate all required inputs on Submit button click
    $("#regForm").on("submit", function (e) {
        let isValid = true;
        $(".error-msg").hide();
        $("input, textarea").css("border-color", "var(--border-col)");

        const name = $("#fullname").val().trim();
        const usn = $("#usn").val().trim();
        const dob = $("#dob").val().trim();
        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();
        const college = $("#college").val().trim();
        const address = $("#address").val().trim();

        if (name.length < 3) {
            $("#nameError").slideDown(200);
            $("#fullname").css("border-color", "#dc2626");
            isValid = false;
        }
        if (usn.length < 5) {
            $("#usnError").slideDown(200);
            $("#usn").css("border-color", "#dc2626");
            isValid = false;
        }
        if (dob === "") {
            $("#dobError").slideDown(200);
            $("#dob").css("border-color", "#dc2626");
            isValid = false;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $("#emailError").slideDown(200);
            $("#email").css("border-color", "#dc2626");
            isValid = false;
        }
        if (!/^\d{10}$/.test(phone)) {
            $("#phoneError").slideDown(200);
            $("#phone").css("border-color", "#dc2626");
            isValid = false;
        }
        if (college.length < 3) {
            $("#collegeError").slideDown(200);
            $("#college").css("border-color", "#dc2626");
            isValid = false;
        }
        if (address.length === 0) {
            $("#addrError").slideDown(200);
            $("#address").css("border-color", "#dc2626");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Clear Form button
    $("#resetBtn").on("click", function () {
        $("#regForm")[0].reset();
        $(".error-msg").hide();
        $("input, textarea").css("border-color", "var(--border-col)");
        $("#charCount").text("(0/150)");
    });

    // Print / Save Receipt button
    $("#printReceipt").on("click", function () {
        window.print();
    });
});