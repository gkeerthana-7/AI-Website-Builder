# Project Decisions – AI Website Builder

## 1. Technology Stack
- Backend: Laravel 13 and PHP 8.6
- Database: MySQL
- Frontend: HTML, CSS, JavaScript and Blade
- AI Integration: Google Gemini API
- PDF Processing: Smalot PDF Parser

## 2. Data Storage
Business details, uploaded file metadata and generated website HTML are stored in MySQL.

Uploaded PDF documents and images are stored using Laravel public storage.

## 3. AI Generation and Fallback
The application attempts to generate website HTML using the Gemini API.

If the API is unavailable or returns no usable output, a predefined HTML template is used as a fallback.

The fallback is not represented as AI-generated content.

## 4. Uploaded File Processing
- PDF text is extracted using the PDF Parser library.
- Extracted PDF information is displayed in a separate section on the generated website.
- Uploaded images are displayed in an image gallery.

## 5. Accuracy and Trust
The generation prompt instructs the AI to use the supplied business information and avoid inventing contact details, addresses, prices, reviews or opening hours.

When information is uncertain, users should verify it with the business.

## 6. Editing and Publishing
Users can preview generated websites, edit HTML content, save updates and access a published website route using the business ID.

## 7. Features Not Implemented
The following features were kept outside the current implementation scope:
- Complete external website and social media research.
- Automatic Google Business Profile data extraction.
- Individual website section regeneration.
- Conflict resolution between multiple external information sources.
- Public hosting and deployment.

## 8. Current Limitations
- Gemini generation depends on API availability and may fall back to the predefined HTML template.
- External website and social media research is not fully implemented.
- Publishing currently uses a local Laravel route and is not publicly accessible.

## 9. Next Steps
- Implement reliable external website and social media data collection.
- Add individual section regeneration.
- Improve source verification and conflict handling.
- Deploy the application to a public hosting platform.
- Improve AI generation reliability and error handling.