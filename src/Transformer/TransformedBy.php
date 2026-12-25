<?php

namespace Dingo\Api\Transformer;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class TransformedBy
{
    public function __construct(
        public string $transformerClass
    ) {
    }
}