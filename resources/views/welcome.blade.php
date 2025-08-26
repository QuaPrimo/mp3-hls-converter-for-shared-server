<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel HLS Jukebox</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <style>
        body { font-family: 'Figtree', sans-serif; background-color: #f9fafb; color: #111827; line-height: 1.5; }
        .container { max-width: 900px; margin: 40px auto; padding: 2rem; background-color: #ffffff; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); }
        h1, h2 { color: #111827; text-align: center; margin-bottom: 1.5rem; }
        #upload-form-section { border-bottom: 1px solid #e5e7eb; padding-bottom: 2rem; margin-bottom: 2rem; }
        #upload-form { display: flex; flex-direction: column; align-items: center; gap: 1rem; }
        input[type="file"] { border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 0.5rem; width: 100%; max-width: 400px; }
        button { background-color: #3b82f6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 0.5rem; cursor: pointer; font-size: 1rem; transition: background-color 0.2s; }
        button:hover { background-color: #2563eb; }
        button:disabled { background-color: #9ca3af; cursor: not-allowed; }
        #status { text-align: center; margin-top: 1rem; font-size: 1rem; color: #374151; }
        #library h2 { text-align: left; }
        .song-item { display: flex; align-items: center; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid #e5e7eb; }
        .song-item:last-child { border-bottom: none; }
        .song-name { font-weight: 600; }
        .player-wrapper { width: 60%; }
        video.hls-player { width: 100%; height: 54px; }
    </style>
</head>
<body>
    <div class="container">
        <section id="upload-form-section">
            <h1>Upload New Song</h1>
            <form id="upload-form" action="{{ route('song.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="song" id="song-input" accept=".mp3" required>
                <button type="submit">Upload and Convert</button>
            </form>
            <div id="status"></div>
        </section>

        <section id="library">
            <h2>Song Library</h2>
            @if($songs->isEmpty())
                <p>No songs have been uploaded yet.</p>
            @else
                <div class="song-list">
                    @foreach($songs as $song)
                        <div class="song-item">
                            <div class="song-name">{{ $song->original_name }}</div>
                            <div class="player-wrapper">
                                <video class="hls-player" data-src="{{ Storage::url($song->storage_path) }}" controls></video>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <script>
        // Handle the file upload
        document.getElementById('upload-form').addEventListener('submit', function(event) {
            event.preventDefault();

            const form = event.target;
            const formData = new FormData(form);
            const statusDiv = document.getElementById('status');
            const submitButton = form.querySelector('button');

            statusDiv.textContent = 'Uploading and converting... Please wait.';
            submitButton.disabled = true;

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw new Error(err.message || 'An unknown server error occurred.'); });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    statusDiv.textContent = 'Conversion successful! Refreshing library...';
                    location.reload(); // Reload the page to show the new song in the list
                } else {
                    throw new Error(data.error || 'Conversion failed.');
                }
            })
            .catch(error => {
                statusDiv.textContent = `Error: ${error.message}`;
                console.error('Error:', error);
                submitButton.disabled = false;
            });
        });

        // Initialize all HLS players on the page
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.hls-player').forEach(playerElement => {
                const videoSrc = playerElement.getAttribute('data-src');
                if (videoSrc) {
                    if (Hls.isSupported()) {
                        const hls = new Hls();
                        hls.loadSource(videoSrc);
                        hls.attachMedia(playerElement);
                    } else if (playerElement.canPlayType('application/vnd.apple.mpegurl')) {
                        playerElement.src = videoSrc;
                    }
                }
            });
        });
    </script>
</body>
</html>
