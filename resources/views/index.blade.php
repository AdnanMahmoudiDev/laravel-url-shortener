<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <h1>URL Shortener</h1>

    <form action="/shorten" method="POST">
        @csrf
        <input type="url" name="original_url" placeholder="Enter your URL..." required>
        <button type="submit">Shorten URL</button>
    </form>

    @if(session('short_url'))
        <div class="result">
            <a href="{{ session('short_url') }}" target="_blank" class="short-link">
                {{ session('short_url') }}
            </a>

            <button class="copy-btn" onclick="copyLink()">
                Copy
            </button>
        </div>
    @endif

</div>

<script>
    function copyLink() {
        const link = "{{ session('short_url') }}";

        navigator.clipboard.writeText(link).then(() => {
            alert("Copied to clipboard!");
        });
    }
</script>

</body>
</html>
