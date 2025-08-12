
<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../../include/leave.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ApiResponse::error('Method not allowed', 405);
}

$session = validateSession();
$input = getJsonInput();

// Validate required fields
$required = ['EMPLOYID', 'DATESTART', 'DATEEND', 'SHIFTTIME', 'TYPEOFLEAVE', 'REASON'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        ApiResponse::error("$field is required");
    }
}

// Non-admin users can only create leaves for themselves
if ($session['EMPPOSITION'] !== 'Administrator' && $input['EMPLOYID'] !== $session['EMPLOYID']) {
    ApiResponse::unauthorized('You can only create leaves for yourself');
}

try {
    $EMPLOYID = $input['EMPLOYID'];
    $DATESTART = $input['DATESTART'];
    $DATEEND = $input['DATEEND'];
    $SHIFTTIME = $input['SHIFTTIME'];
    $TYPEOFLEAVE = $input['TYPEOFLEAVE'];
    $REASON = $input['REASON'];
    
    // Calculate number of days
    $NODAYS = 0;
    if ($SHIFTTIME == 'AM' || $SHIFTTIME == 'PM') {
        $DF = date_create($DATESTART);
        $DT = date_create($DATEEND);
        $diff = date_diff($DF, $DT);
        $NODAYS = ((1 + ($diff->format("%a"))) / 2);
    } elseif ($SHIFTTIME == 'All Day') {
        $DF = date_create($DATESTART);
        $DT = date_create($DATEEND);
        $diff = date_diff($DF, $DT);
        $NODAYS = (1 + $diff->format("%a"));
    }
    
    $Leave = new Leave();
    $Leave->EMPLOYID = $EMPLOYID;
    $Leave->DATESTART = $DATESTART;
    $Leave->DATEEND = $DATEEND;
    $Leave->NODAYS = $NODAYS;
    $Leave->SHIFTTIME = $SHIFTTIME;
    $Leave->TYPEOFLEAVE = $TYPEOFLEAVE;
    $Leave->REASON = $REASON;
    $Leave->LEAVESTATUS = 'PENDING';
    $Leave->ADMINREMARKS = 'N/A';
    $Leave->DATEPOSTED = date("Y-m-d");
    
    $result = $Leave->create();
    
    if ($result) {
        ApiResponse::success($Leave, 'Leave application created successfully');
    } else {
        ApiResponse::error('Failed to create leave application');
    }
} catch (Exception $e) {
    ApiResponse::error('Failed to create leave: ' . $e->getMessage());
}
?>
