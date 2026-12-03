<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;

class MaterialMetadata
{
    public function inspect(string $path): array
    {
        if (! preg_match('#^materials/[a-zA-Z0-9._/-]+$#', $path) || str_contains($path, '..') || ! Storage::disk('local')->exists($path)) {
            throw ValidationException::withMessages(['path' => 'Upload a file to the private material library.']);
        }
        $full = Storage::disk('local')->path($path);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($full);
        if (! in_array($mime, ['video/mp4', 'video/webm', 'application/pdf'], true)) {
            throw ValidationException::withMessages(['path' => 'Supported files: MP4, WebM and PDF.']);
        }
        $duration = null;
        if (str_starts_with($mime, 'video/')) {
            try {
                $process = new Process([config('learning.ffprobe'), '-v', 'error', '-show_entries', 'format=duration', '-of', 'default=noprint_wrappers=1:nokey=1', $full]);
                $process->setTimeout(30)->mustRun();
                $duration = (float) trim($process->getOutput());
            } catch (\Throwable $e) {
                throw ValidationException::withMessages(['path' => 'Unable to inspect this video. Check FFprobe configuration and upload a valid MP4 or WebM.']);
            }
            if ($duration <= 0) {
                throw ValidationException::withMessages(['path' => 'The video must have a valid duration.']);
            }
        }

        return ['kind' => $duration ? 'video' : 'pdf', 'mime_type' => $mime, 'size_bytes' => filesize($full), 'duration_seconds' => $duration];
    }
}
