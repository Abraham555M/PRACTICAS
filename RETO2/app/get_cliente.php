<?php
// api/get_cliente.php
header('Content-Type: application/json; charset=utf-8');

// Simple API key check
$expected_key = getenv('API_KEY') ?: 'mi_api_key_secreta';
$headers = getallheaders();
$provided = isset($headers['X-API-KEY']) ? $headers['X-API-KEY'] : (isset($headers['x-api-key']) ? $headers['x-api-key'] : null);

if ($provided === null || $provided !== $expected_key) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - invalid API key']);
    exit;
}

// Get DNI parameter
$dni = isset($_GET['dni']) ? trim($_GET['dni']) : null;
if (!$dni) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing dni parameter']);
    exit;
}
$dni = preg_replace('/\D/', '', $dni);
$dni = str_pad($dni, 8, '0', STR_PAD_LEFT);

// DB connection from env
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: 3306;
$db   = getenv('DB_DATABASE') ?: 'reto1';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed', 'detail' => $e->getMessage()]);
    exit;
}

// Fetch client
$stmt = $pdo->prepare('SELECT documento, nombre, fecha_nacimiento, genero, deuda, otros FROM cliente WHERE documento = ? LIMIT 1');
$stmt->execute([$dni]);
$cliente = $stmt->fetch();

if (!$cliente) {
    http_response_code(404);
    echo json_encode(['error' => 'Cliente no encontrado']);
    exit;
}

// Fetch phones (only keep tipo CELULAR or numeric starting with 9)
$stmt = $pdo->prepare('SELECT telefono, tipo, fecha_actualizacion FROM telefono WHERE documento = ?');
$stmt->execute([$dni]);
$phones_raw = $stmt->fetchAll();
$telefonos = [];
foreach ($phones_raw as $ph) {
    $num = preg_replace('/\D/', '', $ph['telefono']);
    if (preg_match('/^9\d{8}$/', $num) || strtoupper($ph['tipo']) === 'CELULAR') {
        $telefonos[] = ['telefono' => $ph['telefono'], 'tipo' => $ph['tipo'], 'fecha_actualizacion' => $ph['fecha_actualizacion']];
    }
}

// Fetch correos validos
$stmt = $pdo->prepare('SELECT correo FROM correo WHERE documento = ?');
$stmt->execute([$dni]);
$cor_raw = $stmt->fetchAll();
$correos = [];
foreach ($cor_raw as $c) {
    $correo = trim($c['correo']);
    if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $correos[] = $correo;
    }
}

// Get exchange rate from SUNAT
function get_sunat_rate() {
    $url = 'https://www.sunat.gob.pe/a/txt/tipoCambio.txt';
    $opts = ['http' => ['timeout' => 5]];
    $context = stream_context_create($opts);
    $txt = @file_get_contents($url, false, $context);
    if ($txt === false) return ['ok'=>false, 'error'=>'No se pudo obtener tipo de cambio'];
    // try to find the last numeric with decimal as venta rate
    if (preg_match_all('/(\d+\.\d{1,6})/', $txt, $m)) {
        $nums = $m[1];
        $venta = end($nums);
        return ['ok'=>true, 'venta'=>floatval($venta)];
    }
    return ['ok'=>false, 'error'=>'Formato inesperado tipo cambio'];
}

$rate_info = get_sunat_rate();

$deuda_original = floatval($cliente['deuda'] ?? 0.0);
$base_currency = getenv('DEUDA_MONEDA') ?: 'USD';

$deuda_en_soles = null;
if ($rate_info['ok']) {
    $venta = $rate_info['venta'];
    $deuda_en_soles = round($deuda_original * $venta, 2);
}

// Build response
$response = [
    'cliente' => [
        'documento' => $cliente['documento'],
        'nombre' => $cliente['nombre'],
        'fecha_nacimiento' => $cliente['fecha_nacimiento'],
        'genero' => $cliente['genero'],
        'deuda_original' => ['monto' => $deuda_original, 'moneda' => $base_currency],
        'deuda_en_soles' => $deuda_en_soles,
        'tipo_cambio_info' => $rate_info
    ],
    'telefonos' => $telefonos,
    'correos' => $correos
];

echo json_encode($response, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
