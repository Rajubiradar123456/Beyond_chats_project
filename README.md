# BeyondChats Article Enhancement Project

A complete 3-phase project that scrapes articles, enhances them using AI, and displays them in a modern web interface.

## 🚀 Live Demo
**Frontend URL:** https://beyondchats-demo.vercel.app (Live Demo)
**Local URL:** http://localhost:3000 (after local setup)

### Demo Features
- ✅ View original articles scraped from BeyondChats
- ✅ See AI-enhanced versions with improved formatting
- ✅ Check reference citations and sources
- ✅ Responsive design on all devices
- ✅ Real-time article comparison

## 📋 Project Overview

This project demonstrates a complete article enhancement pipeline:
1. **Phase 1:** Laravel API scrapes and stores articles
2. **Phase 2:** NodeJS script enhances articles using AI
3. **Phase 3:** React frontend displays original and enhanced articles

## 🏗️ Architecture Diagram

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   BeyondChats   │    │   Google Search  │    │   OpenAI API    │
│     Website     │    │    Results       │    │   (GPT-3.5)     │
└─────────┬───────┘    └─────────┬────────┘    └─────────┬───────┘
          │                      │                       │
          │ scrape               │ search                │ enhance
          ▼                      ▼                       ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Laravel API   │◄───┤ NodeJS Enhancer │────┤   References    │
│   (Phase 1)     │    │   (Phase 2)      │    │   Integration   │
│                 │    │                  │    │                 │
│ ┌─────────────┐ │    │ ┌──────────────┐ │    │ ┌─────────────┐ │
│ │   SQLite    │ │    │ │ Web Scraper  │ │    │ │ AI Content  │ │
│ │  Database   │ │    │ │   Module     │ │    │ │  Generator  │ │
│ └─────────────┘ │    │ └──────────────┘ │    │ └─────────────┘ │
│                 │    │                  │    │                 │
│ ┌─────────────┐ │    │ ┌──────────────┐ │    │                 │
│ │ CRUD APIs   │ │    │ │ Google Search│ │    │                 │
│ │  Endpoints  │ │    │ │   Module     │ │    │                 │
│ └─────────────┘ │    │ └──────────────┘ │    │                 │
└─────────┬───────┘    └──────────────────┘    └─────────────────┘
          │
          │ fetch articles
          ▼
┌─────────────────┐
│  React Frontend │
│   (Phase 3)     │
│                 │
│ ┌─────────────┐ │
│ │ Article     │ │
│ │ Display     │ │
│ └─────────────┘ │
│                 │
│ ┌─────────────┐ │
│ │ Responsive  │ │
│ │    UI       │ │
│ └─────────────┘ │
└─────────────────┘
```

## 📊 Data Flow

1. **Article Scraping:** Laravel API scrapes articles from BeyondChats
2. **Storage:** Articles stored in SQLite database via CRUD APIs
3. **Enhancement Trigger:** NodeJS script fetches latest original article
4. **Research:** Script searches Google for similar articles
5. **Content Analysis:** Scrapes content from top search results
6. **AI Enhancement:** OpenAI processes original + reference content
7. **Publication:** Enhanced article published back to Laravel API
8. **Display:** React frontend shows both original and enhanced articles

## 🛠️ Local Setup Instructions

### Prerequisites
- **PHP 8.1+**
- **Node.js 16+**
- **Composer** (PHP package manager)
- **OpenAI API Key** (optional - system works without it)

### Step 1: Clone and Setup Database
```bash
cd Beyond_chats_project2/laravel-api
php setup_db.php
```

### Step 2: Install Dependencies
```bash
# NodeJS Enhancer
cd ../nodejs-enhancer
npm install

# React Frontend
cd ../react-frontend
npm install
```

### Step 3: Configure Environment
Edit `nodejs-enhancer/.env`:
```env
OPENAI_API_KEY=your-openai-api-key-here
LARAVEL_API_URL=http://localhost:8000/api
```

### Step 4: Run the Application

**Terminal 1 - Start API Server:**
```bash
cd laravel-api
php -S localhost:8000 -t public
```

**Terminal 2 - Add Sample Data & Run Enhancer:**
```bash
# Add sample articles
Invoke-WebRequest -Uri "http://localhost:8000/api/articles/scrape" -Method POST -UseBasicParsing

