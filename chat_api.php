<?php
// chat_api.php
// Clean output buffer to prevent whitespace issues
ob_start(); 
error_reporting(0);
ini_set('display_errors', 0);

include 'config.php';

// Prepare JSON Header
header('Content-Type: application/json');

// 1. Check Auth
if (!isset($_SESSION['user_id'])) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$my_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// 2. Handle Actions
if ($action === 'send') {
    $receiver_id = intval($_POST['receiver_id']);
    $message = trim($_POST['message']);

    if (!empty($message) && $receiver_id > 0) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $my_id, $receiver_id, $message);
        if ($stmt->execute()) {
            $response = ['status' => 'success'];
        } else {
            $response = ['status' => 'error', 'message' => 'DB Error'];
        }
        $stmt->close();
    } else {
        $response = ['status' => 'error', 'message' => 'Empty message'];
    }
} 
elseif ($action === 'fetch') {
    $other_id = intval($_POST['other_id']);
    
    // Mark messages from them as read
    $upd = $conn->prepare("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=?");
    $upd->bind_param("ii", $other_id, $my_id);
    $upd->execute();
    $upd->close();

    // Fetch conversation
    $sql = "SELECT * FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
            OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY id ASC";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $my_id, $other_id, $other_id, $my_id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    $messages = [];
    while ($row = $res->fetch_assoc()) {
        $messages[] = [
            'type' => ($row['sender_id'] == $my_id) ? 'me' : 'them',
            'msg'  => htmlspecialchars($row['message']),
            'time' => date('h:i A', strtotime($row['created_at']))
        ];
    }
    $response = $messages; // Return array directly
} 
else {
    $response = ['status' => 'error', 'message' => 'Invalid Action'];
}

// Final Output
ob_clean(); // Clear buffer
echo json_encode($response);
exit;
?>