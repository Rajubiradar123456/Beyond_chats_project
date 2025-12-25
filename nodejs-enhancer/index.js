const axios = require('axios');
const cheerio = require('cheerio');
const puppeteer = require('puppeteer');
const OpenAI = require('openai');

class ArticleEnhancer {
    constructor() {
        this.laravelApiUrl = 'http://localhost:8000/api';
        this.openai = new OpenAI({
            apiKey: process.env.OPENAI_API_KEY || 'your-openai-api-key'
        });
    }

    async fetchLatestArticle() {
        try {
            const response = await axios.get(`${this.laravelApiUrl}/articles/latest`);
            return response.data.data;
        } catch (error) {
            console.error('Error fetching latest article:', error.message);
            return null;
        }
    }

    async searchGoogle(query) {
        // Mock search results for demo
        return [
            {
                url: 'https://example.com/article1',
                title: 'Related Article 1: Best Practices'
            },
            {
                url: 'https://example.com/article2', 
                title: 'Related Article 2: Advanced Techniques'
            }
        ];
    }

    async scrapeArticleContent(url) {
        // Mock content for demo
        const mockContent = {
            'https://example.com/article1': 'This is comprehensive content about best practices in the field. It covers various methodologies and approaches that have proven effective over time.',
            'https://example.com/article2': 'Advanced techniques and strategies for implementation. This article discusses cutting-edge methods and innovative solutions.'
        };
        
        return mockContent[url] || 'Sample reference content for enhancement purposes.';
    }

    async enhanceArticleWithLLM(originalArticle, referenceArticles) {
        const prompt = `
You are a content writer. I need you to rewrite and enhance the following article based on the style and format of the reference articles provided.

Original Article:
Title: ${originalArticle.title}
Content: ${originalArticle.content}

Reference Articles:
${referenceArticles.map((ref, index) => `
Reference ${index + 1}:
Title: ${ref.title}
URL: ${ref.url}
Content: ${ref.content.substring(0, 1500)}...
`).join('\n')}

Instructions:
1. Rewrite the original article to match the style, tone, and formatting of the reference articles
2. Keep the core message and information from the original article
3. Improve readability, structure, and engagement
4. Make it more comprehensive and informative
5. Ensure proper formatting with headings, paragraphs, and bullet points where appropriate

Please provide only the enhanced article content without any additional commentary.
`;

        try {
            const response = await this.openai.chat.completions.create({
                model: "gpt-3.5-turbo",
                messages: [{ role: "user", content: prompt }],
                max_tokens: 2000,
                temperature: 0.7
            });

            return response.choices[0].message.content;
        } catch (error) {
            console.error('Error with OpenAI API:', error.message);
            return originalArticle.content;
        }
    }

    async publishEnhancedArticle(originalArticle, enhancedContent, references) {
        const referencesText = references.map((ref, index) => 
            `[${index + 1}] ${ref.title} - ${ref.url}`
        ).join('\n');

        const finalContent = `${enhancedContent}\n\n--- References ---\n${referencesText}`;

        const articleData = {
            title: `Enhanced: ${originalArticle.title}`,
            content: finalContent,
            url: null,
            published_date: new Date().toISOString(),
            is_updated: true,
            original_article_id: originalArticle.id,
            references: references
        };

        try {
            const response = await axios.post(`${this.laravelApiUrl}/articles`, articleData);
            return response.data.data;
        } catch (error) {
            console.error('Error publishing enhanced article:', error.message);
            return null;
        }
    }

    async run() {
        console.log('Starting article enhancement process...');

        // Step 1: Fetch latest article
        const originalArticle = await this.fetchLatestArticle();
        if (!originalArticle) {
            console.log('No articles found to enhance');
            return;
        }

        console.log(`Processing article: ${originalArticle.title}`);

        // Step 2: Search Google for similar articles
        const searchResults = await this.searchGoogle(originalArticle.title);
        if (searchResults.length === 0) {
            console.log('No search results found');
            return;
        }

        console.log(`Found ${searchResults.length} search results`);

        // Step 3: Scrape content from search results
        const referenceArticles = [];
        for (const result of searchResults) {
            const content = await this.scrapeArticleContent(result.url);
            if (content) {
                referenceArticles.push({
                    title: result.title,
                    url: result.url,
                    content: content
                });
            }
        }

        if (referenceArticles.length === 0) {
            console.log('No reference articles could be scraped');
            return;
        }

        console.log(`Scraped ${referenceArticles.length} reference articles`);

        // Step 4: Enhance article using LLM
        const enhancedContent = await this.enhanceArticleWithLLM(originalArticle, referenceArticles);

        // Step 5: Publish enhanced article
        const publishedArticle = await this.publishEnhancedArticle(
            originalArticle, 
            enhancedContent, 
            referenceArticles
        );

        if (publishedArticle) {
            console.log(`Enhanced article published with ID: ${publishedArticle.id}`);
        } else {
            console.log('Failed to publish enhanced article');
        }
    }
}

// Run the enhancer
const enhancer = new ArticleEnhancer();
enhancer.run().catch(console.error);