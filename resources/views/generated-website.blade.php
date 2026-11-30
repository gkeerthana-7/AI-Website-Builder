<!DOCTYPE html>
<html>
<head>
    <title>AI Website Builder - Preview</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        h2 {
            text-align: center;
            padding: 15px;
        }

        .buttons {
            text-align: center;
            margin: 15px;
        }

        button {
            padding: 12px 22px;
            background: #5b4bdb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
        }

        textarea {
            display: none;
            width: 95%;
            height: 300px;
            margin: 15px auto;
            padding: 10px;
            box-sizing: border-box;
        }

        iframe {
            width: 100%;
            height: 75vh;
            border: none;
            background: white;
        }
    </style>
</head>
<body>

    <h2>Your Generated Website ✨</h2>

    @if (session('success'))
        <p style="color: green; text-align:center;">
            {{ session('success') }}
        </p>
    @endif

    <div class="buttons">
    <button onclick="showEditor()">Edit Website</button>
    <button onclick="previewChanges()">Preview Changes</button>

    <a href="{{ route('businesses.publish', $business->id) }}"
       target="_blank"
       style="display:inline-block; padding:12px 22px; background:green; color:white; text-decoration:none; border-radius:6px; margin:5px;">
        Publish Website 🚀
    </a>
</div>

    <form method="POST"
          action="{{ route('businesses.updateWebsite', $business->id) }}">
        @csrf

        <textarea id="editor" name="generated_html">{{ $generatedWebsite }}</textarea>

        <div class="buttons">
            <button type="submit" id="saveButton" style="display:none;">
                Save Changes
            </button>
        </div>
    </form>

    <iframe id="websitePreview" sandbox="allow-scripts"></iframe>

    <script>
        const editor = document.getElementById('editor');
        const preview = document.getElementById('websitePreview');

        preview.srcdoc = editor.value;

        function showEditor() {
            editor.style.display = 'block';
            document.getElementById('saveButton').style.display = 'inline-block';
        }

        function previewChanges() {
            preview.srcdoc = editor.value;
        }
    </script>

</body>
</html>