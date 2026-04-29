<?php
// app/autoload.php

spl_autoload_register(function ($class) {
    // Namespace prefix
    $prefix = 'App\\';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/';

    // Config special case (outside app)
    if (strpos($class, 'App\\Config\\') === 0) {
        $base_dir = dirname(__DIR__) . '/config/';
        $prefix = 'App\\Config\\';
    }

    // Does the class use the prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Split class name to adjust namespace-to-directory mapping
    $parts = explode('\\', $relative_class);

    // Lowercase the first part (e.g., Controllers -> controllers, Models -> models)
    if (count($parts) > 1) {
        $parts[0] = strtolower($parts[0]);
    }

    // Attempt to require the file
    $file = $base_dir . implode('/', $parts) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
