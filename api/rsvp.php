<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$action = $_GET['action'] ?? '';
$db = getDB();

switch ($action) {

    // ---- Update RSVP ----
    case 'update':
        requireStudent();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'POST required'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) $input = $_POST;

        $eventId = (int)($input['event_id'] ?? 0);
        $status  = $input['status'] ?? '';

        if ($eventId <= 0 || !in_array($status, ['going', 'interested', 'not_going'], true)) {
            jsonResponse(['success' => false, 'message' => 'Invalid event ID or status.']);
        }

        $stmt = $db->prepare(
            'INSERT INTO rsvps (user_id, event_id, status)
             VALUES (:uid, :eid, :status)
             ON DUPLICATE KEY UPDATE status = :status2'
        );
        $stmt->execute([
            'uid'     => $_SESSION['user_id'],
            'eid'     => $eventId,
            'status'  => $status,
            'status2' => $status,
        ]);

        jsonResponse(['success' => true, 'message' => 'RSVP updated.']);
        break;

    // ---- Get RSVP counts for all events ----
    case 'all-counts':
        requireLogin();
        $stmt = $db->query(
            "SELECT event_id,
                    SUM(status='going') AS going,
                    SUM(status='interested') AS interested,
                    SUM(status='not_going') AS not_going,
                    COUNT(*) AS total
             FROM rsvps GROUP BY event_id"
        );
        $rows = $stmt->fetchAll();
        $counts = [];
        foreach ($rows as $r) {
            $counts[$r['event_id']] = [
                'going'      => (int)$r['going'],
                'interested' => (int)$r['interested'],
                'not_going'  => (int)$r['not_going'],
                'total'      => (int)$r['total'],
            ];
        }
        jsonResponse(['success' => true, 'counts' => $counts]);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
}
