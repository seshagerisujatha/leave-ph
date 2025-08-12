<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $empid = $input['empid'];
    $leave_type = $input['leave_type'];
    $leave_from = $input['leave_from'];
    $leave_to = $input['leave_to'];
    $leave_reason = $input['leave_reason'];
    $applied_date = date('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare("INSERT INTO tblleave (empid, leave_type, leave_from, leave_to, leave_reason, leave_status, applied_date) VALUES (?, ?, ?, ?, ?, 'Pending', ?)");
        $stmt->execute([$empid, $leave_type, $leave_from, $leave_to, $leave_reason, $applied_date]);

        echo json_encode([
            'success' => true,
            'message' => 'Leave application submitted successfully'
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Only POST method allowed'
    ]);
}
?>