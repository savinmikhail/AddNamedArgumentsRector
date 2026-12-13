<?php

declare(strict_types=1);

namespace SavinMikhail\Tests\AddNamedArgumentsRector\CustomStrategy;

use Rector\Testing\PHPUnit\AbstractRectorTestCase;
use SavinMikhail\AddNamedArgumentsRector\AddNamedArgumentsRector;

final class AddNamedArgumentsRectorTest extends AbstractRectorTestCase
{
    public function testLeavesFirstClassCallableUnchanged(): void
    {
        $this->doTestFile(__DIR__ . '/Fixture/first_class_callable.php.inc');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/rector.php';
    }

    protected function getRectorClass(): string
    {
        return AddNamedArgumentsRector::class;
    }
}
