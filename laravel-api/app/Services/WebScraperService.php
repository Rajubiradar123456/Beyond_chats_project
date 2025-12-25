<?php

namespace App\Services;

use GuzzleHttp\Client;
use DOMDocument;
use DOMXPath;

class WebScraperService
{
    private $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ]
        ]);
    }

    public function scrapeBeyondChatsArticles()
    {
        try {
            $response = $this->client->get('https://beyondchats.com/blogs/');
            $html = $response->getBody()->getContents();

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);

            // Find pagination and get last page
            $paginationLinks = $xpath->query('//a[contains(@class, "page-link") or contains(@href, "page=")]');
            $lastPage = 1;
            
            foreach ($paginationLinks as $link) {
                $href = $link->getAttribute('href');
                if (preg_match('/page=(\d+)/', $href, $matches)) {
                    $lastPage = max($lastPage, (int)$matches[1]);
                }
            }

            // Scrape articles from last page
            $lastPageUrl = "https://beyondchats.com/blogs/?page=" . $lastPage;
            $response = $this->client->get($lastPageUrl);
            $html = $response->getBody()->getContents();

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);

            $articles = [];
            $articleNodes = $xpath->query('//article | //div[contains(@class, "blog") or contains(@class, "post") or contains(@class, "article")]');

            $count = 0;
            foreach ($articleNodes as $node) {
                if ($count >= 5) break;

                $titleNode = $xpath->query('.//h1 | .//h2 | .//h3 | .//a[contains(@class, "title")]', $node)->item(0);
                $linkNode = $xpath->query('.//a[@href]', $node)->item(0);
                
                if ($titleNode && $linkNode) {
                    $title = trim($titleNode->textContent);
                    $url = $linkNode->getAttribute('href');
                    
                    if (!str_starts_with($url, 'http')) {
                        $url = 'https://beyondchats.com' . $url;
                    }

                    $content = $this->scrapeArticleContent($url);
                    
                    $articles[] = [
                        'title' => $title,
                        'content' => $content,
                        'url' => $url,
                        'published_date' => now(),
                        'is_updated' => false
                    ];
                    
                    $count++;
                }
            }

            return $articles;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function scrapeArticleContent($url)
    {
        try {
            $response = $this->client->get($url);
            $html = $response->getBody()->getContents();

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);

            // Try different selectors for article content
            $contentSelectors = [
                '//article//div[contains(@class, "content")]',
                '//div[contains(@class, "post-content")]',
                '//div[contains(@class, "entry-content")]',
                '//main//p',
                '//article//p'
            ];

            foreach ($contentSelectors as $selector) {
                $contentNodes = $xpath->query($selector);
                if ($contentNodes->length > 0) {
                    $content = '';
                    foreach ($contentNodes as $node) {
                        $content .= trim($node->textContent) . "\n\n";
                    }
                    if (strlen($content) > 100) {
                        return trim($content);
                    }
                }
            }

            return 'Content could not be extracted';
        } catch (\Exception $e) {
            return 'Error extracting content: ' . $e->getMessage();
        }
    }
}