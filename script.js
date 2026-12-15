document.addEventListener("DOMContentLoaded", function () {
    // --- INPUT SANITIZERS, AUTO-AGE & CHAR COUNTER ---
    const usnInput = document.getElementById("usn");
    const phoneInput = document.getElementById("phone");
    const dobInput = document.getElementById("dob");
    const addressInput = document.getElementById("address");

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

    if (dobInput) {
        dobInput.addEventListener("change", function () {
            const ageBadge = document.getElementById("ageDisplay");
            if (!this.value || !ageBadge) return;
            const birth = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const m = today.getMonth() - birth.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
            ageBadge.textContent = age > 0 ? `${age} yrs` : "";
            ageBadge.style.display = age > 0 ? "inline-block" : "none";
        });
    }

    if (addressInput) {
        addressInput.addEventListener("input", function () {
            const counter = document.getElementById("charCount");
            if (counter) counter.textContent = `(${this.value.length}/180)`;
        });
    }

    // --- 3-STEP WIZARD NAVIGATION ---
    function showError(inputId, errorId) {
        const inp = document.getElementById(inputId);
        const err = document.getElementById(errorId);
        if (inp) inp.style.borderColor = "#dc2626";
        if (err) err.style.display = "block";
    }

    function clearErrors() {
        document.querySelectorAll(".error-msg").forEach(el => el.style.display = "none");
        document.querySelectorAll("input, select, textarea").forEach(el => el.style.borderColor = "var(--border-col)");
    }

    function validateStep(stepNum) {
        clearErrors();
        let valid = true;

        if (stepNum === 1) {
            if (document.getElementById("fullname").value.trim().length < 3) {
                showError("fullname", "nameError");
                valid = false;
            }
            if (document.getElementById("usn").value.trim().length < 5) {
                showError("usn", "usnError");
                valid = false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(document.getElementById("email").value.trim())) {
                showError("email", "emailError");
                valid = false;
            }
            const cleanPhone = document.getElementById("phone").value.replace(/\D/g, "");
            if (cleanPhone.length !== 10) {
                showError("phone", "phoneError");
                valid = false;
            }
            if (!document.getElementById("dob").value) {
                showError("dob", "dobError");
                valid = false;
            }
            if (!document.getElementById("gender").value) {
                showError("gender", "genderError");
                valid = false;
            }
        }

        if (stepNum === 2) {
            if (document.getElementById("college").value.trim().length < 3) {
                showError("college", "collegeError");
                valid = false;
            }
            if (!document.getElementById("course").value) {
                showError("course", "courseError");
                valid = false;
            }
            if (!document.getElementById("address").value.trim()) {
                showError("address", "addrError");
                valid = false;
            }
        }

        if (stepNum === 3) {
            if (!document.getElementById("declareCheck").checked) {
                const decErr = document.getElementById("declareError");
                if (decErr) decErr.style.display = "block";
                valid = false;
            }
        }

        return valid;
    }

    function goToStep(targetStep) {
        document.querySelectorAll(".form-step").forEach(step => {
            step.style.display = "none";
            step.classList.remove("active");
        });
        const targetEl = document.getElementById("step" + targetStep);
        if (targetEl) {
            targetEl.style.display = "block";
            targetEl.classList.add("active");
        }

        document.querySelectorAll(".stepper .step").forEach(pill => {
            const s = Number(pill.getAttribute("data-step"));
            pill.classList.remove("active", "done");
            if (s < targetStep) pill.classList.add("done");
            if (s === targetStep) pill.classList.add("active");
        });
    }

    // Next & Back buttons
    document.querySelectorAll(".next-step").forEach(btn => {
        btn.addEventListener("click", function () {
            const next = Number(this.getAttribute("data-next"));
            if (validateStep(next - 1)) {
                goToStep(next);
            }
        });
    });

    document.querySelectorAll(".prev-step").forEach(btn => {
        btn.addEventListener("click", function () {
            const prev = Number(this.getAttribute("data-prev"));
            goToStep(prev);
        });
    });

    // Form Submit Handler
    const regForm = document.getElementById("regForm");
    if (regForm) {
        regForm.addEventListener("submit", function (e) {
            if (!validateStep(3)) {
                e.preventDefault();
                return;
            }

            if (this.getAttribute("data-mode") === "preview") {
                e.preventDefault();
                const checkedSkills = Array.from(document.querySelectorAll("input[name='skills[]']:checked"))
                    .map(cb => cb.value);
                const skillsText = checkedSkills.length ? checkedSkills.join(", ") : "None selected";

                const formattedDob = document.getElementById("dob").value.split("-").reverse().join("-");
                const rows = [
                    ["Application ID", "EDU-" + Math.floor(100000 + Math.random() * 900000)],
                    ["Full Name", document.getElementById("fullname").value.trim()],
                    ["USN / Roll Number", document.getElementById("usn").value.trim()],
                    ["Email Address", document.getElementById("email").value.trim()],
                    ["Phone Number", document.getElementById("phone").value.trim()],
                    ["Date of Birth", formattedDob],
                    ["Gender", document.getElementById("gender").value],
                    ["College / Institution", document.getElementById("college").value.trim()],
                    ["Department & Sem", document.getElementById("department").value + " (" + document.getElementById("semester").value + ")"],
                    ["Program Track", document.getElementById("course").value],
                    ["Technical Skills", skillsText],
                    ["Residential Address", document.getElementById("address").value.trim()],
                    ["Submitted On", new Date().toLocaleString("en-IN")]
                ];

                document.getElementById("resultTableBody").innerHTML = rows
                    .map(r => `<tr><th>${r[0]}</th><td>${r[1]}</td></tr>`)
                    .join("");

                const photoFile = document.getElementById("photo").files[0];
                const photoWrap = document.getElementById("previewPhotoWrap");
                if (photoFile && photoWrap) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        document.getElementById("previewPhotoImg").src = ev.target.result;
                        photoWrap.style.display = "block";
                    };
                    reader.readAsDataURL(photoFile);
                } else if (photoWrap) {
                    photoWrap.style.display = "none";
                }

                document.getElementById("formView").style.display = "none";
                document.getElementById("resultView").style.display = "block";
            }
        });
    }

    // Register Another & Print
    const regAnotherBtn = document.getElementById("registerAnother");
    if (regAnotherBtn) {
        regAnotherBtn.addEventListener("click", function () {
            document.getElementById("resultView").style.display = "none";
            regForm.reset();
            document.getElementById("ageDisplay").style.display = "none";
            document.getElementById("charCount").textContent = "(0/180)";
            goToStep(1);
            document.getElementById("formView").style.display = "block";
        });
    }

    const printBtn = document.getElementById("printReceipt");
    if (printBtn) {
        printBtn.addEventListener("click", function () {
            window.print();
        });
    }
});

// --- JQUERY ENHANCEMENTS ---
if (window.jQuery) {
    $(document).ready(function () {
        $(".form-container").hide().fadeIn(350);
        $("#outputCard").hide().slideDown(400);
    });
}