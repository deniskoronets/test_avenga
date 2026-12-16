<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TestAvenga\Document;
use TestAvenga\Tenants;
use TestAvenga\Validation\Rules\RequiredMetadataValidationRule;

class RequiredMetadataValidationRuleTest extends TestCase
{
    #[DataProvider('documentAndResultProvider')]
    public function testDocumentValidation(bool $success, array $ruleRequiredMetadata, array $documentMetaData)
    {
        $validationRule = new RequiredMetadataValidationRule($ruleRequiredMetadata);
        $document = new Document('test', Tenants::Other, 'abracadabra', $documentMetaData);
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
        yield [true, [], []];
        yield [true, ['mime-type'], ['mime-type' => 'text/html']];
        yield [true, ['mime-type'], ['mime-type' => 'text/plain']];

        // Invalid
        yield [false, ['mime-type'], ['content-type' => 'text/plain']];
        yield [false, ['mime-type'], []];
    }
}