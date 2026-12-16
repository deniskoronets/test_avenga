<?php

namespace TestAvenga\Validation;

use TestAvenga\Document;
use TestAvenga\Exceptions\TenantConfigException;

readonly class DocumentValidator
{
    public function __construct(private TenantValidationRulesLoader $rulesLoader)
    {

    }

    public function validate(Document $document): DocumentValidationResult
    {
        try {
            $validationRules = $this->rulesLoader->load($document->tenantId);
        } catch (TenantConfigException $e) {
            var_dump($e->getMessage()); // log?
            return new DocumentValidationResult(false, ['Tenant config error.']);
        }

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