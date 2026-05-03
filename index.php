<?php
declare(strict_types=1);

// Front redirect for WAMP:
// opening http://localhost/banane_akono/ will load the public entry point.

$query = $_SERVER['QUERY_STRING'] ?? '';
$target = 'public/index.php';

if ($query !== '') {
    $target .= '?' . $query;
} else {
    $target .= '?r=home';
}

header('Location: ' . $target);
exit;

