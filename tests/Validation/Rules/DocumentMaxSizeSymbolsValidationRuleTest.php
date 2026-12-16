<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TestAvenga\Document;
use TestAvenga\Tenants;
use TestAvenga\Validation\Rules\DocumentMaxSizeSymbolsValidationRule;

class DocumentMaxSizeSymbolsValidationRuleTest extends TestCase
{
    #[DataProvider('documentAndResultProvider')]
    public function testDocumentValidation(bool $success, int $maxLengthSymbols, string $documentContent)
    {
        $validationRule = new DocumentMaxSizeSymbolsValidationRule($maxLengthSymbols);
        $document = new Document('test', Tenants::Other, $documentContent, []);
        $validation = $validationRule->validate($document);

        if ($success) {
            $this->assertTrue($validation);
        } else {
            $this->assertIsArray($validation);
        }
    }

    public static function documentAndResultProvider() : \Iterator
    {
        // Valid
        yield [true, 10, ''];
        yield [true, 10, '123456789'];
        yield [true, 10, '1234567891'];
        yield [true, 10, 'йцуйцуйцу'];

        // Invalid
        yield [false, 10, '1234567891long'];
        yield [false, 10, '1234567891longverylong1234567891longverylong1234567891longverylong1234567891longverylong123'];
    }
}