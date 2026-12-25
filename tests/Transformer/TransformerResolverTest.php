<?php

namespace Dingo\Api\Tests\Transformer;

use Dingo\Api\Transformer\TransformedBy;
use Dingo\Api\Transformer\TransformerResolver;
use PHPUnit\Framework\TestCase;

#[TransformedBy(UserTransformerStub::class)]
class UserWithTransformerStub
{
}

class ChildUserWithTransformerStub extends UserWithTransformerStub
{
}

class UserWithoutTransformerStub
{
}

class TransformerResolverTest extends TestCase
{
    public function testResolvesTransformerFromAttribute(): void
    {
        $resolver = new TransformerResolver();

        $this->assertSame(
            UserTransformerStub::class,
            $resolver->resolve(UserWithTransformerStub::class)
        );
    }

    public function testResolvesTransformerFromParentClass(): void
    {
        $resolver = new TransformerResolver();

        $this->assertSame(
            UserTransformerStub::class,
            $resolver->resolve(ChildUserWithTransformerStub::class)
        );
    }

    public function testReturnsNullWhenAttributeIsMissing(): void
    {
        $resolver = new TransformerResolver();

        $this->assertNull(
            $resolver->resolve(UserWithoutTransformerStub::class)
        );
    }
}