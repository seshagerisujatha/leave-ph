
<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../../include/member.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ApiResponse::error('Method not allowed', 405);
}

$input = getJsonInput();

if (empty($input['user_email']) || empty($input['user_pass'])) {
    ApiResponse::error('Email and password are required');
}

$email = trim($input['user_email']);
$password = trim($input['user_pass']);

try {
    $user = new User();
    $result = $user->AuthenticateUser($email, $password);
    
    if ($result) {
        session_start();
        
        // Get user details
        $mydb = new Database();
        $mydb->setQuery("SELECT * FROM tblemploye WHERE EMPID = '{$_SESSION['EMPID']}'");
        $userData = $mydb->loadSingleResult();
        
        $response = [
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'EMPID' => $_SESSION['EMPID'],
                'EMPLOYID' => $_SESSION['EMPLOYID'],
                'EMPNAME' => $_SESSION['EMPNAME'],
                'USERNAME' => $_SESSION['USERNAME'],
                'EMPPOSITION' => $_SESSION['EMPPOSITION'],
                'COMPANY' => $_SESSION['COMPANY'],
                'DEPARTMENT' => $_SESSION['DEPARTMENT'],
                'AVELEAVE' => $userData->AVELEAVE ?? 0
            ]
        ];
        
        echo json_encode($response);
    } else {
        ApiResponse::error('Invalid credentials');
    }
} catch (Exception $e) {
    ApiResponse::error('Login failed: ' . $e->getMessage());
}
?>
