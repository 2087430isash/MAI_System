<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['position'] ?? '', ['Administrator', 'Moderator', 'Conductor'], true)) {
    http_response_code(403);
    echo json_encode(['error' => 'Administrator access is required.']);
    exit;
}

$term = trim($_GET['q'] ?? '');
if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}
$term = substr($term, 0, 100);

require_once '../../../config/db_con.php';

try {
    $pattern = '%' . $term . '%';
    $statement = $conn->prepare(
        "SELECT sg.song_id, sg.title, sg.composer,
                CONCAT(s.section_code,'-',LPAD(g.genre_no,2,'0'),'-',LPAD(b.box_no,2,'0'),'-',LPAD(sg.song_no,2,'0')) AS reference
         FROM tbl_songs sg
         JOIN tbl_boxes b ON b.box_id=sg.box_id
         JOIN tbl_genres g ON g.genre_id=b.genre_id
         JOIN tbl_sections s ON s.section_id=g.section_id
         WHERE sg.title LIKE ? OR COALESCE(sg.composer,'') LIKE ?
            OR CONCAT(s.section_code,'-',LPAD(g.genre_no,2,'0'),'-',LPAD(b.box_no,2,'0'),'-',LPAD(sg.song_no,2,'0')) LIKE ?
         ORDER BY sg.title, s.section_code, g.genre_no, b.box_no, sg.song_no
         LIMIT 20"
    );
    $statement->bind_param('sss', $pattern, $pattern, $pattern);
    $statement->execute();
    $songs = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    echo json_encode($songs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
} catch (mysqli_sql_exception $e) {
    error_log('Song search failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Song search is temporarily unavailable.']);
}
