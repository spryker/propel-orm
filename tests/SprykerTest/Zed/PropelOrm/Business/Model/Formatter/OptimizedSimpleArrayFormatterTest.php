<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\PropelOrm\Business\Model\Formatter;

use Codeception\Stub;
use Codeception\Test\Unit;
use Spryker\Zed\PropelOrm\Business\Model\Formatter\OptimizedSimpleArrayFormatter;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group PropelOrm
 * @group Business
 * @group Model
 * @group Formatter
 * @group OptimizedSimpleArrayFormatterTest
 * Add your own group annotations below this line
 */
class OptimizedSimpleArrayFormatterTest extends Unit
{
    public function testGetStructuredArrayFromRowReturnsColumnValueForSingleColumnSelect(): void
    {
        // Arrange
        $formatter = Stub::make(OptimizedSimpleArrayFormatter::class, [
            'preparedAsColumns' => [],
        ]);

        // Act
        $result = $formatter->getStructuredArrayFromRow([42]);

        // Assert
        $this->assertSame(42, $result);
    }

    public function testGetStructuredArrayFromRowReturnsNullColumnValueForSingleColumnSelect(): void
    {
        // Arrange
        $formatter = Stub::make(OptimizedSimpleArrayFormatter::class, [
            'preparedAsColumns' => [],
        ]);

        // Act
        $result = $formatter->getStructuredArrayFromRow([null]);

        // Assert
        $this->assertNull($result);
    }

    public function testGetStructuredArrayFromRowReturnsAssociativeArrayForMultipleColumnSelect(): void
    {
        // Arrange
        $formatter = Stub::make(OptimizedSimpleArrayFormatter::class, [
            'preparedAsColumns' => ['spy_table.id', 'spy_table.name'],
        ]);

        // Act
        $result = $formatter->getStructuredArrayFromRow([42, 'name']);

        // Assert
        $this->assertSame(['spy_table.id' => 42, 'spy_table.name' => 'name'], $result);
    }
}
