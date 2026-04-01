<?php
// This API endpoint accepts both GET and POST requests
// VULNERABILITY: Allows XSS via URL parameters
// Redirects POST requests to GET for demonstration
require_once __DIR__ . '/../../src/db.php';

$search = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    // Redirect POST to GET to demonstrate XSS via URL
    header('Location: /lab2/search.php?search=' . urlencode($_POST['search']));
    exit;
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search = $_GET['search'];
    
    header('Content-Type: application/json');
    
    if (empty($search)) {
        echo json_encode(['error' => 'Arama terimi gerekli']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Search in database
    $searchTerm = '%' . $search . '%';
    $stmt = $conn->prepare("SELECT id, title, description, category FROM owasp_top10 WHERE title LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $results = [];
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    
    echo json_encode([
        'search' => $search,
        'results' => $results
    ]);
    
    $stmt->close();
    $conn->close();
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Arama parametresi gerekli']);
}
?>

