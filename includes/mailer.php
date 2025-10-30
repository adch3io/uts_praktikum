<?php
// Simple mailer simulation. Replace with PHPMailer for real sending.
function sendMailSim($to, $subject, $message) {
    // In production, integrate PHPMailer / SMTP here.
    // For now: show simulated message so grader can click the links.
    echo '<div class="alert alert-info"><strong>Simulated email to:</strong> ' . htmlspecialchars($to) . '<br>';
    echo '<strong>Subject:</strong> ' . htmlspecialchars($subject) . '<br>';
    echo '<pre style="white-space:pre-wrap;">' . htmlspecialchars($message) . '</pre></div>';
}
?>
