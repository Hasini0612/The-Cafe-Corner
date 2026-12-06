<?php

function connectToDatabase()
{
    $configPath = __DIR__ . '/config.local.php';
    if (!is_file($configPath)) {
        error_log('Local database configuration is missing. Copy config.local.example.php to config.local.php.');
        return false;
    }

    $config = require $configPath;
    $requiredKeys = ['host', 'username', 'password', 'database'];
    if (!is_array($config)) {
        error_log('Local database configuration must return an array.');
        return false;
    }

    foreach ($requiredKeys as $key) {
        if (!array_key_exists($key, $config) || !is_string($config[$key])) {
            error_log('Local database configuration is invalid.');
            return false;
        }
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = mysqli_connect(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database']
    );

    if (!$connection) {
        error_log('Database connection failed: ' . mysqli_connect_error());
        return false;
    }

    if (!mysqli_set_charset($connection, 'utf8mb4')) {
        error_log('Database character set setup failed: ' . mysqli_error($connection));
        mysqli_close($connection);
        return false;
    }

    return $connection;
}
