<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(float $amount, string $currency = 'EUR'): string
{
    // Simple formatting for UI only.
    return number_format($amount, 2, ',', ' ') . ' ' . $currency;
}

function redirect(string $route): void
{
    header('Location: ' . 'index.php?r=' . urlencode($route));
    exit;
}