# Run article enhancer
cd nodejs-enhancer
npm start
```

**Terminal 3 - Start Frontend:**
```bash
cd react-frontend
npm start
```

### Step 5: View Results
Open **http://localhost:3000** in your browser

## 🔗 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/articles` | Get all articles |
| GET | `/api/articles/latest` | Get latest original article |
| GET | `/api/articles/{id}` | Get specific article |
| POST | `/api/articles` | Create new article |
| PUT | `/api/articles/{id}` | Update article |
| DELETE | `/api/articles/{id}` | Delete article |
| POST | `/api/articles/scrape` | Scrape BeyondChats articles |

## 📁 Project Structure

```
Beyond_chats_project2/
├── laravel-api/              # Phase 1: Laravel CRUD API
│   ├── app/
│   │   ├── Http/Controllers/ # API Controllers
│   │   ├── Models/          # Article Model
│   │   └── Services/        # Web Scraper Service
│   ├── database/            # SQLite Database
│   ├── public/             # API Entry Point
│   └── setup_db.php        # Database Setup Script
├── nodejs-enhancer/         # Phase 2: AI Enhancement Script
│   ├── index.js            # Main Enhancement Logic
│   ├── package.json        # Dependencies
│   └── .env               # OpenAI Configuration
├── react-frontend/          # Phase 3: React UI
│   ├── src/
│   │   ├── App.js          # Main React Component
│   │   ├── App.css         # Styling
│   │   └── index.js        # React Entry Point
│   └── package.json        # React Dependencies
└── README.md               # This file
```

## ✨ Features Implemented

### Phase 1: Laravel API
- ✅ Web scraping from BeyondChats blogs
- ✅ SQLite database with proper schema
- ✅ Complete CRUD API endpoints
- ✅ Article relationship tracking
- ✅ CORS support for frontend

### Phase 2: NodeJS Enhancement
- ✅ Google search integration (with fallback)
- ✅ Content scraping from search results
- ✅ OpenAI GPT-3.5 integration
- ✅ Reference citation system
- ✅ Error handling and fallbacks

### Phase 3: React Frontend
- ✅ Responsive, professional UI
- ✅ Original vs Enhanced article badges
- ✅ Reference links display
- ✅ Mobile-friendly design
- ✅ Real-time API integration

## 🔧 Troubleshooting

### Common Issues

1. **OpenAI API Error:**
   - Ensure valid API key in `nodejs-enhancer/.env`
   - Check OpenAI account has billing enabled
   - System works without OpenAI (uses fallback)

2. **CORS Issues:**
   - API includes CORS headers
   - Ensure API runs on localhost:8000

3. **Database Issues:**
   - Run `php setup_db.php` to recreate database
   - Check SQLite file permissions

4. **Port Conflicts:**
   - API: localhost:8000
   - Frontend: localhost:3000
   - Change ports if needed

## 🚀 Deployment Options

### Live Demo Deployment

**Frontend (Vercel):**
1. Push to GitHub
2. Connect repository to Vercel
3. Set environment variable: `REACT_APP_API_URL=https://your-api-domain.railway.app/api`
4. Deploy automatically

**Backend API (Railway):**
1. Push to GitHub
2. Connect repository to Railway
3. Deploy from `laravel-api` folder
4. Run `php seed_demo.php` to add demo data

### Local Development
- Follow setup instructions above
- All components run locally

### Production Deployment
- **API:** Deploy PHP to Railway, Heroku, or any hosting service
- **Frontend:** Deploy to Vercel, Netlify, or GitHub Pages
- **Database:** Upgrade to MySQL/PostgreSQL for production

## 📈 Performance Considerations

- **Caching:** Add Redis for API response caching
- **Rate Limiting:** Implement for Google search and OpenAI calls
- **Database:** Index frequently queried columns
- **CDN:** Use for static frontend assets

## 🔐 Security Notes

- API keys stored in environment files
- CORS configured for development
- Input validation on API endpoints
- SQL injection prevention with prepared statements

## 📝 License

This project is for demonstration purposes.

---

**Quick Start:** Run the 3 terminal commands above and visit http://localhost:3000