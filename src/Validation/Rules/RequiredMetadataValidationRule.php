<?php

namespace TestAvenga\Validation\Rules;

use TestAvenga\Document;

readonly class RequiredMetadataValidationRule implements ValidationRule
{
    /**
     * @param array $metadataKeysToRequire - plain string[] with no array keys so we only validate the presence of specific metadata fields
     */
    public function __construct(private array $metadataKeysToRequire)
    {
    }

    public function validate(Document $document): true|array
    {
        $result = array_all($this->metadataKeysToRequire, fn (string $metadata) => isset($document->metadata[$metadata]));

        return $result ?: ['Document must have the following metadata: ' . implode(', ', $this->metadataKeysToRequire)];
    }
}