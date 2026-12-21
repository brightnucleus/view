<?php

declare(strict_types=1);

namespace BrightNucleus\View\Support;

/** @internal */
final class Message
{
    public static function gettext(string $message, string $namespace): string
    {
        // Check the original caller's namespace even if a global translator ran earlier.
        $translator = $namespace . '\_';
        if (function_exists($translator)) {
            return $translator($message);
        }

        return function_exists('_') ? \_($message) : $message;
    }
}
