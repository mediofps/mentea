<?php
header("Content-Type: application/json");
require_once 'secrets.php';

session_start();
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode([
        "success" => false,
        "error" => "Debes iniciar sesión para usar el chat"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$mensaje = trim($data['mensaje'] ?? '');

if (!$mensaje) {
    echo json_encode([
        "success" => false,
        "error" => "Mensaje vacío"
    ]);
    exit;
}


$apiKey = OPENROUTER_API_KEY;

$url = "https://openrouter.ai/api/v1/chat/completions";

$payload = [
    "model" => "meta-llama/llama-3.1-8b-instruct",
    "messages" => [
        [
            "role" => "system",
            "content" => "Eres Mentea, un asistente empático especializado en bienestar emocional. Responde breve y con empatía."
        ],
        [
            "role" => "user",
            "content" => $mensaje
        ]
    ],
    "temperature" => 0.7
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey,
    "HTTP-Referer: http://localhost",
    "X-Title: Mentea"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

$response = curl_exec($ch);

if(curl_errno($ch)){
    error_log('chatbot.php CURL error: ' . curl_error($ch));
    curl_close($ch);
    echo json_encode(["success" => false, "error" => "Error de conexión con el servicio de IA."]);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);

if (isset($result['choices'][0]['message']['content'])) {
    echo json_encode([
        "success" => true,
        "respuesta" => $result['choices'][0]['message']['content']
    ]);
} else {
    error_log('chatbot.php API error: ' . json_encode($result));
    echo json_encode(["success" => false, "error" => "Error al procesar la respuesta de la IA."]);
}
?>