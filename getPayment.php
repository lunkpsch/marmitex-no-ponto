<?php
header('Content-Type: application/json');
echo json_encode([
    "success" => true,
    "token" => bin2hex(random_bytes(16))
]);
exit;
?>
