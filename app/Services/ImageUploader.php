<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InvalidImageException;

/**
 * Valideaza si salveaza imaginile incarcate pentru evenimente.
 */
class ImageUploader
{
    private const MAX_SIZE_BYTES = 2 * 1024 * 1024;

    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @param string $uploadDir    folderul de pe disc (public/uploads)
     * @param string $publicPrefix calea vazuta din browser (uploads/)
     */
    public function __construct(
        private string $uploadDir,
        private string $publicPrefix = 'uploads/'
    ) {
    }

    /**
     * Salveaza imaginea si returneaza calea ei publica (ex: uploads/a1b2c3.jpg).
     *
     * @throws InvalidImageException
     */
    public function upload(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new InvalidImageException('Alege o imagine pentru eveniment.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidImageException('Imaginea nu a putut fi încărcată. Încearcă din nou.');
        }

        if ($file['size'] > self::MAX_SIZE_BYTES) {
            throw new InvalidImageException('Imaginea trebuie să aibă maximum 2 MB.');
        }

        // Verificam continutul real al fisierului, nu doar extensia din nume
        $imageInfo = @getimagesize($file['tmp_name']);
        $mimeType = $imageInfo['mime'] ?? '';

        if (!isset(self::ALLOWED_TYPES[$mimeType])) {
            throw new InvalidImageException('Sunt acceptate doar imagini JPG, PNG sau WEBP.');
        }

        // Nume aleator, ca sa nu se suprascrie fisiere si sa nu folosim numele trimis de utilizator
        $fileName = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mimeType];

        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . '/' . $fileName)) {
            throw new InvalidImageException('Imaginea nu a putut fi salvată pe server.');
        }

        return $this->publicPrefix . $fileName;
    }

    /**
     * Sterge o imagine incarcata anterior. Imaginile demo (din images/) nu sunt atinse.
     */
    public function delete(?string $publicPath): void
    {
        if ($publicPath === null || !str_starts_with($publicPath, $this->publicPrefix)) {
            return;
        }

        $fullPath = $this->uploadDir . '/' . basename($publicPath);

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}