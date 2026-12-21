
<?php
require_once 'security.php';

$errors = [];
$success = '';

$name = '';
$email = '';
$rating = '';
$captcha = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form input
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $rating = trim((string) filter_input(INPUT_POST, 'rating'));
    $captcha = trim((string) filter_input(INPUT_POST, 'captcha'));
    $token = (string) filter_input(INPUT_POST, 'csrfToken');

    // Check CSRF token
    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Validate name
    if ($name === '') {
        $errors[] = 'Nama diperlukan.';
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Sila masukkan alamat e-mel yang sah.';
    }

    // Validate rating
    if (!filter_var($rating, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5]
    ])) {
        $errors[] = 'Rating mestilah antara 1 hingga 5.';
    }

    // Validate CAPTCHA
    if (!isCorrectCaptcha($captcha)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    // Show result
    if (empty($errors)) {
        $success = 'Terima kasih! Maklum balas anda berjaya dihantar.';
        $name = '';
        $email = '';
        $rating = '';
    }
}

// Generate new CAPTCHA question
$captchaQuestion = newCaptcha();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Feedback Form</title>
</head>
<body>

<h2>Borang Maklum Balas</h2>

<?php if (!empty($errors)): ?>
    <div style="color: red;">
        <?php foreach ($errors as $error): ?>
            <p><?= escape($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <p style="color: green;"><?= escape($success) ?></p>
<?php endif; ?>

<form method="POST" action="feedback.php">

    <input type="hidden" name="csrfToken"
           value="<?= escape(csrfToken()) ?>">

    <p>
        Nama:
        <input type="text" name="name"
               value="<?= escape($name) ?>">
    </p>

    <p>
        E-mel:
        <input type="email" name="email"
               value="<?= escape($email) ?>">
    </p>

    <p>
        Rating (1-5):
        <input type="number" name="rating"
               value="<?= escape($rating) ?>">
    </p>

    <p>
        CAPTCHA: <?= escape($captchaQuestion) ?> =
        <input type="text" name="captcha">
    </p>

    <button type="submit">Hantar</button>

</form>

</body>
</html>
