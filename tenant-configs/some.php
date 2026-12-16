<?php

use TestAvenga\Validation\Rules\ContainProhibitedWordsValidationRule;
use TestAvenga\Validation\Rules\DocumentMaxSizeSymbolsValidationRule;

return [
    new DocumentMaxSizeSymbolsValidationRule(10),
    new ContainProhibitedWordsValidationRule(['missing']),
];