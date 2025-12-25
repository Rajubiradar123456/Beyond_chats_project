<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$db = new PDO('sqlite:../database.sqlite');
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Routes
if ($path === '/api/articles' && $method === 'GET') {
    $stmt = $db->query("SELECT * FROM articles ORDER BY created_at DESC");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}
elseif ($path === '/api/articles/latest' && $method === 'GET') {
    $stmt = $db->prepare("SELECT * FROM articles WHERE is_updated = 0 ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $article]);
}
elseif (preg_match('/\/api\/articles\/(\d+)/', $path, $matches) && $method === 'GET') {
    $stmt = $db->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$matches[1]]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $article]);
}
elseif ($path === '/api/articles' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $db->prepare("INSERT INTO articles (title, content, url, published_date, is_updated, original_article_id, article_references) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['title'],
        $data['content'],
        $data['url'] ?? null,
        $data['published_date'] ?? date('Y-m-d H:i:s'),
        $data['is_updated'] ?? 0,
        $data['original_article_id'] ?? null,
        json_encode($data['references'] ?? [])
    ]);
    $id = $db->lastInsertId();
    $stmt = $db->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true, 'data' => $stmt->fetch(PDO::FETCH_ASSOC)]);
}
elseif ($path === '/api/articles/scrape' && $method === 'POST') {
    // Simple mock data for testing
    $articles = [
        ['title' => 'Sample Article 1', 'content' => 'This is sample content for testing the API.', 'url' => 'https://example.com/1'],
        ['title' => 'Sample Article 2', 'content' => 'Another sample article for testing purposes.', 'url' => 'https://example.com/2']
    ];
    
    $stored = [];
    foreach ($articles as $article) {
        $stmt = $db->prepare("INSERT INTO articles (title, content, url, published_date, is_updated) VALUES (?, ?, ?, ?, 0)");
        $stmt->execute([$article['title'], $article['content'], $article['url'], date('Y-m-d H:i:s')]);
        $stored[] = $db->lastInsertId();
    }
    
    echo json_encode(['success' => true, 'message' => count($stored) . ' articles scraped']);
}
else {
    echo json_encode(['success' => false, 'message' => 'Route not found']);
}