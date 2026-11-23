<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form\Type;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PasswordStrength;

final class RepeatedPasswordTypeTest extends TestCase
{
    public function testGetParent(): void
    {
        static::assertSame(RepeatedType::class, (new RepeatedPasswordType())->getParent());
    }

    public function testDefaultOptions(): void
    {
        $options = $this->resolve();

        static::assertSame('Password', $options['label']);
        static::assertSame(PasswordType::class, $options['type']);
        static::assertSame(['always_empty' => false], $options['options']);
        static::assertSame('SiganushkaUserBundle', $options['translation_domain']);
        static::assertFalse($options['mapped']);
        static::assertSame(['label' => 'Password', 'hash_property_path' => 'password'], $options['first_options']);
        static::assertSame(['label' => 'Confirm Password'], $options['second_options']);
    }

    public function testDefaultConstraints(): void
    {
        $constraints = $this->resolve()['constraints'];
        static::assertIsArray($constraints);
        static::assertCount(1, $constraints);

        $length = $constraints[0];
        static::assertInstanceOf(Length::class, $length);
        static::assertSame(6, $length->min);
        static::assertSame(32, $length->max);
    }

    public function testPasswordStrengthConstraint(): void
    {
        $constraints = $this->resolve(PasswordStrength::STRENGTH_MEDIUM)['constraints'];
        static::assertIsArray($constraints);
        static::assertCount(1, $constraints);

        $strength = $constraints[0];
        static::assertInstanceOf(PasswordStrength::class, $strength);
        static::assertSame(PasswordStrength::STRENGTH_MEDIUM, $strength->minScore);
    }

    public function testNegativeMinScoreFallsBackToLengthConstraint(): void
    {
        $constraints = $this->resolve(-1)['constraints'];
        static::assertIsArray($constraints);
        static::assertInstanceOf(Length::class, $constraints[0]);
    }

    public function testGivenConstraintIsWrappedAndAppended(): void
    {
        $given = new NotBlank();

        $constraints = $this->resolve(null, ['constraints' => $given])['constraints'];
        static::assertIsArray($constraints);
        static::assertCount(2, $constraints);
        static::assertSame($given, $constraints[0]);
    }

    public function testLabelsFollowCustomLabel(): void
    {
        $options = $this->resolve(null, ['label' => 'Secret']);

        static::assertSame(['label' => 'Secret', 'hash_property_path' => 'password'], $options['first_options']);
        static::assertSame(['label' => 'Confirm Secret'], $options['second_options']);
    }

    /**
     * @param PasswordStrength::STRENGTH_*|-1|null $passwordStrengthMinScore
     * @param array<string, mixed>                 $options
     *
     * @return array<string, mixed>
     */
    private function resolve(?int $passwordStrengthMinScore = null, array $options = []): array
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'constraints' => [],
            'first_options' => [],
            'second_options' => [],
        ]);

        (new RepeatedPasswordType($passwordStrengthMinScore))->configureOptions($resolver);

        return $resolver->resolve($options);
    }
}
