<?php

namespace TestAvenga\Validation\Rules;

use TestAvenga\Document;

readonly class DocumentMaxSizeSymbolsValidationRule implements ValidationRule
{
    public function __construct(private int $maxSizeSymbols)
    {
    }

    public function validate(Document $document): true|array
    {
        $documentSize = mb_strlen($document->content);

        if ($documentSize > $this->maxSizeSymbols) {
            return ['Document is too large (' . $documentSize . ' symbols) vs ' . $this->maxSizeSymbols . ' symbols limit'];
        }

        return true;
    }
}