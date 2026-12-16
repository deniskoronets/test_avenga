<?php

namespace TestAvenga\Validation;

readonly class DocumentValidationResult
{
    public function __construct(
        public bool  $isValid,
        public array $errors = [],
    )
    {
    }
}