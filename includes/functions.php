<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }
function is_logged_in(): bool { return isset($_SESSION['user']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return is_logged_in() && current_user()['role'] === 'admin'; }
function require_login(): void { if (!is_logged_in()) { flash('error', 'Please log in to continue.'); redirect('login.php'); } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Access denied. Administrator account required.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'][] = ['type'=>$type, 'message'=>$message]; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf_token'] ?? '';
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Your form session expired. Go back, refresh the page and try again.'); }
    }
}
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function send_registration_email(string $to, string $name, string $eventTitle, string $eventDate, string $venue): bool {
    if (!BREVO_API_KEY || !filter_var(MAIL_FROM, FILTER_VALIDATE_EMAIL) || !function_exists('curl_init')) return false;
    $payload = [
        'sender' => ['name' => MAIL_FROM_NAME, 'email' => MAIL_FROM],
        'to' => [['email' => $to, 'name' => $name]],
        'subject' => 'Registration confirmed: ' . $eventTitle,
        'htmlContent' => '<p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p><p>Your registration for <strong>' . htmlspecialchars($eventTitle, ENT_QUOTES, 'UTF-8') . '</strong> is confirmed.</p><p>Date: ' . htmlspecialchars($eventDate, ENT_QUOTES, 'UTF-8') . '<br>Venue: ' . htmlspecialchars($venue, ENT_QUOTES, 'UTF-8') . '</p><p>Thank you.</p>'
    ];
    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['accept: application/json', 'api-key: ' . BREVO_API_KEY, 'content-type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload), CURLOPT_TIMEOUT => 15
    ]);
    $response = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $response !== false && $status >= 200 && $status < 300;
}
verify_csrf();
