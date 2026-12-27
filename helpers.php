<?php
/** Escape a value for HTML output (stored and reflected XSS protection). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Read a non-negative integer from $_GET, falling back to $default. */
function query_int(string $key, int $default = 1, int $min = 1): int
{
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);
    return ($value !== false && $value !== null) ? max($min, (int) $value) : $default;
}
?>
