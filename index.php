<?php
$submitted = false;
$data = [];
$photoDataUri = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted = true;
    date_default_timezone_set("Asia/Kolkata");
    $submissionTime = date("d M Y, h:i A");
    $admissionId = "EDU-" . rand(100000, 999999);

    $dobRaw = trim($_POST['dob'] ?? '');
    $dobFormatted = $dobRaw ? date("d-m-Y", strtotime($dobRaw)) : "";

    $skills = isset($_POST['skills']) && is_array($_POST['skills'])
        ? implode(", ", array_map('htmlspecialchars', $_POST['skills']))
        : "None selected";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = mime_content_type($_FILES['photo']['tmp_name']);
        if (in_array($fileType, $allowedTypes)) {
            $imgBase64 = base64_encode(file_get_contents($_FILES['photo']['tmp_name']));
            $photoDataUri = "data:" . $fileType . ";base64," . $imgBase64;
        }
    }

    $data = [
        "Application ID" => $admissionId,
        "Full Name" => htmlspecialchars(trim($_POST['fullname'] ?? '')),
        "USN / Roll Number" => htmlspecialchars(trim($_POST['usn'] ?? '')),
        "Email Address" => htmlspecialchars(trim($_POST['email'] ?? '')),
        "Phone Number" => htmlspecialchars(trim($_POST['phone'] ?? '')),
        "Date of Birth" => htmlspecialchars($dobFormatted),
        "Gender" => htmlspecialchars($_POST['gender'] ?? ''),
        "College / Institution" => htmlspecialchars(trim($_POST['college'] ?? '')),
        "Department & Sem" => htmlspecialchars($_POST['department'] ?? '') . " (" . htmlspecialchars($_POST['semester'] ?? '') . ")",
        "Program Track" => htmlspecialchars($_POST['course'] ?? ''),
        "Technical Skills" => $skills,
        "Residential Address" => htmlspecialchars(trim($_POST['address'] ?? '')),
        "Submitted On" => $submissionTime
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduVerse Portal | Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="split-layout">
    <!-- LEFT BRAND SIDEBAR -->
    <aside class="brand-sidebar">
        <div class="sidebar-top">
            <div class="brand-logo">
                <span class="logo-icon">✦</span>
                <span class="logo-text">EduVerse<span class="dot">.</span></span>
            </div>

            <h1 class="hero-headline">Build, innovate, and launch your tech journey.</h1>
            <p class="hero-subtext">
                Complete the 3-step registration below for instant confirmation and a printable admission slip.
            </p>

            <ul class="feature-list">
                <li><span class="feat-icon">⚡</span> 3-step guided application</li>
                <li><span class="feat-icon">🛡️</span> Real-time JS &amp; jQuery validation</li>
                <li><span class="feat-icon">🖨️</span> Instant printable admission slip</li>
                <li><span class="feat-icon">☁️</span> Cloud-hosted &amp; PHP powered</li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <span>© 2026 EduVerse Portal</span>
            <span>All rights reserved</span>
        </div>
    </aside>

    <!-- RIGHT MULTI-STEP FORM & RECEIPT PANEL -->
    <main class="form-panel">
        <div class="form-container">
            <div class="top-utility">
                <span class="pill-badge">● STUDENT PORTAL 2026</span>
            </div>

            <?php if (!$submitted): ?>
                <h2 class="form-title">Student Application</h2>
                <p class="form-desc">Complete all three steps below. Required fields are marked with <span class="req">*</span>.</p>

                <div class="stepper">
                    <div class="step active" data-step="1"><span>1</span> Personal</div>
                    <div class="step-line"></div>
                    <div class="step" data-step="2"><span>2</span> Academic</div>
                    <div class="step-line"></div>
                    <div class="step" data-step="3"><span>3</span> Skills &amp; Submit</div>
                </div>

                <form id="regForm" method="POST" action="index.php" enctype="multipart/form-data" novalidate>
                    <!-- STEP 1 -->
                    <div class="form-step active" id="step1">
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="fullname">Full Name <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">👤</span>
                                    <input type="text" id="fullname" name="fullname" placeholder="Kumuda V" required>
                                </div>
                                <span class="error-msg" id="nameError">Enter at least 3 characters.</span>
                            </div>

                            <div class="form-group">
                                <label for="usn">USN / Roll Number <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">🪪</span>
                                    <input type="text" id="usn" name="usn" placeholder="1BI24CS105" required>
                                </div>
                                <span class="error-msg" id="usnError">Enter a valid USN (min 5 chars).</span>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="email">Email Address <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">✉️</span>
                                    <input type="email" id="email" name="email" placeholder="kumudavgowda2006@gmail.com" required>
                                </div>
                                <span class="error-msg" id="emailError">Enter a valid email address.</span>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">📞</span>
                                    <input type="tel" id="phone" name="phone" placeholder="9353134180" maxlength="10" required>
                                </div>
                                <span class="error-msg" id="phoneError">Enter a valid 10-digit mobile number.</span>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="dob">Date of Birth <span class="req">*</span> <small id="ageDisplay" class="age-badge"></small></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">📅</span>
                                    <input type="date" id="dob" name="dob" required>
                                </div>
                                <span class="error-msg" id="dobError">Please select your date of birth.</span>
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">⚧</span>
                                    <select id="gender" name="gender" required>
                                        <option value="">Select gender</option>
                                        <option value="Female">Female</option>
                                        <option value="Male">Male</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <span class="error-msg" id="genderError">Please select your gender.</span>
                            </div>
                        </div>

                        <div class="step-nav">
                            <button type="button" class="btn-primary-submit next-step" data-next="2">Next: Academic Info →</button>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="form-step" id="step2" style="display: none;">
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="college">College / Institution <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">🏛️</span>
                                    <input type="text" id="college" name="college" value="Bangalore Institute of Technology" required>
                                </div>
                                <span class="error-msg" id="collegeError">Enter your college name.</span>
                            </div>

                            <div class="form-group">
                                <label for="semester">Current Semester <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">🎓</span>
                                    <select id="semester" name="semester" required>
                                        <option value="3rd Semester">3rd Semester</option>
                                        <option value="5th Semester" selected>5th Semester</option>
                                        <option value="7th Semester">7th Semester</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="department">Department <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">💻</span>
                                    <select id="department" name="department" required>
                                        <option value="Computer Science & Engineering">Computer Science &amp; Engineering</option>
                                        <option value="Information Science & Engineering">Information Science &amp; Engineering</option>
                                        <option value="Artificial Intelligence & ML">Artificial Intelligence &amp; ML</option>
                                        <option value="Electronics & Communication">Electronics &amp; Communication</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="course">Program Track <span class="req">*</span></label>
                                <div class="input-with-icon">
                                    <span class="field-icon">🚀</span>
                                    <select id="course" name="course" required>
                                        <option value="">Select track</option>
                                        <option value="Full-Stack Web Engineering">Full-Stack Web Engineering</option>
                                        <option value="Generative AI & LLM Systems">Generative AI &amp; LLM Systems</option>
                                        <option value="Cloud & DevOps Architecture">Cloud &amp; DevOps Architecture</option>
                                        <option value="Cybersecurity & Network Defense">Cybersecurity &amp; Network Defense</option>
                                    </select>
                                </div>
                                <span class="error-msg" id="courseError">Please select a program track.</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Residential Address <span class="req">*</span> <small id="charCount" class="char-counter">(0/180)</small></label>
                            <div class="input-with-icon textarea-wrap">
                                <span class="field-icon">📍</span>
                                <textarea id="address" name="address" rows="2" maxlength="180" placeholder="Street, City, State, Country" required></textarea>
                            </div>
                            <span class="error-msg" id="addrError">Please enter your residential address.</span>
                        </div>

                        <div class="step-nav">
                            <button type="button" class="btn-secondary-outline prev-step" data-prev="1">← Back</button>
                            <button type="button" class="btn-primary-submit next-step" data-next="3">Next: Skills &amp; Photo →</button>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="form-step" id="step3" style="display: none;">
                        <div class="form-group">
                            <label>Select Technical Skills (Click to Toggle)</label>
                            <div class="skill-chips">
                                <label class="chip"><input type="checkbox" name="skills[]" value="HTML5 & CSS3" checked><span>HTML5 &amp; CSS3</span></label>
                                <label class="chip"><input type="checkbox" name="skills[]" value="JavaScript & jQuery" checked><span>JavaScript &amp; jQuery</span></label>
                                <label class="chip"><input type="checkbox" name="skills[]" value="PHP & MySQL" checked><span>PHP &amp; MySQL</span></label>
                                <label class="chip"><input type="checkbox" name="skills[]" value="Python & Flask"><span>Python &amp; Flask</span></label>
                                <label class="chip"><input type="checkbox" name="skills[]" value="Generative AI"><span>Generative AI</span></label>
                                <label class="chip"><input type="checkbox" name="skills[]" value="Git & Cloud"><span>Git &amp; Cloud</span></label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="photo">Upload Profile Photo (Optional – JPG/PNG)</label>
                            <div class="input-with-icon">
                                <span class="field-icon">🖼️</span>
                                <input type="file" id="photo" name="photo" accept="image/png, image/jpeg, image/webp">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="declaration-box">
                                <input type="checkbox" id="declareCheck" required>
                                <span>I confirm that all academic and personal details entered above are accurate.</span>
                            </label>
                            <span class="error-msg" id="declareError">Please tick the declaration box before submitting.</span>
                        </div>

                        <div class="step-nav">
                            <button type="button" class="btn-secondary-outline prev-step" data-prev="2">← Back</button>
                            <button type="submit" class="btn-primary-submit">➤ Submit Application</button>
                        </div>
                    </div>
                </form>

            <?php else: ?>
                <h2 class="form-title">Verified Admission Slip</h2>
                <p class="form-desc">Submitted &amp; formatted via PHP server processing.</p>

                <div class="success-alert">
                    ✓ Registration confirmed! Keep your Application ID for future verification.
                </div>

                <?php if ($photoDataUri !== ""): ?>
                    <div class="uploaded-photo-box">
                        <img src="<?= $photoDataUri ?>" alt="Applicant Photo" class="applicant-avatar">
                    </div>
                <?php endif; ?>

                <div class="receipt-box" id="outputCard">
                    <table class="receipt-table">
                        <?php foreach ($data as $label => $value): ?>
                            <tr>
                                <th><?= $label ?></th>
                                <td><?= nl2br($value) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <div class="receipt-actions">
                    <button type="button" id="printReceipt" class="btn-primary-submit">🖨️ Print / Save PDF</button>
                    <a href="index.php" class="btn-secondary-outline">← New Application</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>