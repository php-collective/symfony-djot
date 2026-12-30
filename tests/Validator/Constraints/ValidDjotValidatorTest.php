<?php

declare(strict_types=1);

namespace PhpCollective\SymfonyDjot\Tests\Validator\Constraints;

use PhpCollective\SymfonyDjot\Validator\Constraints\ValidDjot;
use PhpCollective\SymfonyDjot\Validator\Constraints\ValidDjotValidator;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * @extends \Symfony\Component\Validator\Test\ConstraintValidatorTestCase<\PhpCollective\SymfonyDjot\Validator\Constraints\ValidDjotValidator>
 */
class ValidDjotValidatorTest extends ConstraintValidatorTestCase
{
    protected function createValidator(): ValidDjotValidator
    {
        return new ValidDjotValidator();
    }

    public function testValidDjot(): void
    {
        $constraint = new ValidDjot();
        $this->validator->validate('Hello *world*!', $constraint);

        $this->assertNoViolation();
    }

    public function testNullValue(): void
    {
        $constraint = new ValidDjot();
        $this->validator->validate(null, $constraint);

        $this->assertNoViolation();
    }

    public function testEmptyValue(): void
    {
        $constraint = new ValidDjot();
        $this->validator->validate('', $constraint);

        $this->assertNoViolation();
    }

    public function testComplexValidDjot(): void
    {
        $djot = <<<DJOT
# Heading

A paragraph with *strong* and _emphasis_.

- List item 1
- List item 2

> A blockquote
DJOT;

        $constraint = new ValidDjot();
        $this->validator->validate($djot, $constraint);

        $this->assertNoViolation();
    }

    public function testStrictReportsWarnings(): void
    {
        $constraint = new ValidDjot(strict: true);
        $this->validator->validate('[text][missing]', $constraint);

        $this->buildViolation($constraint->message)
            ->setParameter('{{ error }}', "Undefined reference 'missing'")
            ->assertRaised();
    }
}
