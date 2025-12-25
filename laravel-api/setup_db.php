<?php

// Create SQLite database and table
$db = new PDO('sqlite:database.sqlite');

$sql = "CREATE TABLE IF NOT EXISTS articles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    url TEXT,
    published_date DATETIME,
    is_updated BOOLEAN DEFAULT 0,
    original_article_id INTEGER,
    article_references TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

$db->exec($sql);
echo "Database table created successfully!\n";