<?php

namespace TestAvenga\Validation;

use TestAvenga\Document;
use TestAvenga\Exceptions\TenantConfigException;

readonly class DocumentValidator
{
    public function __construct(private TenantValidationRulesLoader $rulesLoader)
    {

    }

    /**
     * @throws TenantConfigException
     */
    public function validate(Document $document): DocumentValidationResult
    {
        $validationRules = $this->rulesLoader->load($document->tenantId);

        $errors = [];

        foreach ($validationRules as $rule) {
            if (($result = $rule->validate($document)) !== true) {
                $errors[$rule::class] = $result;
            }
        }

        if (empty($errors)) {
            return new DocumentValidationResult(true);
        }

        return new DocumentValidationResult(false, $errors);
    }
}