<?php
$submitted = false;
$data = [];$photoDataUri = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted = true;
    date_default_timezone_set("Asia/Kolkata");
    $submissionTime = date("d M Y, h:i A");
    $regId = "BIT-" . rand(10000, 99999);

    $skills = isset($_POST['skills']) && is_array($_POST['skills'])
        ? implode(", ", array_map('htmlspecialchars', $_POST['skills']))
        : "None selected";

    // Handle optional profile photo upload in memory for instant browser display
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = mime_content_type($_FILES['photo']['tmp_name']);
        if (in_array($fileType, $allowedTypes)) {$imgBase64 = base64_encode(file_get_contents($_FILES['photo']['tmp_name']));$photoDataUri = "data:" . $fileType . ";base64," . $imgBase64;
        }
    }

    $data = [
        "Registration ID" => $regId,
        "Full Name" => htmlspecialchars(trim($_POST['fullname'] ?? '')),
        "USN / Roll Number" => htmlspecialchars(trim($_POST['usn'] ?? '')),
        "Date of Birth" => htmlspecialchars(trim($_POST['dob'] ?? '')),
        "Gender" => htmlspecialchars($_POST['gender'] ?? ''),
        "Email Address" => htmlspecialchars(trim($_POST['email'] ?? '')),
        "Phone Number" => htmlspecialchars(trim($_POST['phone'] ?? '')),
        "College / Institution" => htmlspecialchars(trim($_POST['college'] ?? '')),
        "Department & Sem" => htmlspecialchars($_POST['department'] ?? '') . " (" . htmlspecialchars($_POST['semester'] ?? '') . ")",
        "Selected Track" => htmlspecialchars($_POST['course'] ?? ''),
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
    <title>Online Application Portal | Assignment 2</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="wrapper">
    <div class="top-bar">
        <span class="portal-badge">Web Technologies • Assignment 2</span>
        <button type="button" id="themeToggle" class="theme-btn">✨ Switch Theme</button>
    </div>

    <?php if (!$submitted): ?>
        <header class="form-header">
            <h1>Online Application Form</h1>
            <p class="subtitle">Student Workshop & Hackathon Portal 2026</p>
        </header>

        <form id="regForm" method="POST" action="index.php" enctype="multipart/form-data" novalidate>
            <div class="grid-2">
                <div class="form-group">
                    <label for="fullname">Full Name *</label>
                    <input type="text" id="fullname" name="fullname" placeholder="e.g., Kumuda V" required>
                    <span class="error-msg" id="nameError">Enter at least 3 characters.</span>
                </div>

                <div class="form-group">
                    <label for="usn">USN / Roll Number *</label>
                    <input type="text" id="usn" name="usn" placeholder="e.g., 1BI24CS105" required>
                    <span class="error-msg" id="usnError">Enter a valid USN (min 5 chars).</span>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" id="dob" name="dob" value="2006-05-02" required>
                    <span class="error-msg" id="dobError">Please select your date of birth.</span>
                </div>

                <div class="form-group">
                    <label for="phone">Mobile Number (10 digits) *</label>
                    <input type="tel" id="phone" name="phone" placeholder="9353134180" maxlength="10" required>
                    <span class="error-msg" id="phoneError">Enter a valid 10-digit number.</span>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="kumudavgowda2006@gmail.com" required>
                    <span class="error-msg" id="emailError">Enter a valid email address.</span>
                </div>

                <div class="form-group">
                    <label for="college">College / Institution *</label>
                    <input type="text" id="college" name="college" value="Bangalore Institute of Technology" required>
                    <span class="error-msg" id="collegeError">Enter your college name.</span>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select id="department" name="department">
                        <option value="Computer Science & Engineering">Computer Science & Engineering</option>
                        <option value="Information Science & Engineering">Information Science & Engineering</option>
                        <option value="Artificial Intelligence & ML">Artificial Intelligence & ML</option>
                        <option value="Electronics & Communication">Electronics & Communication</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="semester">Current Semester *</label>
                    <select id="semester" name="semester">
                        <option value="3rd Semester">3rd Semester</option>
                        <option value="5th Semester" selected>5th Semester</option>
                        <option value="7th Semester">7th Semester</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="course">Program / Track Applying For *</label>
                <select id="course" name="course">
                    <option value="Full-Stack Web Development (HTML, JS, PHP)">Full-Stack Web Development (HTML, JS, PHP)</option>
                    <option value="Generative AI & LLM Engineering">Generative AI & LLM Engineering</option>
                    <option value="Cloud Deployment & DevOps">Cloud Deployment & DevOps</option>
                </select>
            </div>

            <div class="form-group">
                <label>Gender *</label>
                <div class="inline-group">
                    <label><input type="radio" name="gender" value="Female" checked> Female</label>
                    <label><input type="radio" name="gender" value="Male"> Male</label>
                    <label><input type="radio" name="gender" value="Other"> Other</label>
                </div>
            </div>

            <div class="form-group">
                <label>Technical Skills</label>
                <div class="inline-group">
                    <label><input type="checkbox" name="skills[]" value="HTML5 & CSS3" checked> HTML5 & CSS3</label>
                    <label><input type="checkbox" name="skills[]" value="JavaScript & jQuery" checked> JS & jQuery</label>
                    <label><input type="checkbox" name="skills[]" value="PHP & MySQL" checked> PHP & MySQL</label>
                    <label><input type="checkbox" name="skills[]" value="Python"> Python</label>
                </div>
            </div>

            <div class="form-group">
                <label for="photo">Upload Passport Photo (Optional - JPG/PNG)</label>
                <input type="file" id="photo" name="photo" accept="image/png, image/jpeg, image/webp">
            </div>

            <div class="form-group">
                <label for="address">Residential Address * <small id="charCount">(0/150)</small></label>
                <textarea id="address" name="address" rows="2" maxlength="150" placeholder="Bengaluru, Karnataka" required></textarea>
                <span class="error-msg" id="addrError">Please enter your address.</span>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-submit">Submit Application</button>
                <button type="button" id="resetBtn" class="btn-secondary">Clear Form</button>
            </div>
        </form>

    <?php else: ?>
        <header class="form-header">
            <h1>Application Confirmation</h1>
            <p class="subtitle">Submitted & Formatted via PHP</p>
        </header>

        <div class="success-banner">
            ✓ Registration received! Your application details have been formatted and displayed below.
        </div>

        <?php if ($photoDataUri !== ""): ?>
            <div class="uploaded-photo-box">
                <img src="<?= $photoDataUri ?>" alt="Applicant Photo" class="applicant-avatar">
            </div>
        <?php endif; ?>

        <div class="receipt-card" id="outputCard">
            <table class="result-table">
                <?php foreach ($data as $label =>$value): ?>
                    <tr>
                        <th><?= $label ?></th>
                        <td><?= nl2br($value) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="btn-row">
            <button type="button" id="printReceipt" class="btn-submit">🖨 Print / Save Receipt</button>
            <a href="index.php" style="flex: 1;"><button type="button" class="btn-secondary" style="width: 100%;">← Register Another</button></a>
        </div>
    <?php endif; ?>
</div>

<script src="script.js"></script>
</body>
</html>