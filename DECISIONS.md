# Project Decisions – AI Website Builder

## 1. Technology Stack
- Backend: Laravel 13 and PHP 8.6
- Database: MySQL
- Frontend: HTML, CSS, JavaScript and Blade
- AI Integration: Google Gemini API

## 2. Data Storage
Business details and generated website HTML are stored in MySQL. Uploaded business documents and images are stored using Laravel's public storage.

## 3. AI Generation and Fallback
The application attempts to generate website HTML using the Gemini API. If the API is unavailable or returns no usable output, a predefined HTML template is used as a fallback.

The fallback is not represented as AI-generated content.

## 4. Accuracy and Trust
The generation prompt instructs the AI to use only the supplied business information and avoid inventing contact details, addresses, prices, reviews or opening hours.

## 5. Editing and Publishing
Users can edit generated HTML, preview changes, save updates and access a published website route using the business ID.

## 6. Current Limitations
- External website and social media research is not fully implemented.
- Uploaded documents are stored, but their contents are not yet extracted and incorporated into website generation.
- Publishing currently uses a local Laravel route; public hosting is not configured.
- AI generation depends on Gemini API availability.