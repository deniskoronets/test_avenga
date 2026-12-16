<?php

namespace TestAvenga;

readonly class Document
{
    /**
     * @param string $content - a plain text document (not base64-encoded)
     */
    public function __construct(
        public string  $id,
        public Tenants $tenantId,
        public string  $content,
        public array   $metadata,
    )
    {}
}