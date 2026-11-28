
<?php

/*
|--------------------------------------------------------------------------
| Example Database Configuration
|--------------------------------------------------------------------------
| Copy this file to config.php on a PHP server.
| Update the database path for your own environment.
| Never publish real credentials or private database files.
|--------------------------------------------------------------------------
*/

$databasePath = __DIR__ . '/data/portfolio.db';

try {

    $pdo = new PDO(
        'sqlite:' . $databasePath,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {

    error_log('Database connection failed: ' . $e->getMessage());

    http_response_code(500);
    exit('Database connection could not be established.');

}

?>
