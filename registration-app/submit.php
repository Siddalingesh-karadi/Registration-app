<?php
// Helper to safely escape any text before outputting it into HTML (prevents XSS)
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Helper to read and trim a POST field safely
function field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

// Helper to count UTF-8 characters even if the mbstring extension is not enabled
function textLength($text) {
    if (function_exists('mb_strlen')) {
        return mb_strlen($text, 'UTF-8');
    }
    return preg_match_all('/./us', $text);
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Method Not Allowed</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <main class="sheet">
        <header>
          <h1>Method Not Allowed</h1>
          <p class="subtitle">This page accepts form submissions via POST only.</p>
        </header>
        <p>Please complete and submit the registration form instead of opening this URL directly.</p>
        <a class="btn" href="index.html">Back to form</a>
      </main>
    </body>
    </html>
    <?php
    exit;
}

// Allowed values for dropdown, radio buttons, and checkboxes
$allowedCourses = ['BCA', 'MCA', 'B.E. Computer Science', 'B.Sc. IT'];
$allowedGenders = ['Female', 'Male', 'Other'];
$allowedSkills  = ['HTML/CSS', 'JavaScript', 'PHP'];

// Read submitted values
$name    = field('name');
$email   = field('email');
$phone   = field('phone');
$dob     = field('dob');
$course  = field('course');
$gender  = field('gender');
$address = field('address');

// Keep only string skill values that match our allowed list
$rawSkills = isset($_POST['skills']) && is_array($_POST['skills']) ? $_POST['skills'] : [];
$skills = [];
foreach ($rawSkills as $skill) {
    if (is_string($skill) && in_array($skill, $allowedSkills, true) && !in_array($skill, $skills, true)) {
        $skills[] = $skill;
    }
}

// ---- Server-side validation (never trust client-side validation alone) ----
$errors = [];

if ($name === '') {
    $errors[] = 'Full name is required.';
} elseif (!preg_match('/^(?=.*\p{L})[\p{L} .\'-]{2,60}$/u', $name)) {
    $errors[] = 'Full name must be 2–60 characters and contain letters only.';
}

if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email address is not valid.';
}

if ($phone === '') {
    $errors[] = 'Mobile number is required.';
} elseif (!preg_match('/^[6-9]\d{9}$/', $phone)) {
    $errors[] = 'Mobile number must be 10 digits starting with 6–9.';
}

if ($dob === '') {
    $errors[] = 'Date of birth is required.';
} else {
    // Parse strictly as YYYY-MM-DD and ensure it is strictly before today
    $dobDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
    $today   = new DateTimeImmutable('today');
    if (!$dobDate || $dobDate->format('Y-m-d') !== $dob || $dobDate >= $today) {
        $errors[] = 'Date of birth must be a valid date in the past.';
    }
}

if ($course === '' || !in_array($course, $allowedCourses, true)) {
    $errors[] = 'Please choose a valid course.';
}

if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid gender.';
}

if (count($skills) === 0) {
    $errors[] = 'Please select at least one skill.';
}

if ($address === '') {
    $errors[] = 'Address is required.';
} elseif (textLength($address) > 200) {
    $errors[] = 'Address must be 200 characters or fewer.';
}

// Label => value pairs shown in the summary table when validation passes
$data = [
    'Full name'     => $name,
    'Email'         => $email,
    'Mobile'        => $phone,
    'Date of birth' => $dob,
    'Course'        => $course,
    'Gender'        => $gender,
    'Skills'        => implode(', ', $skills),
    'Address'       => $address,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Details</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="sheet">
    <?php if (!empty($errors)): ?>
      <header>
        <h1>Registration Not Completed</h1>
        <p class="subtitle">Please fix the following errors and try again.</p>
      </header>
      <ul class="error-list">
        <?php foreach ($errors as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <header>
        <h1>Registration Successful</h1>
        <p class="subtitle">Submitted on <?= e(date('d M Y')) ?></p>
      </header>
      <table>
        <tbody>
          <?php foreach ($data as $label => $value): ?>
            <tr>
              <th scope="row"><?= e($label) ?></th>
              <td><?= nl2br(e($value)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <a class="btn" href="index.html">Back to form</a>
  </main>
</body>
</html>
