<?php
/**
 * Proxy PHP para Duttyfy - Evita CORS
 * Arquivo na raiz do servidor (nginx)
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// URL encriptada da Duttyfy
$DUTTYFY_URL = 'https://www.pagamentos-seguros.app/api-pix/oIJCahx1aV0z9K0U86hfvYZzaUu_V9TUDzxvCgr0j1J2uIYRYRsU6eW5q6FuNG-jbaxTESiIS40KyE_Jyhqw-w';

// Criar transação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = file_get_contents('php://input');
    
    if (empty($payload)) {
        http_response_code(400);
        echo json_encode(['error' => 'Payload é obrigatório']);
        exit;
    }
    
    // Fazer requisição para Duttyfy
    $ch = curl_init($DUTTYFY_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        http_response_code(500);
        echo json_encode(['error' => 'Erro ao conectar com Duttyfy', 'details' => $error]);
        exit;
    }

    http_response_code($httpCode);
    echo $response;
    exit;
}

// Verificar status
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $transactionId = $_GET['transactionId'] ?? null;
    
    if (!$transactionId) {
        http_response_code(400);
        echo json_encode(['error' => 'transactionId é obrigatório']);
        exit;
    }

    $url = $DUTTYFY_URL . '?transactionId=' . urlencode($transactionId);

    // Fazer requisição para Duttyfy
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        http_response_code(500);
        echo json_encode(['error' => 'Erro ao conectar com Duttyfy', 'details' => $error]);
        exit;
    }

    http_response_code($httpCode);
    echo $response;
    exit;
}

// Método não permitido
http_response_code(405);
echo json_encode(['error' => 'Método não permitido']);
?>

