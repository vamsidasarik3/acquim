<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * AcquiMerge Global UI Formatting Helper
 * - Currency formatting (Indian grouping for INR, symbol support for USD/EUR/GBP/etc.)
 * - Human-readable date/time formatting in IST (Asia/Kolkata)
 * - Relative time helper with exact IST timestamp tooltip support
 */

if (!function_exists('am_currency_symbol')) {
    function am_currency_symbol($currency = 'INR')
    {
        $code = strtoupper(trim((string)$currency));
        $map = array(
            'INR' => '₹',
            'RS'  => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'AED' => 'AED ',
            'SGD' => 'S$',
            'AUD' => 'A$',
            'CAD' => 'C$',
        );
        if ($code === '' || isset($map[$code])) {
            return $map[$code === '' ? 'INR' : $code];
        }
        return $code . ' ';
    }
}

if (!function_exists('am_format_indian_number')) {
    function am_format_indian_number($number_str, $decimals = 2)
    {
        $neg = false;
        $num = trim((string)$number_str);
        if ($num !== '' && $num[0] === '-') {
            $neg = true;
            $num = substr($num, 1);
        }
        $parts = explode('.', $num);
        $intPart = preg_replace('/\D/', '', $parts[0] ?? '0');
        if ($intPart === '') {
            $intPart = '0';
        }
        $intPart = ltrim($intPart, '0');
        if ($intPart === '') {
            $intPart = '0';
        }
        $fracPart = isset($parts[1]) ? substr(str_pad(preg_replace('/\D/', '', $parts[1]), $decimals, '0'), 0, $decimals) : str_repeat('0', $decimals);

        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $rest = substr($intPart, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $formatted = $rest . ',' . $lastThree;
        } else {
            $formatted = $intPart;
        }

        if ($decimals > 0) {
            $formatted .= '.' . $fracPart;
        }
        return ($neg ? '-' : '') . $formatted;
    }
}

if (!function_exists('am_format_currency')) {
    function am_format_currency($amount, $currency = 'INR', $decimals = 2)
    {
        $code = strtoupper(trim((string)$currency));
        if ($code === '' || $code === 'RS' || $code === 'RS/-') {
            $code = 'INR';
        }
        $symbol = am_currency_symbol($code);

        if ($amount === null || $amount === '' || !is_numeric($amount)) {
            $zero = number_format(0, $decimals, '.', ',');
            return $symbol . $zero;
        }

        $num = (float)$amount;
        $neg = ($num < 0);
        $absStr = number_format(abs($num), $decimals, '.', '');

        if ($code === 'INR') {
            $formatted = am_format_indian_number($absStr, $decimals);
        } else {
            $formatted = number_format(abs($num), $decimals, '.', ',');
        }

        return ($neg ? '-' : '') . $symbol . $formatted;
    }
}

if (!function_exists('am_to_ist_datetime')) {
    function am_to_ist_datetime($value, $source_tz = 'UTC')
    {
        $raw = trim((string)$value);
        if ($raw === '' || $raw === '0000-00-00' || $raw === '0000-00-00 00:00:00') {
            return null;
        }
        try {
            $isDateOnly = (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw);
            $tz = $isDateOnly ? new DateTimeZone('Asia/Kolkata') : new DateTimeZone($source_tz);
            $dt = new DateTime($raw, $tz);
            $dt->setTimezone(new DateTimeZone('Asia/Kolkata'));
            return $dt;
        } catch (Exception $e) {
            return null;
        }
    }
}

if (!function_exists('am_format_date')) {
    function am_format_date($value, $source_tz = 'UTC')
    {
        $dt = am_to_ist_datetime($value, $source_tz);
        if ($dt === null) {
            return '—';
        }
        return $dt->format('j M Y');
    }
}

if (!function_exists('am_format_datetime')) {
    function am_format_datetime($value, $source_tz = 'UTC', $with_tz = true)
    {
        $dt = am_to_ist_datetime($value, $source_tz);
        if ($dt === null) {
            return '—';
        }
        return $dt->format('j M Y, g:i A') . ($with_tz ? ' IST' : '');
    }
}

if (!function_exists('am_relative_time')) {
    function am_relative_time($value, $source_tz = 'UTC')
    {
        $dt = am_to_ist_datetime($value, $source_tz);
        if ($dt === null) {
            return '—';
        }
        $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $diff = $now->getTimestamp() - $dt->getTimestamp();
        if ($diff < 0) {
            return $dt->format('j M Y, g:i A');
        }
        if ($diff < 60) {
            return 'Just now';
        }
        if ($diff < 3600) {
            $m = (int)floor($diff / 60);
            return $m === 1 ? '1 minute ago' : $m . ' minutes ago';
        }
        if ($diff < 86400) {
            $h = (int)floor($diff / 3600);
            return $h === 1 ? '1 hour ago' : $h . ' hours ago';
        }
        if ($diff < 172800) {
            return 'Yesterday';
        }
        if ($diff < 604800) {
            $d = (int)floor($diff / 86400);
            return $d . ' days ago';
        }
        if ($diff < 2592000) {
            $w = (int)floor($diff / 604800);
            return $w === 1 ? '1 week ago' : $w . ' weeks ago';
        }
        return $dt->format('j M Y');
    }
}
