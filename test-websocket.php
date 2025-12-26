<?php
$url = 'http://localhost:3000/notify';
$data = ['type' => 'test', 'message' => 'Hello WebSocket'];

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/json',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "❌ PHP cannot connect to WebSocket server\n";
    $error = error_get_last();
    echo "Error: " . $error['message'];
} else {
    echo "✅ PHP successfully sent notify to WebSocket\n";
    echo "Response: " . $result;
}
