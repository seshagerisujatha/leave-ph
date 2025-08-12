
<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../../include/leave.php');
require_once(__DIR__ . '/../../include/member.php');

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    ApiResponse::error('Method not allowed', 405);
}

$session = validateSession();
$input = getJsonInput();

if (empty($_GET['id'])) {
    ApiResponse::error('Leave ID is required');
}

$leaveId = intval($_GET['id']);

// Only admin can update leave status
if ($session['EMPPOSITION'] !== 'Administrator') {
    ApiResponse::unauthorized('Only administrators can update leave status');
}

if (empty($input['LEAVESTATUS']) || empty($input['ADMINREMARKS'])) {
    ApiResponse::error('Leave status and admin remarks are required');
}

try {
    // Get leave details
    $leave = new Leave();
    $leaveData = $leave->single_leave($leaveId);
    
    if (!$leaveData) {
        ApiResponse::notFound('Leave not found');
    }
    
    // Get employee details for leave calculation
    $user = new User();
    $userData = $user->single_emp($leaveData->EMPLOYID);
    
    $LEAVESTATUS = $input['LEAVESTATUS'];
    $ADMINREMARKS = $input['ADMINREMARKS'];
    $REMLEAVE = $userData->AVELEAVE - $leaveData->NODAYS;
    
    $Leave = new Leave();
    $Leave->LEAVESTATUS = $LEAVESTATUS;
    $Leave->ADMINREMARKS = $ADMINREMARKS;
    $Leave->DATEPOSTED = date("Y-m-d");
    
    // Handle leave approval/rejection logic
    if ($REMLEAVE <= 0 && $leaveData->TYPEOFLEAVE !== 'UNPAID LEAVE') {
        if ($LEAVESTATUS === 'APPROVED') {
            $Leave->LEAVESTATUS = 'REJECTED';
            $Leave->ADMINREMARKS = 'Insufficient leave balance';
        }
    }
    
    $result = $Leave->update($leaveId);
    
    if ($result && $LEAVESTATUS === 'APPROVED' && $REMLEAVE > 0) {
        // Update employee's available leave
        $user = new User();
        $user->AVELEAVE = $REMLEAVE;
        $user->update($userData->EMPID);
    }
    
    if ($result) {
        ApiResponse::success($Leave, 'Leave updated successfully');
    } else {
        ApiResponse::error('Failed to update leave');
    }
} catch (Exception $e) {
    ApiResponse::error('Failed to update leave: ' . $e->getMessage());
}
?>
