import React, { useState, useEffect } from 'react';
import axios from 'axios';
import './App.css';

const App = () => {
  const [articles, setArticles] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  // Use environment variable for API URL, fallback to localhost
  const API_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

  useEffect(() => {
    fetchArticles();
  }, []);

  const fetchArticles = async () => {
    try {
      const response = await axios.get(`${API_URL}/articles`);
      setArticles(response.data.data);
      setLoading(false);
    } catch (err) {
      setError('Failed to fetch articles');
      setLoading(false);
    }
  };

  const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };

  if (loading) return <div className="loading">Loading articles...</div>;
  if (error) return <div className="error">{error}</div>;

  return (
    <div className="app">
      <header className="header">
        <h1>BeyondChats Articles</h1>
        <p>Original and Enhanced Articles</p>
      </header>

      <main className="main">
        <div className="articles-grid">
          {articles.map(article => (
            <article key={article.id} className={`article-card ${article.is_updated ? 'enhanced' : 'original'}`}>
              <div className="article-header">
                <h2 className="article-title">{article.title}</h2>
                <span className={`badge ${article.is_updated ? 'enhanced' : 'original'}`}>
                  {article.is_updated ? 'Enhanced' : 'Original'}
                </span>
              </div>
              
              <div className="article-meta">
                <span className="date">Published: {formatDate(article.published_date || article.created_at)}</span>
                {article.url && (
                  <a href={article.url} target="_blank" rel="noopener noreferrer" className="source-link">
                    View Source
                  </a>
                )}
              </div>

              <div className="article-content">
                <p>{article.content.substring(0, 300)}...</p>
              </div>

              {article.references && article.references.length > 0 && (
                <div className="references">
                  <h4>References:</h4>
                  <ul>
                    {article.references.map((ref, index) => (
                      <li key={index}>
                        <a href={ref.url} target="_blank" rel="noopener noreferrer">
                          {ref.title}
                        </a>
                      </li>
                    ))}
                  </ul>
                </div>
              )}

              {article.original_article_id && (
                <div className="original-link">
                  <small>Enhanced version of article #{article.original_article_id}</small>
                </div>
              )}
            </article>
          ))}
        </div>
      </main>
    </div>
  );
};

export default App;