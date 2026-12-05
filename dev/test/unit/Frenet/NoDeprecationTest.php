<?php

declare(strict_types = 1);

namespace FrenetTest;

use PHPUnit\Framework\Attributes\Test;

/**
 * Nothing the SDK loads or runs raises a deprecation, a notice or a warning on this PHP (8.4 in CI): php-di 6's
 * implicitly nullable parameters and tiagosampaio/data-object's ArrayAccess return types did. The check runs in a PHP
 * process of its own (scripts/no-deprecation.php), whose error handler is set before the autoloader, because PHPUnit's
 * own handler starts after vendor/autoload.php was compiled.
 */
class NoDeprecationTest extends \PHPUnit\Framework\TestCase
{
    #[Test]
    public function everyClassAndARealQuoteRaiseNoDeprecation()
    {
        $script = dirname(__DIR__) . '/scripts/no-deprecation.php';
        $command = [PHP_BINARY, '-d', 'error_reporting=-1', '-d', 'display_errors=stderr', '-d', 'log_errors=0', $script];
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        $this->assertIsResource($process);
        $out = stream_get_contents($pipes[1]);
        $err = stream_get_contents($pipes[2]);
        $code = proc_close($process);

        $this->assertSame(0, $code, $out . $err);
        $this->assertSame('', $err);
        $result = json_decode((string) $out, true);
        $this->assertIsArray($result, (string) $out);

        $this->assertGreaterThan(80, $result['loaded'], 'every class of src/ loaded');
        $this->assertSame([['03220', 25.5]], $result['services']);
        $this->assertSame(1, $result['requests']);
        $this->assertSame('/shipping/quote', $result['path']);
        $this->assertTrue($result['dispatched'], 'the answer reached RequestResultLogger through EventDispatcher::dispatch()');
        $this->assertFalse($result['token_logged'], 'the logger drops the token');
        $this->assertFalse($result['tiagosampaio'], 'tiagosampaio/data-object and event-observer are internalized');
    }
}
