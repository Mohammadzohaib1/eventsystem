<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$db = getDB();

$totalEvents   = (int)$db->query('SELECT COUNT(*) AS c FROM events')->fetch()['c'];
$totalStudents = (int)$db->query("SELECT COUNT(*) AS c FROM users WHERE role = 'student'")->fetch()['c'];

$rsvpStmt = $db->query(
    "SELECT event_id,
            SUM(status='going') AS going,
            SUM(status='interested') AS interested,
            SUM(status='not_going') AS not_going,
            COUNT(*) AS total
     FROM rsvps GROUP BY event_id"
);
$rsvpCounts = [];
foreach ($rsvpStmt->fetchAll() as $r) {
    $rsvpCounts[$r['event_id']] = [
        'going'      => (int)$r['going'],
        'interested' => (int)$r['interested'],
        'not_going'  => (int)$r['not_going'],
        'total'      => (int)$r['total'],
    ];
}

jsonResponse([
    'success' => true,
    'stats'   => [
        'total_events'   => $totalEvents,
        'total_students' => $totalStudents,
        'rsvp_counts'    => $rsvpCounts,
    ],
]);
