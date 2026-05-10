<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$action = $_GET['action'] ?? '';
$db = getDB();

switch ($action) {

    // ---- List all events (admin) ----
    case 'list':
        requireLogin();
        $stmt = $db->query(
            'SELECT e.*, u.full_name AS creator_name
             FROM events e JOIN users u ON e.created_by = u.id
             ORDER BY e.event_date DESC'
        );
        jsonResponse(['success' => true, 'events' => $stmt->fetchAll()]);
        break;

    // ---- Upcoming events (student portal) ----
    case 'upcoming':
        requireLogin();
        $category = $_GET['category'] ?? '';
        if ($category !== '' && $category !== 'all') {
            $stmt = $db->prepare(
                "SELECT e.*, u.full_name AS creator_name
                 FROM events e JOIN users u ON e.created_by = u.id
                 WHERE e.category = :cat AND e.event_date >= NOW()
                 ORDER BY e.event_date ASC"
            );
            $stmt->execute(['cat' => $category]);
        } else {
            $stmt = $db->query(
                "SELECT e.*, u.full_name AS creator_name
                 FROM events e JOIN users u ON e.created_by = u.id
                 WHERE e.event_date >= NOW()
                 ORDER BY e.event_date ASC"
            );
        }
        jsonResponse(['success' => true, 'events' => $stmt->fetchAll()]);
        break;

    // ---- Create event (admin) ----
    case 'create':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'POST required'], 405);
        }

        $title      = trim($_POST['title'] ?? '');
        $venue      = trim($_POST['venue'] ?? '');
        $event_date = $_POST['event_date'] ?? '';
        $category   = $_POST['category'] ?? 'general';
        $description = trim($_POST['description'] ?? '');

        if ($title === '' || $venue === '' || $event_date === '') {
            jsonResponse(['success' => false, 'message' => 'Title, venue, and date are required.']);
        }

        $posterPath = null;
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                jsonResponse(['success' => false, 'message' => 'Only image files (jpg, png, gif, webp) are allowed.']);
            }
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $filename = uniqid('poster_') . '.' . $ext;
            move_uploaded_file($_FILES['poster']['tmp_name'], $uploadDir . $filename);
            $posterPath = 'uploads/' . $filename;
        }

        $stmt = $db->prepare(
            'INSERT INTO events (title, description, venue, event_date, category, poster_path, created_by)
             VALUES (:title, :description, :venue, :event_date, :category, :poster_path, :created_by)'
        );
        $stmt->execute([
            'title'       => $title,
            'description' => $description,
            'venue'       => $venue,
            'event_date'  => $event_date,
            'category'    => $category,
            'poster_path' => $posterPath,
            'created_by'  => $_SESSION['user_id'],
        ]);
        $eventId = (int)$db->lastInsertId();

        // Create notifications for all students
        $students = $db->query("SELECT id FROM users WHERE role = 'student'")->fetchAll();
        $notifStmt = $db->prepare('INSERT INTO notifications (user_id, message) VALUES (:uid, :msg)');
        foreach ($students as $s) {
            $notifStmt->execute(['uid' => $s['id'], 'msg' => "New event published: $title"]);
        }

        jsonResponse([
            'success'      => true,
            'event_id'     => $eventId,
            'notification' => "Event '$title' created and all students have been notified!",
        ]);
        break;

    // ---- Delete event (admin) ----
    case 'delete':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'POST required'], 405);
        }
        $id = (int)($_POST['event_id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid event ID.']);
        }
        $stmt = $db->prepare('DELETE FROM events WHERE id = :id');
        $stmt->execute(['id' => $id]);
        jsonResponse(['success' => true, 'message' => 'Event deleted.']);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
}
