<!DOCTYPE html>
<html>
<head>
    <title>Tesla News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">Latest Tesla News</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($article['urlToImage'])
                        <img src="{{ $article['urlToImage'] }}" class="card-img-top" alt="News Image">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article['title'] }}</h5>
                        <p class="card-text">
                            {{ \Illuminate\Support\Str::limit($article['description'], 100) }}
                        </p>

                        <a href="{{ $article['url'] }}" target="_blank" class="btn btn-primary mt-auto">
                            Read More
                        </a>
                    </div>

                    <div class="card-footer text-muted small">
                        Source: {{ $article['source']['name'] ?? 'Unknown' }}
                        <br>
                        {{ date('d M Y H:i', strtotime($article['publishedAt'])) }}
                    </div>
                </div>
            </div>
        @empty
            <p>No news found.</p>
        @endforelse
    </div>
</div>
</body>
</html>
