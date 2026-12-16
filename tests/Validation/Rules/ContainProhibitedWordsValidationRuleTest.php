<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TestAvenga\Document;
use TestAvenga\Tenants;
use TestAvenga\Validation\Rules\ContainProhibitedWordsValidationRule;

class ContainProhibitedWordsValidationRuleTest extends TestCase
{
    #[DataProvider('documentAndResultProvider')]
    public function testDocumentValidation(bool $success, array $prohibitedWords, string $documentContent)
    {
        $validationRule = new ContainProhibitedWordsValidationRule($prohibitedWords);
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
        yield [true, ['missing'], 'a document that is not miss the word'];
        yield [true, ['кирилиця'], 'кирил тут і зараз'];

        // Invalid
        yield [false, ['miss'], 'a document that is not miss the word'];
        yield [false, ['small'], 'a small document that is not miss the word'];
        yield [false, ['jackpot'], 'great, you won a jackpot'];
        yield [false, ['start'], 'start a document that is not miss the word'];
        yield [false, ['кирилиця'], 'кирилиця тут і зараз'];
    }
}