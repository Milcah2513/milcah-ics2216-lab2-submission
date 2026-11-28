
<?php

require_once __DIR__ . '/config.php';

// Accept POST requests only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed. Please submit the contact form.');
}

// Collect and clean submitted data.
$name = trim($_POST['sender_name'] ?? '');
$email = trim($_POST['sender_email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate required fields.
if ($name === '' || $email === '' || $message === '') {
    http_response_code(400);
    exit('Please complete all fields.');
}

// Validate email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

// Enforce maximum lengths.
if (
    strlen($name) > 100 ||
    strlen($email) > 150 ||
    strlen($message) > 5000
) {
    http_response_code(400);
    exit('One or more fields exceed the allowed length.');
}

try {

    // Use a prepared statement to prevent SQL injection.
    $sql = "
        INSERT INTO enquiry
        (profile_id, sender_name, sender_email, message)
        VALUES (:profile_id, :sender_name, :sender_email, :message)
    ";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        ':profile_id' => 1,
        ':sender_name' => $name,
        ':sender_email' => $email,
        ':message' => $message
    ]);

    echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Enquiry Submitted</title>
        </head>
        <body>
            <h2>Thank you for contacting Milcah!</h2>
            <p>Your enquiry has been submitted successfully.</p>
            <a href='contact-test.html'>Return to contact page</a>
        </body>
        </html>
    ";

} catch (PDOException $e) {

    // Keep technical database details out of public responses.
    error_log('Enquiry submission failed: ' . $e->getMessage());

    http_response_code(500);
    echo 'Sorry, your enquiry could not be saved. Please try again later.';
}

?>
