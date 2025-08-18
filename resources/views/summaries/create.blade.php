<!DOCTYPE html>
<html>
<head>
    <title>AI Text Summarizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

    <h2>AI Text Summarizer</h2>

    <form action="{{ route('summaries.store') }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-3">
            <label for="text" class="form-label">Enter text:</label>
            <textarea placeholder="Paste your text and ask for a summary within a specific word limit." name="text" id="text" rows="6" class="form-control">{{ old('text', $original ?? '') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Summarize</button>
    </form>

    @isset($summary)
        <div class="alert alert-success">
            <h5>Summary:</h5>
            <p>{{ $summary }}</p>
        </div>
    @endisset

</body>
</html>
