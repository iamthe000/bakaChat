<?php
session_start();

// ログインしていない場合はメッセージを返さない
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo "ログインしてください。";
    exit;
}

// messages.jsonからメッセージを取得
$messagesFile = '../messages.json';
if (file_exists($messagesFile)) {
    $messages = json_decode(file_get_contents($messagesFile), true) ?? [];

    // メッセージをHTML形式で返す
    foreach ($messages as $message) {
        echo "<p><strong>" . htmlspecialchars($message['username']) . ":</strong> " . htmlspecialchars($message['message']) . "</p>";
    }
}
?>
