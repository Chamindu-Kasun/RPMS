
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ .
    '/../app/Services/UploadValidator.php';

class UploadValidatorTest extends TestCase
{
    public function testAcceptsValidPdfFile(): void
    {
        $validator = new UploadValidator();

        $result = $validator->validate(
            'research.pdf',
            2 * 1024 * 1024
        );

        $this->assertTrue($result['valid']);
    }

    public function testRejectsInvalidFileType(): void
    {
        $validator = new UploadValidator();

        $result = $validator->validate(
            'research.exe',
            2 * 1024 * 1024
        );

        $this->assertFalse($result['valid']);
    }

    public function testRejectsFileLargerThan10MB(): void
    {
        $validator = new UploadValidator();

        $result = $validator->validate(
            'research.pdf',
            11 * 1024 * 1024
        );

        $this->assertFalse($result['valid']);
    }

    public function testRejectsEmptyFile(): void
    {
        $validator = new UploadValidator();

        $result = $validator->validate(
            'research.pdf',
            0
        );

        $this->assertFalse($result['valid']);
    }
}
