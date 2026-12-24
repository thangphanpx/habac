<?php

namespace Tests;

use Illuminate\Http\UploadedFile;

/** Ảnh tải lên trong test: ghi thật vào public/uploads rồi dọn sau mỗi test. */
trait UploadsImages
{
    private array $createdUploads = [];

    protected function tearDownUploadsImages(): void
    {
        array_map(fn (string $url) => @unlink(public_path($url)), $this->createdUploads);
    }

    /** File thật trên đĩa để MIME được đoán từ nội dung như khi chạy thật (file fake của Laravel đoán theo đuôi). */
    private function realUpload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, null, null, true);
    }

    /** PNG 1x1 thật (không cần GD để tạo ảnh trong test). */
    private function pngUpload(): UploadedFile
    {
        return $this->realUpload('anh.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));
    }
}
