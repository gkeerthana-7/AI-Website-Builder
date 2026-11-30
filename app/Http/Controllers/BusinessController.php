<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\BusinessFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class BusinessController extends Controller
{
    // Save business details and uploaded files
    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'website_url' => 'nullable|url',
            'social_links' => 'nullable|string',
            'google_business_url' => 'nullable|url',
            'files.*' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:10240',
        ]);

        $business = Business::create([
            'business_name' => $validated['business_name'],
            'city' => $validated['city'],
            'description' => $validated['description'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'social_links' => $validated['social_links'] ?? null,
            'google_business_url' => $validated['google_business_url'] ?? null,
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('business-files', 'public');

                BusinessFile::create([
                    'business_id' => $business->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                ]);
            }
        }

        return redirect()->route('businesses.generate', $business->id);
    }

    // Generate website
    public function generateWebsite(Business $business)
    {
        set_time_limit(180);

        $generatedWebsite = '';
        $generationMethod = 'AI';
// Get uploaded image files
$imageFiles = BusinessFile::where('business_id', $business->id)
    ->whereIn('file_type', ['image/jpeg', 'image/png', 'image/jpg'])
    ->get();

$uploadedImages = '';

foreach ($imageFiles as $image) {
    $imageUrl = asset('storage/' . $image->file_path);

    $uploadedImages .= '<img src="' . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . '" 
        alt="Business Image" 
        style="width:100%; max-width:400px; height:auto; border-radius:12px; margin:10px;">';
}
        // Extract text from uploaded PDF files
        $extractedFileText = '';

        $businessFiles = BusinessFile::where(
            'business_id',
            $business->id
        )->get();

        $pdfParser = new Parser();

        foreach ($businessFiles as $file) {

            $extension = strtolower(
                pathinfo($file->file_name, PATHINFO_EXTENSION)
            );

            if (
                $extension === 'pdf' &&
                Storage::disk('public')->exists($file->file_path)
            ) {
                try {
                    $pdf = $pdfParser->parseFile(
                        Storage::disk('public')->path($file->file_path)
                    );

                    $extractedFileText .= "\n" . $pdf->getText();

                } catch (\Throwable $e) {
                    // Skip PDFs that cannot be read
                }
            }
        }

        // Prepare AI prompt
        $prompt = "Create a professional, modern and responsive business website.

Business Name: {$business->business_name}
City: {$business->city}
Description: {$business->description}
Website: {$business->website_url}
Social Links: {$business->social_links}
Google Business Profile: {$business->google_business_url}

Rules:
- Use only the information provided.
- Never invent phone numbers, addresses, prices, reviews or opening hours.
- Omit missing information.
- Return complete HTML with embedded CSS.
- Return only HTML code.";

        // Add extracted PDF information to the prompt
        if (!empty(trim($extractedFileText))) {
            $prompt .= "\n\nInformation extracted from uploaded PDF files:\n";

            $prompt .= mb_substr(
                $extractedFileText,
                0,
                12000
            );
        }

        // Try Gemini API
        try {
            $response = Http::withOptions([
                'verify' => 'C:/Users/keert/Downloads/cacert.pem',
                'timeout' => 30,
                'connect_timeout' => 10,
            ])->withHeaders([
                'x-goog-api-key' => config('services.gemini.key'),
                'Content-Type' => 'application/json',
            ])->post(
                'https://generativelanguage.googleapis.com/v1beta/interactions',
                [
                    'model' => 'gemini-3.8-flash',
                    'input' => $prompt,
                ]
            );

            if ($response->successful()) {

                foreach ($response->json('outputs', []) as $output) {
                    if (($output['type'] ?? '') === 'text') {
                        $generatedWebsite .= $output['text'] ?? '';
                    }
                }

                if (empty($generatedWebsite)) {
                    foreach ($response->json('steps', []) as $step) {

                        if (($step['type'] ?? '') === 'model_output') {

                            foreach ($step['content'] ?? [] as $content) {

                                if (($content['type'] ?? '') === 'text') {
                                    $generatedWebsite .= $content['text'] ?? '';
                                }
                            }
                        }
                    }
                }

                $generatedWebsite = preg_replace(
                    '/^```(?:html)?\s*|\s*```$/i',
                    '',
                    trim($generatedWebsite)
                );
            }

        } catch (\Throwable $e) {
            // Continue with fallback if AI is unavailable
        }

        // Automatic fallback website
        if (empty(trim($generatedWebsite))) {

            $generationMethod = 'Template Fallback';

            $name = htmlspecialchars(
                $business->business_name,
                ENT_QUOTES,
                'UTF-8'
            );

            $city = htmlspecialchars(
                $business->city,
                ENT_QUOTES,
                'UTF-8'
            );

            $description = htmlspecialchars(
                $business->description ??
                'Discover our services and learn more about our business.',
                ENT_QUOTES,
                'UTF-8'
            );

            $website = '';

            if ($business->website_url) {

                $safeUrl = htmlspecialchars(
                    $business->website_url,
                    ENT_QUOTES,
                    'UTF-8'
                );

                $website = "<a href=\"{$safeUrl}\" target=\"_blank\" rel=\"noopener noreferrer\">Visit Our Website</a>";
            }

            $generatedWebsite = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$name}</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fffaf5;
    color: #333;
}

