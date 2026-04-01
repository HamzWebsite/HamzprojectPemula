<?php
session_start();
require_once 'config.php';

class QRCodeGenerator {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function generate($user_id) {
        // Generate pairing code
        $pairing_code = $this->generatePairingCode();
        
        // Generate WhatsApp link with pairing code
        $wa_link = "https://web.whatsapp.com/?pairing_code=" . $pairing_code;
        
        // Generate QR code using Google Charts API
        $qr_code = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($wa_link) . "&choe=UTF-8";
        
        // Save to database
        $stmt = $this->conn->prepare("INSERT INTO whatsapp_sessions (user_id, pairing_code, qr_code, is_active) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("iss", $user_id, $pairing_code, $qr_code);
        $stmt->execute();
        
        return [
            'success' => true,
            'qr_code' => $qr_code,
            'pairing_code' => $pairing_code,
            'wa_link' => $wa_link
        ];
    }
    
    private function generatePairingCode() {
        return strtoupper(substr(md5(uniqid()), 0, 8));
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $generator = new QRCodeGenerator($conn);
    $result = $generator->generate($data['user_id']);
    echo json_encode($result);
}
?>