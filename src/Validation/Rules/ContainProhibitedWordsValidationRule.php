<?php

namespace TestAvenga\Validation\Rules;

use TestAvenga\Document;

readonly class ContainProhibitedWordsValidationRule implements ValidationRule
{
    /**
     * @param array $prohibitedWords - be careful with short words that may be found within document as false-positive: "miss" -> "missing"
     */
    public function __construct(private array $prohibitedWords)
    {
    }

    public function validate(Document $document): true|array
    {
        foreach ($this->prohibitedWords as $word) {
            if (str_contains($document->content, $word)) {
                return ['Document contains prohibited words: ' . $word];
            }
        }

        return true;
    }
}