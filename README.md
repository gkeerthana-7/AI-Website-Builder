# AI Website Builder

A Laravel-based application that helps small business owners create, preview, edit, save and publish business websites using business information and uploaded files.

## Features

- Business name, city and description input.
- Website, social media and Google Business Profile URL fields.
- Upload business documents (PDF) and images.
- Extract text from uploaded PDF documents using PDF Parser.
- Display extracted PDF information on the generated website.
- Display uploaded images in a website gallery.
- Gemini API integration for website generation.
- HTML template fallback when AI generation is unavailable.
- Website preview using an iframe.
- Edit and save generated website content.
- Publish website through a business-specific URL.
- Store business information, uploaded file metadata and generated HTML in MySQL.

## Technology Stack

- PHP 8.6
- Laravel 13
- MySQL
- HTML, CSS and JavaScript
- Blade Templates
- Google Gemini API
- Smalot PDF Parser

## Installation

1. Clone the repository.

2. Install PHP dependencies:

   `composer install`

3. Copy the environment file:

   `cp .env.example .env`

4. Generate the application key:

   `php artisan key:generate`

5. Configure MySQL database details in `.env`.

6. Run migrations:

   `php artisan migrate`

7. Create the storage link:

   `php artisan storage:link`

8. Start the Laravel server:

   `php artisan serve`

9. Open `http://127.0.0.1:8000` in your browser.

## AI Configuration

Configure the Gemini API key in the environment and Laravel services configuration before using AI generation.

Never commit API keys or the `.env` file to GitHub.

## How It Works

1. Enter business information.
2. Upload optional PDF documents and images.
3. Submit the form to generate a website.
4. The application extracts text from uploaded PDFs and displays uploaded images in the generated website.
5. Preview the generated website.
6. Edit and save changes.
7. Use the Publish Website button to access the saved website.

## Current Limitations

- External website and social media research is not fully implemented.
- Gemini generation depends on API availability.
- A predefined HTML template is used when AI generation fails.
- Individual section regeneration is not implemented.
- Publishing currently uses a local Laravel route. Public hosting is not configured.

## Database

Business details, uploaded file metadata and generated website HTML are stored using MySQL.

## Author

G Keerthana