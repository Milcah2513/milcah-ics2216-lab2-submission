
<?php

// Configure secure session cookies before starting the session.
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Strict'
]);

session_start();

require_once __DIR__ . '/config.php';

// Read the administrator password hash from the server environment.
$adminPasswordHash = getenv('MILCAH_ADMIN_PASSWORD_HASH');

if (!$adminPasswordHash) {
    http_response_code(503);
    exit('Administrator authentication is not configured.');
}

// Escape output before displaying user-submitted information.
function escapeOutput($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Generate a CSRF token for form protection.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle logout.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['logout'])
) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Strict'
        ]);
    }

    session_destroy();

    header('Location: admin.php');
    exit;
}

// Handle administrator login.
$error = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['password'])
) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $password = $_POST['password'];

    if (password_verify($password, $adminPasswordHash)) {

        session_regenerate_id(true);

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: admin.php');
        exit;

    } else {

        $error = 'Incorrect password. Please try again.';
    }
}

// Check administrator authentication.
$loggedIn = !empty($_SESSION['admin_logged_in']);

$enquiries = [];
$totalEnquiries = 0;

// Retrieve enquiries only after successful login.
if ($loggedIn) {

    try {

        $statement = $pdo->query("
            SELECT
                enquiry_id,
                sender_name,
                sender_email,
                message,
                sent_at
            FROM enquiry
            ORDER BY enquiry_id DESC
        ");

        $enquiries = $statement->fetchAll();

        $totalEnquiries = count($enquiries);

    } catch (PDOException $e) {

        error_log(
            'Admin enquiry retrieval failed: ' . $e->getMessage()
        );

        http_response_code(500);
        exit('Unable to retrieve enquiries at this time.');
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Milcah Portfolio | Administration</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f7fc;
            color: #263445;
            margin: 0;
            padding: 30px 16px;
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }

        h1 {
            color: #1768b5;
        }

        .stat {
            background: #eaf3fc;
            padding: 18px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .enquiry {
            border: 1px solid #e0e7ef;
            padding: 16px;
            border-radius: 8px;
            margin: 15px 0;
            overflow-wrap: anywhere;
        }

        .button {
            background: #1768b5;
            color: white;
            border: 0;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        input {
            display: block;
            width: 100%;
            max-width: 350px;
            padding: 11px;
            margin: 10px 0;
            border: 1px solid #ccd6e0;
            border-radius: 5px;
        }

        .error {
            color: #b42318;
        }

    </style>

</head>

<body>

<main class="container">

    <?php if (!$loggedIn): ?>

        <h1>Administrator Login</h1>

        <p>Sign in to view portfolio enquiries.</p>

        <?php if ($error !== ''): ?>

            <p class="error">
                <?= escapeOutput($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="admin.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= escapeOutput($_SESSION['csrf_token']) ?>"
            >

            <label for="password">
                Administrator Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
            >

            <button class="button" type="submit">
                Login
            </button>

        </form>

    <?php else: ?>

        <h1>Enquiry Dashboard</h1>

        <p>
            Welcome to the portfolio administration dashboard.
        </p>

        <section class="stat">

            <strong>Total Enquiries Received</strong>

            <h2>
                <?= $totalEnquiries ?>
            </h2>

        </section>

        <h2>Recent Enquiries</h2>

        <?php if (empty($enquiries)): ?>

            <p>No enquiries have been received yet.</p>

        <?php else: ?>

            <?php foreach ($enquiries as $enquiry): ?>

                <article class="enquiry">

                    <h3>
                        <?= escapeOutput($enquiry['sender_name']) ?>
                    </h3>

                    <p>
                        <strong>Email:</strong>
                        <?= escapeOutput($enquiry['sender_email']) ?>
                    </p>

                    <p>
                        <strong>Message:</strong><br>

                        <?= nl2br(
                            escapeOutput($enquiry['message'])
                        ) ?>
                    </p>

                    <small>
                        Received:
                        <?= escapeOutput($enquiry['sent_at']) ?>
                    </small>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <form method="POST" action="admin.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= escapeOutput($_SESSION['csrf_token']) ?>"
            >

            <button
                class="button"
                type="submit"
                name="logout"
                value="1"
            >
                Logout
            </button>

        </form>

    <?php endif; ?>

</main>

</body>
</html>
