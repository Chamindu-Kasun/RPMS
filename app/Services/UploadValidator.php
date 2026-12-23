
<?php

class UploadValidator
{
    private const ALLOWED_EXTENSIONS = [
        'pdf',
        'doc',
        'docx'
    ];

    private const MAX_FILE_SIZE = 10 * 1024 * 1024;

    public function validate(
        string $fileName,
        int $fileSize
    ): array {

        $errors = [];

        $extension = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );

        if (!in_array(
            $extension,
            self::ALLOWED_EXTENSIONS,
            true
        )) {
            $errors[] = 'Invalid file type.';
        }

        if ($fileSize <= 0) {
            $errors[] = 'Invalid file size.';
        }

        if ($fileSize > self::MAX_FILE_SIZE) {
            $errors[] = 'File exceeds the 10 MB limit.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}
