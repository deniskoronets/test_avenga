<?php

declare(strict_types=1);

use TestAvenga\Document;
use TestAvenga\Exceptions\TenantConfigException;
use TestAvenga\Tenants;
use TestAvenga\Validation\DocumentValidatorFactory;

require 'vendor/autoload.php';

$validDocument = new Document('test', Tenants::Other, 'abracadabra', ['mime-type' => 'text/plain']); // file has mimetype
$invalidDocument = new Document('test', Tenants::Other, 'abracadabra', []); // no mime type

$validSomeDocument = new Document('test', Tenants::Some, 'abraca', []); // no prohibited words and length less than 10
$invalidSomeDocument = new Document('test', Tenants::Some, '123456789011111', []); // length more than 10
$invalid2SomeDocument = new Document('test', Tenants::Some, 'missing it', []); // contain "missing"

$validator = DocumentValidatorFactory::make();

try {
    var_dump(
        'Valid:',
        $validator->validate($validDocument),
        $validator->validate($validSomeDocument),

        'Invalid:',
        $validator->validate($invalidDocument),
        $validator->validate($invalidSomeDocument),
        $validator->validate($invalid2SomeDocument)
    );
} catch (TenantConfigException $e) {
    var_dump('!!! ' . $e->getMessage());
}