<?php

namespace BlokForge\Blocks\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Block media uploads.
 *
 * Differences from the legacy implementation, by design:
 * - validation errors are VISIBLE (the legacy code silently ignored a
 *   file over 5 MB or of a wrong type);
 * - the block data stores the PATH, never a full URL — the URL is built
 *   by the resolver, so moving the site to another domain or disk does
 *   not break stored data;
 * - a photo smaller than its slot produces a warning, not a failure.
 */
class MediaUploader
{
    public function __construct(private SlotChecker $slots) {}

    /**
     * @param array{width:int, height:int, fit:string, hint:string}|null $slot
     * @return array{path:string, url:string, warnings:string[]}
     */
    public function store(UploadedFile $file, ?array $slot = null): array
    {
        $maxKb = (int) config('constructor.media.max_size_kb', 5120);
        $mimes = (array) config('constructor.media.mimes', ['jpg', 'jpeg', 'png', 'webp']);

        if (! $file->isValid()) {
            throw ValidationException::withMessages(['file' => 'Файл не загрузился. Попробуйте ещё раз.']);
        }
        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages(['file' => "Файл больше {$maxKb} КБ — загрузка отклонена."]);
        }
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, $mimes, true)) {
            throw ValidationException::withMessages(['file' => 'Недопустимый тип файла. Разрешены: '.implode(', ', $mimes).'.']);
        }

        $disk = (string) config('constructor.media.disk', 'public');
        $directory = trim((string) config('constructor.media.directory', 'blocks'), '/');
        $path = $file->store($directory, $disk);

        $warnings = [];
        $size = @getimagesize($file->getRealPath());
        if ($size) {
            $warnings = $this->slots->check($slot, (int) $size[0], (int) $size[1]);
        }

        return [
            'path' => $path,
            'url' => Storage::disk($disk)->url($path),
            'warnings' => $warnings,
        ];
    }

    /** Build a public URL for a stored path (used by front templates via the renderer). */
    public function url(string $path): string
    {
        if (preg_match('#^https?://#', $path)) {
            return $path; // already absolute (external or legacy data)
        }
        return Storage::disk((string) config('constructor.media.disk', 'public'))->url($path);
    }
}
