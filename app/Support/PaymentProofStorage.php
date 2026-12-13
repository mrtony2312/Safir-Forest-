<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentProofStorage
{
    /**
     * @return array{path: string, original_name: string, mime: string, size: int}
     */
    public function store(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $allowed = [
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'webp' => ['image/webp'],
            'heic' => ['image/heic', 'image/heif', 'application/octet-stream'],
            'pdf' => ['application/pdf', 'application/x-pdf'],
        ];

        if (! isset($allowed[$extension])) {
            $this->reject();
        }

        $mime = strtolower((string) $file->getMimeType());
        if (! in_array($mime, $allowed[$extension], true)) {
            $this->reject();
        }

        $realPath = $file->getRealPath();
        $head = is_string($realPath) ? (string) file_get_contents($realPath, false, null, 0, 256) : '';
        $lowerHead = strtolower($head);

        if (str_contains($head, '<?php') || str_contains($lowerHead, '<script') || str_contains($lowerHead, '<html')) {
            $this->reject();
        }

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) && (! is_string($realPath) || @getimagesize($realPath) === false)) {
            $this->reject();
        }

        if ($extension === 'pdf' && ! str_starts_with($head, '%PDF')) {
            $this->reject();
        }

        $stored = $file->store('payment-proofs', 'local');
        if (! is_string($stored) || ! str_starts_with($stored, 'payment-proofs/') || str_contains($stored, '..')) {
            $this->reject();
        }

        return [
            'path' => $stored,
            'original_name' => $this->originalName($file),
            'mime' => $mime,
            'size' => (int) $file->getSize(),
        ];
    }

    public function delete(string $path): void
    {
        if (str_starts_with($path, 'payment-proofs/') && ! str_contains($path, '..')) {
            Storage::disk('local')->delete($path);
        }
    }

    private function originalName(UploadedFile $file): string
    {
        $name = basename(str_replace('\\', '/', (string) $file->getClientOriginalName()));
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '-', $name) ?: '';
        $name = trim((string) $name, '.-');

        if ($name === '') {
            $extension = strtolower($file->getClientOriginalExtension());

            return 'dovada.'.$extension;
        }

        return mb_substr($name, 0, 180);
    }

    private function reject(): never
    {
        throw ValidationException::withMessages([
            'proof' => __('La prova deve essere una foto (JPG, PNG, WEBP, HEIC) o un documento PDF.'),
        ]);
    }
}
