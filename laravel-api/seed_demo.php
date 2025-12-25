<?php

// Production demo data seeder
$db = new PDO('sqlite:database.sqlite');

// Check if articles already exist
$stmt = $db->query("SELECT COUNT(*) FROM articles");
$count = $stmt->fetchColumn();

if ($count == 0) {
    // Insert demo articles
    $articles = [
        [
            'title' => 'The Future of AI in Customer Service',
            'content' => 'Artificial Intelligence is revolutionizing customer service across industries. From chatbots to predictive analytics, AI technologies are enabling businesses to provide faster, more personalized support experiences. Companies are leveraging machine learning algorithms to understand customer behavior patterns and anticipate needs before issues arise.',
            'url' => 'https://beyondchats.com/blog/ai-customer-service',
            'is_updated' => 0
        ],
        [
            'title' => 'Building Scalable Chat Applications',
            'content' => 'Modern chat applications require robust architecture to handle millions of concurrent users. This involves implementing efficient message queuing systems, real-time synchronization protocols, and distributed database solutions. Key considerations include message delivery guarantees, offline support, and cross-platform compatibility.',
            'url' => 'https://beyondchats.com/blog/scalable-chat-apps',
            'is_updated' => 0
        ],
        [
            'title' => 'Enhanced: The Future of AI in Customer Service',
            'content' => 'Artificial Intelligence is fundamentally transforming the landscape of customer service across all industries. From sophisticated chatbots to advanced predictive analytics, AI technologies are empowering businesses to deliver faster, more personalized, and highly efficient support experiences.\n\nCompanies are now leveraging cutting-edge machine learning algorithms to deeply understand customer behavior patterns, enabling them to anticipate needs and resolve issues proactively before they escalate. This proactive approach not only improves customer satisfaction but also reduces operational costs significantly.\n\nKey benefits include:\n• 24/7 availability and instant response times\n• Personalized interactions based on customer history\n• Automated ticket routing and prioritization\n• Predictive issue resolution\n• Seamless integration with existing systems\n\nThe integration of natural language processing (NLP) allows AI systems to understand context, sentiment, and intent, making interactions more human-like and effective.\n\n--- References ---\n[1] Related Article 1: Best Practices - https://example.com/article1\n[2] Related Article 2: Advanced Techniques - https://example.com/article2',
            'url' => null,
            'is_updated' => 1,
            'original_article_id' => 1,
            'article_references' => json_encode([
                ['title' => 'Related Article 1: Best Practices', 'url' => 'https://example.com/article1'],
                ['title' => 'Related Article 2: Advanced Techniques', 'url' => 'https://example.com/article2']
            ])
        ]
    ];\n\n    foreach ($articles as $article) {\n        $stmt = $db->prepare(\"INSERT INTO articles (title, content, url, published_date, is_updated, original_article_id, article_references) VALUES (?, ?, ?, ?, ?, ?, ?)\");\n        $stmt->execute([\n            $article['title'],\n            $article['content'],\n            $article['url'] ?? null,\n            date('Y-m-d H:i:s'),\n            $article['is_updated'],\n            $article['original_article_id'] ?? null,\n            $article['article_references'] ?? null\n        ]);\n    }\n\n    echo \"Demo articles created successfully!\\n\";\n} else {\n    echo \"Articles already exist.\\n\";\n}