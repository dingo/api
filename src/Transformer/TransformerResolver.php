<?php

namespace Dingo\Api\Transformer;

use ReflectionClass;

class TransformerResolver
{
    /**
     * Resolve the transformer declared on a class.
     *
     * @param string|object $class
     * @return string|null
     */
    public function resolve($class): ?string
    {
        $reflection = new ReflectionClass($class);

        do {
            $attributes = $reflection->getAttributes(TransformedBy::class);

            if (! empty($attributes)) {
                return $attributes[0]->newInstance()->transformerClass;
            }

            $reflection = $reflection->getParentClass();
        } while ($reflection !== false);

        return null;
    }
}