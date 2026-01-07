<?php

namespace App\Services\Upload;

use App\Models\Upload;
use App\Services\Image\ImageVariantService;

class ChunkUploadService
{
    public function handle($request): array
    {
        $upload = Upload::firstOrCreate(
            ['checksum' => $request->checksum],
            [
                'original_filename' => $request->filename,
                'total_chunks' => $request->total_chunks,
                'uploaded_chunks' => 0,
                'status' => 'uploading'
            ]
        );

        $chunkDir = storage_path("app/chunks/{$upload->id}");
        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0777, true);
        }

        $chunkFile = "{$chunkDir}/{$request->chunk_number}";

        if (!file_exists($chunkFile)) {
            file_put_contents($chunkFile, file_get_contents($request->file('chunk')));
            $upload->increment('uploaded_chunks');
        }

        if (
            $upload->uploaded_chunks == $upload->total_chunks &&
            $upload->status !== 'completed'
        ) {
            $this->merge($upload);
        }

        return ['status' => 'ok'];
    }

    private function merge(Upload $upload): void
    {
        $upload->refresh();
        if ($upload->status === 'completed') return;

        $uploadDir = storage_path('app/uploads');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $finalPath = "{$uploadDir}/{$upload->original_filename}";
        $out = fopen($finalPath, 'w');

        for ($i = 1; $i <= $upload->total_chunks; $i++) {
            fwrite($out, file_get_contents(
                storage_path("app/chunks/{$upload->id}/{$i}")
            ));
        }

        fclose($out);

        if (hash_file('md5', $finalPath) !== $upload->checksum) {
            $upload->update(['status' => 'failed']);
            return;
        }

        $upload->update(['status' => 'completed']);

        app(ImageVariantService::class)->process($upload);
    }
}
