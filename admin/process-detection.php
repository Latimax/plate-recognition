<?php
// process-detection.php

require_once __DIR__ . '/../Database.php';

function respond($status, $msg, $extra = []) {
  header('Content-Type: application/json');
  echo json_encode(array_merge(['status' => $status, 'msg' => $msg], $extra));
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respond('error', 'Invalid request method.');
}

$action = $_POST['action'] ?? '';
if ($action !== 'detect_plate') {
  respond('error', 'Unknown action.');
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
  respond('error', 'No image uploaded or upload failed.');
}

$f = $_FILES['image'];
$mime = mime_content_type($f['tmp_name']);
$allowed = ['image/png','image/jpeg'];
if (!in_array($mime, $allowed, true)) {
  respond('error', 'Unsupported file type. Please upload PNG or JPG.');
}
if (filesize($f['tmp_name']) > 3 * 1024 * 1024) {
  respond('error', 'Image is too large (max 3MB).');
}

// --- Build absolute paths (keep what you already resolved, but use realpath) ---
$python = realpath(__DIR__ . '/../venv/Scripts/python.exe') ?: (__DIR__ . '/../venv/Scripts/python.exe');
$pyfile = realpath(__DIR__ . '/../lpr.py') ?: (__DIR__ . '/../lpr.py');
$img    = $_FILES['image']['tmp_name']; // real upload


// Fallback to system python only if the venv python doesn't exist
if (!is_file($python)) {
    $python = 'python';
}

// --- Construct command (quote paths; capture stderr too) ---
$cmd = '"' . $python . '" "' . $pyfile . '" "' . $img . '" 2>&1';

// --- Execute and time ---
$start = microtime(true);
$out = shell_exec($cmd);
$duration = round((microtime(true) - $start) * 1000);


$output_raw = $out;

// Use regex to extract the JSON part (assuming it's the last part starting with { and ending with })
if (preg_match('/\{.*\}$/s', $output_raw, $matches)) {
    $json = trim($matches[0]);
    $data = json_decode($json, true);
    
    if (json_last_error() === JSON_ERROR_NONE && isset($data['plate']) && isset($data['confidence'])) {
        $out = [
            'plate' => $data['plate'],
            'confidence' => $data['confidence']
        ];
        
    }

}


// If process failed with no output
if ($out === '') {
  respond('error', 'Detection failed to run.', [
    'duration_ms' => $duration,
  ]);
}

// --- Validate detection ---
$plate = strtoupper($out['plate'] ?? '');
$confidence = isset($out['confidence']) ? (float)$out['confidence'] : null;

if ($plate === '') {
  respond('error', 'No plate detected. Make sure the plate is clear and readable.', [
    'duration_ms' => $duration
  ]);
}

// --- DB lookup ---
$db = new Database();
$rec = $db->read("plates", "WHERE plate_text = '$plate'");
$exists = (bool)$rec;
$dbMeta = null;

session_start();

$_SESSION['plate'] = $plate;

if ($exists) {
  $pid = (int)$rec['id'];
  $row = $db->readAllCondition('', "SELECT COUNT(*) AS c FROM vehicles WHERE plate_id = {$pid}");
  $vc  = ($row && isset($row[0]['c'])) ? (int)$row[0]['c'] : 0;
  $dbMeta = [
    'id'             => $pid,
    'status'         => $rec['status'] ?? 'unknown',
    'country_code'   => $rec['country_code'] ?? null,
    'state_code'     => $rec['state_code'] ?? null,
    'vehicles_count' => $vc
  ];
}

// --- Success ---
respond('success', 'Detection complete.', [
  'plate'       => $plate,
  'confidence'  => $confidence,
  'exists'      => $exists,
  'db'          => $dbMeta,
  'duration_ms' => $duration,
  'engine'      => $payload['engine'] ?? null
]);
