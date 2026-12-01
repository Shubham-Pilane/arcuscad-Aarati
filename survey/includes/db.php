<?php
// ArcusCAD.com Database Configuration & Graceful Fallback
$dbConfigFile = __DIR__ . '/db_config.php';
if (file_exists($dbConfigFile)) {
    require_once $dbConfigFile;
}

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'arcuscad_db');

$conn = null;

try {
    // Attempt connection
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Graceful fallback: log error, but do not halt site execution
    error_log("Database Connection Failed: " . $e->getMessage());
    $conn = null;
}

/**
 * Helper function to safely log quote calculator or contact leads
 */
function saveLead($name, $email, $phone, $company, $service, $message, $type = 'contact', $calculator_data = null) {
    global $conn;
    if (!$conn) {
        // Fallback: log to a file if DB is not connected
        $log_dir = __DIR__ . '/../logs';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        $log_file = $log_dir . '/leads.log';
        $log_entry = sprintf(
            "[%s] TYPE: %s | NAME: %s | EMAIL: %s | PHONE: %s | COMPANY: %s | SERVICE: %s | MSG: %s | EXTRA: %s\n",
            date('Y-m-d H:i:s'),
            $type,
            $name,
            $email,
            $phone,
            $company,
            $service,
            $message,
            $calculator_data ? json_encode($calculator_data) : 'N/A'
        );
        file_put_contents($log_file, $log_entry, FILE_APPEND);
        return true;
    }

    try {
        $sql = "INSERT INTO leads (name, email, phone, company_name, service_required, message, lead_type, calculator_json, created_at) 
                VALUES (:name, :email, :phone, :company, :service, :message, :type, :calc, NOW())";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            ':name' => htmlspecialchars($name),
            ':email' => filter_var($email, FILTER_SANITIZE_EMAIL),
            ':phone' => htmlspecialchars($phone),
            ':company' => htmlspecialchars($company),
            ':service' => htmlspecialchars($service),
            ':message' => htmlspecialchars($message),
            ':type' => $type,
            ':calc' => $calculator_data ? json_encode($calculator_data) : null
        ]);
    } catch (Exception $e) {
        error_log("Failed to insert lead into database: " . $e->getMessage());
        return false;
    }
}
?>
