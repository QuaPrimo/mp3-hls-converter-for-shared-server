<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SongController extends Controller
{
    /**
     * Display a list of all songs.
     */
    public function index()
    {
        $songs = Song::latest()->get();
        return view('welcome', ['songs' => $songs]);
    }

    /**
     * Upload, convert, and store a new song.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'song' => 'required|mimes:mp3|max:10240', // Max 10MB
        ]);

        $songFile = $request->file('song');
        $originalName = $songFile->getClientOriginalName();
        
        // Create a URL-friendly slug from the original name
        $songSlug = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));

        // Handle potential duplicate slugs by adding a unique suffix
        $storageDirectory = 'public/hls/' . $songSlug;
        $counter = 1;
        while (Storage::disk('local')->exists($storageDirectory)) {
            $storageDirectory = 'public/hls/' . $songSlug . '-' . $counter;
            $counter++;
        }
        
        // Store the temporary MP3 file
        $tempFileName = Str::uuid() . '.mp3';
        $songFile->storeAs('uploads', $tempFileName, 'local');
        $inputPath = Storage::disk('local')->path('uploads/' . $tempFileName);

        // Create the HLS output directory
        Storage::disk('local')->makeDirectory($storageDirectory);
        $outputPlaylistPath = Storage::disk('local')->path($storageDirectory . '/playlist.m3u8');

        // Determine FFmpeg path
        $ffmpegBinary = DIRECTORY_SEPARATOR === '\\'? 'ffmpeg.exe' : 'ffmpeg';
        $ffmpegPath = Storage::disk('local')->path('ffmpeg/' . $ffmpegBinary);

        if (!file_exists($ffmpegPath)) {
            return response()->json(['error' => 'FFmpeg executable not found.'], 500);
        }

        // Build the FFmpeg command with the -vn flag
        $process = new Process([
            $ffmpegPath,
            '-i', $inputPath,
            '-vn', // Add this flag to remove video/artwork
            '-c:a', 'aac',
            '-b:a', '128k',
            '-hls_time', '10',
            '-hls_list_size', '0',
            '-f', 'hls',
            $outputPlaylistPath,
        ]);

        try {
            $process->mustRun();

            // Save song metadata to the database
            Song::create([
                'original_name' => $originalName,
                'storage_path' => $storageDirectory . '/playlist.m3u8',
            ]);

            // Clean up the temporary uploaded MP3
            Storage::disk('local')->delete('uploads/' . $tempFileName);

            return response()->json(['success' => true]);

        } catch (ProcessFailedException $exception) {
            // Clean up created directories and temp file on failure
            Storage::disk('local')->deleteDirectory($storageDirectory);
            Storage::disk('local')->delete('uploads/' . $tempFileName);
            
            return response()->json([
                'success' => false,
                'error' => 'Conversion failed.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }
}
