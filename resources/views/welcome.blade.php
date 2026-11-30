<!DOCTYPE html>
<html>
<head>
    <title>AI Website Builder</title>
</head>
<body>

    <h1>AI Website Builder ✨</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('businesses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Business Name</label><br>
        <input type="text" name="business_name" required><br><br>

        <label>City</label><br>
        <input type="text" name="city" required><br><br>

        <label>Description</label><br>
        <textarea name="description"></textarea><br><br>

        <label>Website URL</label><br>
        <input type="url" name="website_url"><br><br>

        <label>Social Media Links</label><br>
        <textarea name="social_links"></textarea><br><br>

        <label>Google Business Profile Link</label><br>
        <input type="url" name="google_business_url"><br><br>

        <label>Upload Documents and Images</label><br>
        <input type="file" name="files[]" multiple accept=".pdf,.png,.jpg,.jpeg"><br><br>

        <button type="submit">Generate My Website ✨</button>
    </form>

</body>
</html>