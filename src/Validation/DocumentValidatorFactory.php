<?php

namespace TestAvenga\Validation;

class DocumentValidatorFactory
{
    public static function make(): DocumentValidator
    {
        $ruleLoader = new TenantValidationRulesLoader();
        return new DocumentValidator($ruleLoader);
    }
}