header {
    background: #59352a;
    color: white;
    padding: 25px 8%;
    text-align: center;
}

header h1 {
    font-size: 38px;
    margin: 10px;
}

.hero {
    padding: 90px 20px;
    text-align: center;
    background: #f5dfd0;
}

.hero h2 {
    font-size: 36px;
    color: #59352a;
}

.hero p {
    max-width: 650px;
    margin: 20px auto;
    line-height: 1.8;
    font-size: 18px;
}

.button {
    display: inline-block;
    background: #59352a;
    color: white;
    padding: 14px 28px;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 15px;
}

.about {
    padding: 55px 20px;
    text-align: center;
}

.about h2 {
    color: #59352a;
}

footer {
    background: #59352a;
    color: white;
    padding: 22px;
    text-align: center;
}

@media(max-width:600px) {
    header h1 {
        font-size: 27px;
    }

    .hero h2 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<header>
    <h1>{$name}</h1>
    <p>{$city}</p>
</header>

<section class="hero">
    <h2>Welcome to {$name}</h2>
    <p>{$description}</p>
    {$website}
</section>

<section class="about">
    <h2>About Our Business</h2>
    <p>{$description}</p>
</section>

<footer>
    <p>&copy; 2026 {$name}. All rights reserved.</p>
</footer>

</body>
</html>
HTML;
        }
// Add uploaded images to the generated website
if (!empty($uploadedImages)) {

    $imageGallery = '
    <section style="padding:40px 20px; text-align:center; background:#fffaf5;">
        <h2 style="color:#59352a;">Our Bakery Gallery</h2>
        <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">
            ' . $uploadedImages . '
        </div>
    </section>';

    $generatedWebsite = str_ireplace(
        '</body>',
        $imageGallery . '</body>',
        $generatedWebsite
    );
}
// Display extracted PDF information on the website
if (!empty(trim($extractedFileText))) {
    $safeDocumentText = nl2br(
        htmlspecialchars($extractedFileText, ENT_QUOTES, 'UTF-8')
    );

    $documentSection = '
    <section style="padding:40px 8%; background:#fff; line-height:1.8;">
        <h2 style="color:#59352a; text-align:center;">
            More About Our Business
        </h2>
        <div style="max-width:900px; margin:auto;">
            ' . $safeDocumentText . '
        </div>
    </section>';

    $generatedWebsite = str_ireplace(
        '</body>',
        $documentSection . '</body>',
        $generatedWebsite
    );
}
        // Save generated website in database
        $business->update([
            'generated_html' => $generatedWebsite,
        ]);

        return view('generated-website', [
            'generatedWebsite' => $generatedWebsite,
            'business' => $business,
            'generationMethod' => $generationMethod,
        ]);
    }

    // Display saved website
    public function showWebsite(Business $business)
    {
        if (empty($business->generated_html)) {
            return back()->withErrors([
                'ai' => 'No generated website found.'
            ]);
        }

        return view('generated-website', [
            'generatedWebsite' => $business->generated_html,
            'business' => $business,
            'generationMethod' => 'Saved Website',
        ]);
    }

    // Save edited website
    public function updateWebsite(Request $request, Business $business)
    {
        $request->validate([
            'generated_html' => 'required|string',
        ]);

        $business->update([
            'generated_html' => $request->generated_html,
        ]);

        return redirect()
            ->route('businesses.website', $business->id)
            ->with('success', 'Website updated successfully!');
    }
}