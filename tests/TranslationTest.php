<?php

declare(strict_types=1);

namespace BrightNucleus\View\Tests;

/** @coversNothing */
final class TranslationTest extends TestCase
{
    public function testMessagesWithMissingAndLateTranslators(): void
    {
        // Isolate the disabled PHP alias and the functions registered by the application.
        $process = proc_open(
            [PHP_BINARY, '-d', 'disable_functions=_', __DIR__ . '/fixtures/messages.php'],
            [1 => ['pipe', 'w']],
            $pipes
        );
        self::assertIsResource($process);
        $messages = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        self::assertSame(0, proc_close($process), $messages);
        self::assertSame([
            'The View URI "missing.php" is not accessible or readable.',
            'Could not load the View URI "throw.php". Reason: "template failed".',
            'Could not instantiate view "i:1;".',
            'Could not instantiate Findable "i:1;".',
            'Invalid behavior "title" for adding to the context of view "page.php".',
            'Global: The View URI "missing.php" is not accessible or readable.',
            'Engine: The View URI "missing.php" is not accessible or readable.',
        ], explode("\n", rtrim($messages, "\n")));
    }
}
