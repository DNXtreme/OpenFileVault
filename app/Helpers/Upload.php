<?php

declare(strict_types=1);

namespace App\Helpers;

class Upload
{
    private static array $errors = [];

    public static function process(array $file, array $config): ?array
    {
        self::$errors = [];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            self::$errors[] = self::phpError($file['error']);
            return null;
        }

        if ($file['size'] > $config['max_size']) {
            self::$errors[] = 'File exceeds maximum size of ' . self::formatSize($config['max_size']) . '.';
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if ($mimeType === false || $mimeType === 'application/octet-stream') {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $extMap = [
                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
                'gif' => 'image/gif', 'webp' => 'image/webp', 'pdf' => 'application/pdf',
                'zip' => 'application/zip', 'rar' => 'application/x-rar-compressed',
                '7z' => 'application/x-7z-compressed', 'mp4' => 'video/mp4',
                'webm' => 'video/webm', 'mp3' => 'audio/mpeg', 'wav' => 'audio/wav',
                'txt' => 'text/plain', 'css' => 'text/css',
                'js' => 'text/javascript', 'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls' => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ];
            $mimeType = $extMap[$ext] ?? 'application/octet-stream';
        }

        if (!in_array($mimeType, $config['allowed_mimes'], true)) {
            self::$errors[] = 'File type "' . Security::sanitize($mimeType) . '" is not allowed.';
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $config['allowed_extensions'], true)) {
            self::$errors[] = 'File extension "' . Security::sanitize($extension) . '" is not allowed.';
            return null;
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $config['directory'] . '/' . $storedName;

        if (!is_dir($config['directory'])) {
            mkdir($config['directory'], 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            self::$errors[] = 'Failed to save uploaded file.';
            return null;
        }

        chmod($destination, 0644);

        return [
            'original_name' => $file['name'],
            'stored_name'    => $storedName,
            'mime_type'      => $mimeType,
            'file_size'      => $file['size'],
            'file_hash'      => hash_file('sha256', $destination),
        ];
    }

    public static function getErrors(): array
    {
        return self::$errors;
    }

    private static function phpError(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'Upload stopped by extension.',
            default               => 'Unknown upload error.',
        };
    }

    public static function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        $size = (float) $bytes;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . ' ' . $units[$i];
    }
}
