<?php

$uri = 'http://127.0.0.1:8000/cab/virtualtour';

$options = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: PHP-script\r\n"
    ]
];
$context = stream_context_create($options);

$content = @file_get_contents($uri, false, $context);
if ($content === false) {
    echo "ERROR\n";
    exit(1);
}

if (strpos($content, 'Automated Test Tour') !== false) {
    echo "FOUND\n";
    exit(0);
}

echo "NOT FOUND\n";
exit(0);
