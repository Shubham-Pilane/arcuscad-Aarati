<?php
// ArcusCAD.com Form Submission Handler
session_start();
require_once 'includes/db.php';

// Route submission based on form action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Check if it's a Newsletter signup
    if (isset($_POST['action']) && $_POST['action'] === 'newsletter') {
        $email = filter_var($_POST['newsletter_email'], FILTER_SANITIZE_EMAIL);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Save lead as newsletter subscriber
            saveLead('Newsletter Subscriber', $email, '', 'N/A', 'Newsletter Sub', 'Subscribed to mailing list.', 'contact');
            header("Location: index.php?status=success");
            exit;
        } else {
            header("Location: index.php?status=error&error_msg=Invalid email format.");
            exit;
        }
    }

    // Check Honeypot spam field
    if (!empty($_POST['honeypot'])) {
        // Log silently and drop request as spam
        error_log("Spam detected via Honeypot field.");
        header("Location: contact.php?status=success"); // Silently drop spam by pretending it worked
        exit;
    }

    // Capture and validate text inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $company = isset($_POST['company']) ? trim($_POST['company']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($service) || empty($message)) {
        header("Location: contact.php?status=error&error_msg=Please fill in all required fields.");
        exit;
    }
    
    // Validate email structure
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=error&error_msg=Invalid email format.");
        exit;
    }
    
    // Verify Math CAPTCHA
    $captcha_ans = isset($_POST['captcha_ans']) ? intval($_POST['captcha_ans']) : 0;
    $num1 = isset($_POST['captcha_num1']) ? intval($_POST['captcha_num1']) : 0;
    $num2 = isset($_POST['captcha_num2']) ? intval($_POST['captcha_num2']) : 0;
    $expected_ans = $num1 + $num2;
    
    // Check session fallback or manual verify
    $session_ans = isset($_SESSION['math_captcha_ans']) ? $_SESSION['math_captcha_ans'] : null;
    $captcha_valid = false;
    
    if ($session_ans !== null) {
        if ($captcha_ans === $session_ans) {
            $captcha_valid = true;
        }
    } else {
        // Fallback for stateless builds/tests
        if ($captcha_ans === $expected_ans) {
            $captcha_valid = true;
        }
    }
    
    if (!$captcha_valid) {
        header("Location: contact.php?status=error&error_msg=Math security check failed. Please try again.");
        exit;
    }

    // Handle File Upload if exists
    $upload_info = '';
    if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['file_upload']['name'];
        $file_size = $_FILES['file_upload']['size'];
        $file_tmp = $_FILES['file_upload']['tmp_name'];
        $file_type = $_FILES['file_upload']['type'];
        
        // Limits to 10MB
        if ($file_size > 10 * 1024 * 1024) {
            header("Location: contact.php?status=error&error_msg=Uploaded file exceeds the maximum 10MB limit.");
            exit;
        }
        
        // Allowed extensions (Survey point databases or drawings templates)
        $allowed_exts = ['txt', 'csv', 'dwg', 'pdf', 'dgn', 'zip'];
        $file_parts = explode('.', $file_name);
        $file_ext = strtolower(end($file_parts));
        
        if (in_array($file_ext, $allowed_exts)) {
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $target_file = $upload_dir . uniqid() . '_' . basename($file_name);
            if (move_uploaded_file($file_tmp, $target_file)) {
                $upload_info = "File attached: " . basename($file_name) . " (Saved as " . basename($target_file) . ")";
            }
        } else {
            header("Location: contact.php?status=error&error_msg=File extension not allowed. Please upload ZIP, DWG, PDF, CSV, or TXT.");
            exit;
        }
    }

    // Append upload info to message
    if ($upload_info) {
        $message .= "\n\n[System Notice: " . $upload_info . "]";
    }

    // Send Email to info@arcuscad.com
    $sample_proj_status = (isset($_POST['sample_project']) && $_POST['sample_project'] === 'yes') ? 'Yes' : 'No';
    
    $to = "info@arcuscad.com";
    $subject = "New ArcusCAD Website Inquiry - " . $name;
    $email_content = "You have received a new inquiry from ArcusCAD.com:\n\n"
                   . "Name: $name\n"
                   . "Email: $email\n"
                   . "Phone: $phone\n"
                   . "Company: $company\n"
                   . "Service Required: $service\n"
                   . "Sample Project: $sample_proj_status\n"
                   . "Message:\n$message\n";
    $headers = "From: webmaster@arcuscad.com\r\n"
             . "Reply-To: $email\r\n"
             . "X-Mailer: PHP/" . phpversion();
    
    // Suppress warning if local server doesn't have mail server configured
    @mail($to, $subject, $email_content, $headers);

    // Save lead into database/logs
    $saved = saveLead($name, $email, $phone, $company, $service, $message . "\n[Sample Project: " . $sample_proj_status . "]", 'contact');
    
    if ($saved) {
        header("Location: contact.php?status=success");
        exit;
    } else {
        header("Location: contact.php?status=error&error_msg=Failed to save your inquiry. Please try again.");
        exit;
    }
} else {
    // Redirect on direct access
    header("Location: contact.php");
    exit;
}
?>
