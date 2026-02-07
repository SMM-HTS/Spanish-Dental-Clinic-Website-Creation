<?php
require_once 'database.php';

class ContactForm {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function submit($name, $email, $phone, $message) {
        try {
            // Insert message into database
            $this->db->insert('contact_messages', [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message,
                'status' => 'new'
            ]);

            // Send email notification (optional)
            $this->sendNotificationEmail($name, $email, $phone, $message);

            return ['success' => true, 'message' => 'Mensaje enviado correctamente'];
        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error al enviar el mensaje'];
        }
    }

    private function sendNotificationEmail($name, $email, $phone, $message) {
        $to = Config::get('site_email');
        $subject = "Nuevo mensaje de contacto - {$name}";
        $body = "Has recibido un nuevo mensaje de contacto:\n\n";
        $body .= "Nombre: {$name}\n";
        $body .= "Email: {$email}\n";
        $body .= "Teléfono: {$phone}\n\n";
        $body .= "Mensaje:\n{$message}\n";

        $headers = "From: {$email}\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Try to send email (this requires proper email configuration)
        @mail($to, $subject, $body, $headers);
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_contact') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    $contact = new ContactForm();
    $result = $contact->submit($name, $email, $phone, $message);

    header('Content-Type: application/json');
    echo json_encode($result);
}
?>
