<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <title>PHP deployment</title>
</head>
<body>
    <h1>Hello from PHP-FPM</h1>
    <p>7 + 5 = <?= 7 + 5 ?></p>
    <p>PHP handler: <?= PHP_SAPI ?></p>
</body>
</html>
