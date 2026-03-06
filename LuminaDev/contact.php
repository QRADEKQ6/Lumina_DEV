<?php
// Ustawienie nagłówków bezpieczeństwa (Security & CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");
header("X-Content-Type-Options: nosniff"); // Zabezpieczenie przed atakami MIME Sniffing
header("X-Frame-Options: DENY"); // Ochrona przed atakami Clickjacking
header("X-XSS-Protection: 1; mode=block"); // Blokowanie wykrytych ataków XSS
header("Strict-Transport-Security: max-age=31536000; includeSubDomains"); // Wymuszenie HTTPS

// Obsługa pre-flight requests od Fetch API
if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Konfiguracja Email (Zmień adre e-mail poniżej na e-mail docelowy)
    $to = "hello@luminadev.pl"; // <-- Podaj swój faktyczny e-mail na jaki chcesz otrzymywać powiadomienia
    $subject = "Nowa wiadomość z formularza kontaktowego Lumina Dev";

    // Oczyszczanie wpisanych danych przed XSS (Sanitization)
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';

    // Podstawowa walidacja (czyli sprawdzenie czy dane sa sensowne i pelne)
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
         http_response_code(400); // 400 Bad Request
         echo json_encode(["status" => "error", "message" => "Proszę wypełnić prawidłowo wszystkie wymagane pola."]);
         exit;
    }

    // Usunięcie potencjalnych ataków wstrzyknięcia do nagłówka ('Email Header Injection')
    if (preg_match("/[\r\n]/", $name) || preg_match("/[\r\n]/", $email)) {
        http_response_code(400); // Bad Request (Próba Header Injection)
        echo json_encode(["status" => "error", "message" => "Wykryto niepoprawny format danych."]);
        exit;
    }

    // Bezpieczne przygotowanie nagłówków wiadomości
    $headers = "From: " . $name . " <info@luminadev.pl>\r\n"; // Sender powinien być stały i uwierzytelniony na serwerze (najlepiej w domenie wysyłki)
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Konstruowanie treści wiadomości e-mail w bezpiecznym formacie HTML
    // Użyto dodatkowego htmlspecialchars dla pewności przed wrzuceniem do HTML contentu e-maila
    $email_content = "
    <html>
    <head>
        <title>$subject</title>
    </head>
    <body style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
        <h2>Otrzymałeś nową wiadomość ze strony internetowej Lumina Dev:</h2>
        <p><strong>Od:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>E-mail zwrotny (Reply-to):</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Wiadomość:</strong></p>
        <div style='background: #f9f9f9; padding: 15px; border-left: 4px solid #00f0ff; margin-top: 10px;'>
            " . nl2br(htmlspecialchars($message)) . "
        </div>
        <br>
        <p style='font-size: 12px; color: #888;'>Wiadomość została wysłana automatycznie przez formularz strony Lumina Dev.</p>
    </body>
    </html>
    ";

    // Próba wysłania maila za pomocą wbudowanej w hosting funkcji PHP mail()
    if (mail($to, $subject, $email_content, $headers)) {
        http_response_code(200); // OK
        echo json_encode(["status" => "success", "message" => "Dziękujemy! Twoja wiadomość została bezpiecznie wysłana."]);
    } else {
        http_response_code(500); // Wewnętrzny Błąd Serwera (kłopoty systemowe na hostingu)
        echo json_encode(["status" => "error", "message" => "Wystąpił błąd po stronie serwera pocztowego. Spróbuj wysłać wiadomość bezpośrednio z klienta e-mail."]);
    }
} else {
    // Jeżeli ktoś wejdzie bezpośrednio na kontakt.php nie wysyłając formularza metodą POST, to blokujemy.
    http_response_code(403); // Zabronione
    echo json_encode(["status" => "error", "message" => "Metoda niedozwolona."]);
}
?>
