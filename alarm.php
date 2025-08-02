<?php
$method = $_SERVER['REQUEST_METHOD'];
$filepath = 'alarm_data.json';

if ($method === 'POST') {
    // Save alarm time
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['alarmTime'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing alarm time']);
        exit;
    }

    file_put_contents($filepath, json_encode([
        'alarmTime' => $data['alarmTime'],
        'timestamp' => time()
    ]));

    echo json_encode(['status' => 'success', 'message' => 'Alarm time saved']);
}
else if ($method === 'GET') {
    // Return saved alarm time
    if (file_exists($filepath)) {
        $content = file_get_contents($filepath);
        echo $content;
    } else {
        echo json_encode(['alarmTime' => null]);
    }
}
else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
?>
