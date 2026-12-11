<?php
/**
 * AJAX Inquiry Submission Endpoint
 * Validates input, saves to MySQL (phpMyAdmin), and returns the formatted WhatsApp URL.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Honeypot check
if (!empty($_POST['website_hp'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid submission detected.']);
    exit;
}

// CSRF check
$csrf = $_POST['csrf_token'] ?? '';
if (!verifyCsrfToken($csrf)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security session expired. Please refresh the page and try again.']);
    exit;
}

$validation = validateInquiryInput($_POST);

if (!$validation['valid']) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please check the highlighted fields and try again.',
        'errors'  => $validation['errors'],
    ]);
    exit;
}

$data = $validation['data'];
$waMessage = formatInquiryWhatsAppMessage($data);
$whatsappUrl = buildWhatsAppUrl($waMessage);
$savedToDb = false;
$inquiryId = null;

$pdo = getDbConnection();
if ($pdo !== null) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO `inquiries`
                (`name`, `business_name`, `phone`, `email`, `social_link`, `service_interest`, `platforms`, `plan_type`, `message`, `whatsapp_url`, `ip_address`)
            VALUES
                (:name, :business_name, :phone, :email, :social_link, :service_interest, :platforms, :plan_type, :message, :whatsapp_url, :ip_address)
        ");
        $stmt->execute([
            ':name'             => $data['name'],
            ':business_name'    => $data['business_name'] !== '' ? $data['business_name'] : null,
            ':phone'            => $data['phone'],
            ':email'            => $data['email'],
            ':social_link'      => $data['social_link'] !== '' ? $data['social_link'] : null,
            ':service_interest' => $data['service_interest'],
            ':platforms'        => $data['platforms'] !== '' ? $data['platforms'] : null,
            ':plan_type'        => $data['plan_type'],
            ':message'          => $data['message'],
            ':whatsapp_url'     => $whatsappUrl,
            ':ip_address'       => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        $savedToDb = true;
        $inquiryId = (int) $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log('Inquiry DB save error: ' . $e->getMessage());
    }
}

echo json_encode([
    'success'      => true,
    'saved_to_db'  => $savedToDb,
    'inquiry_id'   => $inquiryId,
    'whatsapp_url' => $whatsappUrl,
    'message'      => 'Inquiry validated! Redirecting you to WhatsApp to complete sending your message.',
]);
