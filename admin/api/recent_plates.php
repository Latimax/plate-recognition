<?php
// api/recent_plates.php
header('Content-Type: application/json');

require_once __DIR__ . '/../../Database.php';

try {
    $db = new Database();

    // Fetch latest 10 plates
    $sql = "
        SELECT plate_text, status, country_code, state_code, created_at
        FROM plates
        ORDER BY created_at DESC
        LIMIT 10
    ";
    // IMPORTANT: your readAllCondition runs the SECOND argument as raw SQL
    $rows = $db->readAllCondition('', $sql) ?? [];

    // Format output
    $out = [];
    foreach ($rows as $r) {
        $status = isset($r['status']) && trim($r['status']) !== '' ? strtolower($r['status']) : 'unknown';

        // Format created_at to "YYYY-mm-dd HH:ii" if present
        $createdFmt = '';
        if (!empty($r['created_at'])) {
            try {
                $dt = new DateTime($r['created_at']);
                $createdFmt = $dt->format('Y-m-d H:i');
            } catch (Throwable $e) {
                $createdFmt = $r['created_at']; // fallback to raw
            }
        }

        $out[] = [
            'plate_text'   => $r['plate_text'] ?? '',
            'status'       => $status,
            'country_code' => $r['country_code'] ?? '',
            'state_code'   => $r['state_code'] ?? '',
            'created_at'   => $createdFmt,
        ];
    }

    echo json_encode(['results' => $out]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'results' => [],
        'error'   => 'Failed to load recent plates',
        'details' => $e->getMessage(),
    ]);
}
