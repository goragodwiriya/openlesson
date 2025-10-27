<?php

namespace App\Support;

class Str
{
    /**
     * @param string $text
     * @return string
     */
    public static function slug($text)
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        $text = preg_replace('~[^-a-z0-9]+~', '', $text);

        return $text ?: 'section';
    }

    /**
     * @param string $text
     * @param int $limit
     * @return string
     */
    public static function limit($text, $limit = 160)
    {
        $text = trim(strip_tags($text));
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $limit - 1)).'…';
    }

    /**
     * @param string $path
     * @return string
     */
    public static function humanize($path)
    {
        $parts = preg_split('/[-_\/]+/', $path);
        $parts = array_map(function($part) {
            return mb_convert_case(str_replace(['.md', '.php'], '', $part), MB_CASE_TITLE, 'UTF-8');
        }, $parts);

        return implode(' ', array_filter($parts));
    }
}
