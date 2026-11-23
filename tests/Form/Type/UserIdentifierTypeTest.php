<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form\Type;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Form\Type\UserIdentifierType;
use Siganushka\UserBundle\Identifier\EmailIdentifierType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class UserIdentifierTypeTest extends TestCase
{
    public function testGetParent(): void
    {
        $type = new UserIdentifierType(new EmailIdentifierType());

        static::assertSame(EmailIdentifierType::class, $type->getParent());
    }

    public function testDefaultOptions(): void
    {
        $resolver = new OptionsResolver();
        (new UserIdentifierType(new EmailIdentifierType()))->configureOptions($resolver);

        $options = $resolver->resolve();

        static::assertSame('Identifier', $options['label']);
        static::assertSame('SiganushkaUserBundle', $options['translation_domain']);
    }
}
