<?php
session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function field($key) { return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : ''; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$errors = [];
if (!isset($_SESSION['token']) || !hash_equals($_SESSION['token'], field('token'))) $errors[] = 'Session expired. Open the form again.';
$name = field('name'); $email = field('email'); $phone = field('phone');
$gender = field('gender'); $city = field('city'); $school = field('school');
$qualification = field('qualification'); $marks = field('marks'); $course = field('course'); $reason = field('reason');
foreach (['Full name'=>[$name,100], 'City'=>[$city,100], 'Institution'=>[$school,150]] as $label=>$pair) {
    if ($pair[0] === '' || strlen($pair[0]) > $pair[1]) $errors[] = 'Enter a valid '.$label.'.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email)>150) $errors[] = 'Enter a valid email.';
if (!preg_match('/^[0-9]{10}$/D', $phone)) $errors[] = 'Enter a 10-digit phone number.';
if (!in_array($gender, ['Male','Female','Other','Prefer not to say'], true)) $errors[] = 'Select a gender.';
if (!in_array($qualification, ['PUC / Class 12','Diploma','Undergraduate'], true)) $errors[] = 'Select a qualification.';
if (!is_numeric($marks) || (float)$marks < 0 || (float)$marks > 100) $errors[] = 'Percentage must be between 0 and 100.';
if (!in_array($course, ['Computer Science and Engineering','Information Science and Engineering','Electronics and Communication','Mechanical Engineering'], true)) $errors[] = 'Select a course.';
if (strlen($reason)>500) $errors[] = 'Reason must be at most 500 characters.';
if (field('agree') !== 'yes') $errors[] = 'Accept the declaration.';
if (!$errors) { unset($_SESSION['token']); $reference = 'CA-'.strtoupper(bin2hex(random_bytes(5))); }
else { http_response_code(422); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusApply | Application result</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header><a href="index.php" class="brand">Campus<span>Apply.</span></a><small>APPLICATION RESULT</small></header>
<main class="receipt panel">
<?php if ($errors): ?>
    <h1>Check your application</h1>
    <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <a class="button" href="index.php">Return to form</a>
<?php else: ?>
    <div class="success">✓ Application submitted successfully</div>
    <h1>Welcome, <?= e($name) ?>.</h1>
    <p>Your submitted application is displayed below. This demonstration does not store applications in a database.</p>
    <div class="reference">REFERENCE NUMBER <strong><?= e($reference) ?></strong></div>
    <h2>Application summary</h2>
    <dl>
    <?php foreach (['Full name'=>$name,'Email'=>$email,'Mobile'=>$phone,'Gender'=>$gender,'City'=>$city,'Previous institution'=>$school,'Qualification'=>$qualification,'Percentage'=>$marks.'%','Preferred course'=>$course,'Reason'=>$reason ?: 'Not provided'] as $label=>$value): ?>
        <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
    <?php endforeach; ?>
    </dl>
    <button id="print">Print / Save PDF</button>
    <a class="button secondary" href="index.php">New application</a>
<?php endif; ?>
</main>
<footer>CampusApply · Academic demonstration</footer>
</body>
</html>
