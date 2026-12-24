<?php

declare(strict_types=1);

namespace Cdn77\Functions\Tests;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

use function array_is_list;
use function Cdn77\Functions\assert_return;
use function is_int;
use function is_numeric;
use function PHPStan\Testing\assertType;

#[CoversFunction('Cdn77\Functions\assert_return')]
final class AssertTest extends TestCase
{
    #[TestWith([42])]
    public function testAssertReturn(mixed $value): void
    {
        self::assertSame(42, assert_return($value, is_int(...)));
    }

    public function phpstanType(mixed $value): void
    {
        $return = assert_return($value, is_int(...));

        assertType('int', $value);
        assertType('int', $return);
    }

    /** @param array<int, array<string, mixed>> $rows */
    public function phpstanListElementType(array $rows): void
    {
        assertType('list<array<string, mixed>>', assert_return($rows, array_is_list(...)));
    }

    public function phpstanNumericString(string $value): void
    {
        assertType('numeric-string', assert_return($value, is_numeric(...)));
    }
}
