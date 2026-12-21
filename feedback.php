
<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = '';
$email = '';
$rating = '';
$captcha = '';

$captchaQuestion = newCaptcha();

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $rating = trim((string) ($_POST['rating'] ?? ''));
    $captcha = trim((string) ($_POST['captcha'] ?? ''));

    // Check CSRF token
    if (!isValidToken($_POST['token'] ?? '')) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Validate name
    if ($name === '' || strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    // Validate email using PHP
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Masukkan alamat email yang sah.';
    }

    // Validate rating using PHP
    if (
        $rating === '' ||
        filter_var($rating, FILTER_VALIDATE_INT) === false ||
        (int)$rating < 1 ||
        (int)$rating > 5
    ) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // Validate CAPTCHA
    if (!isCorrectCaptcha($captcha)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    // Success
    if (empty($errors)) {
        $success = true;
    }

    // Generate new CAPTCHA
    $captchaQuestion = newCaptcha();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Form</title>
</head>
<body>

    <h2>Feedback Form</h2>

    <?php if ($success): ?>

        <h3>Feedback Submitted Successfully!</h3>

        <p>
            Terima kasih,
            <?= escape($name) ?>.
        </p>

        <p>
            Email: <?= escape($email) ?>
        </p>

        <p>
            Penilaian anda: <?= escape($rating) ?>
        </p>

    <?php else: ?>

        <?php if (!empty($errors)): ?>
            <div style="color: red;">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="token"
                value="<?= escape(csrfToken()) ?>"
            >

            <label>Name:</label><br>
            <input
                type="text"
                name="name"
                value="<?= escape($name) ?>"
                required
            >
            <br><br>

            <label>Email:</label><br>
            <input
                type="text"
                name="email"
                value="<?= escape($email) ?>"
                required
            >
            <br><br>

            <label>Rating (1-5):</label><br>
            <input
                type="text"
                name="rating"
                value="<?= escape($rating) ?>"
                required
            >
            <br><br>

            <label>CAPTCHA:</label><br>
            <p><?= escape($captchaQuestion) ?></p>

            <input
                type="text"
                name="captcha"
                required
            >
            <br><br>

            <button type="submit">Submit Feedback</button>

        </form>

    <?php endif; ?>

</body>
</html>
