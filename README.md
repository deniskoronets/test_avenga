# PHP code sample for validating document

Structure
- `/src` 
  - `/Document.php` - a DTO for documents
  - `/Tenants.php` - a anumeration of available tenants (each should have a configuration in `tenant-configs/`)
  - `/Validation`
    - `/Rules` - a directory with rule classes and base interface
    - `/DocumentValidator.php` - a class that figures out which tenant config to load and use loader, then walks through rules and validates the document
    - `/DocumentValidatorFactory.php` - a simple factory for making validator instance since we dont have DI
    - `/TenantValidationRulesLoader.php` - loads a config for tenant with validation rules
- `/tenant-configs` - a list of configs per tenant
- `/tests` - unit tests (for rules)

To run:
- `composer install`
- `composer run test` - to execute test file
- `composer run phpunit` - to run phpunit tests

Brief design reasoning:
- Factory just because we don't have proper DI here
- Configs are in php file because its quite cool way (as for me) to store configuration of that kind. We avoid having that list in class and just include it as a file using loader
- Rules return either true or array because error here is not an unexpected situation to make an exception for it. So just true or errors array.
- Enum is used simply because that's a great construction which limits inputs and improves validation