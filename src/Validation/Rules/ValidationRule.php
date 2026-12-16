<?php

namespace TestAvenga\Validation\Rules;

use TestAvenga\Document;

interface ValidationRule
{
    /**
     * @return true|array - either a success validation or array of errors
     */
    public function validate(Document $document): true|array;
}