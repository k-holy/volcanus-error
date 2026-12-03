<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */

namespace Volcanus\Error\Test;

use PHPUnit\Framework\TestCase;
use Volcanus\Error\StackTraceIterator;
use Volcanus\Error\Trace;
use Volcanus\Error\TraceFormatter;

/**
 * Test for StackTraceIterator
 *
 * @author k.holy74@gmail.com
 */
class StackTraceIteratorTest extends TestCase
{

    public function testIterate()
    {
        $iterator = new StackTraceIterator(new TraceFormatter());
        $iterator->initialize([
            ['file' => '/path/to/a.php', 'line' => 1, 'function' => 'foo'],
            ['file' => '/path/to/b.php', 'line' => 2, 'function' => 'bar'],
        ]);
        $this->assertCount(2, $iterator);
        $functions = [];
        foreach ($iterator as $index => $trace) {
            $this->assertInstanceOf(Trace::class, $trace);
            $functions[$index] = $trace->function;
        }
        $this->assertEquals(['foo', 'bar'], $functions);
    }

    public function testCountAndIterateWithoutStackTrace()
    {
        $iterator = new StackTraceIterator(new TraceFormatter());
        $this->assertCount(0, $iterator);
        $iterator->initialize([]);
        $this->assertCount(0, $iterator);
        foreach ($iterator as $trace) {
            $this->fail('An empty stack trace must not be iterated.');
        }
    }

}
