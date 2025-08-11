
<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../../include/leave.php');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ApiResponse::error('Method not allowed', 405);
}

$session = validateSession();

if (empty($_GET['id'])) {
    ApiResponse::error('Leave ID is required');
}

$leaveId = intval($_GET['id']);

try {
    $leave = new Leave();
    $leaveData = $leave->single_leave($leaveId);
    
    if (!$leaveData) {
        ApiResponse::notFound('Leave not found');
    }
    
    // Check if user has permission to view this leave
    if ($session['EMPPOSITION'] !== 'Administrator' && $leaveData->EMPLOYID !== $session['EMPLOYID']) {
        ApiResponse::unauthorized('You can only view your own leaves');
    }
    
    ApiResponse::success($leaveData, 'Leave retrieved successfully');
} catch (Exception $e) {
    ApiResponse::error('Failed to retrieve leave: ' . $e->getMessage());
}
?>
