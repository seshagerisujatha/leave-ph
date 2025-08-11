
<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../../include/leave.php');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ApiResponse::error('Method not allowed', 405);
}

$session = validateSession();

try {
    $mydb = new Database();
    
    if ($session['EMPPOSITION'] === 'Administrator') {
        // Admin can see all leaves
        $mydb->setQuery("SELECT l.*, e.EMPNAME FROM tblleave l 
                        LEFT JOIN tblemploye e ON l.EMPLOYID = e.EMPLOYID 
                        ORDER BY l.DATEPOSTED DESC");
    } else {
        // Employee can only see their own leaves
        $mydb->setQuery("SELECT l.*, e.EMPNAME FROM tblleave l 
                        LEFT JOIN tblemploye e ON l.EMPLOYID = e.EMPLOYID 
                        WHERE l.EMPLOYID = '{$session['EMPLOYID']}' 
                        ORDER BY l.DATEPOSTED DESC");
    }
    
    $leaves = $mydb->loadResultList();
    
    ApiResponse::success($leaves, 'Leaves retrieved successfully');
} catch (Exception $e) {
    ApiResponse::error('Failed to retrieve leaves: ' . $e->getMessage());
}
?>
