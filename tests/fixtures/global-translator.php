<?php

if (!function_exists('_')) {
    function _(string $message): string
    {
        return 'Global: ' . $message;
    }
}
