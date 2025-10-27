<?php

namespace App;

class Config
{
    public const SITE_NAME = 'บทเรียนการสร้างเว็บไซต์พื้นฐาน';
    public const LANGUAGE = 'th';

    public static function docsPath(): string
    {
        return dirname(__DIR__).'/docs';
    }

    public static function cachePath(): string
    {
        return dirname(__DIR__).'/storage/cache';
    }

    public static function languageMeta(): array
    {
        return [
            'name' => 'ไทย',
            'label' => 'ภาษาไทย',
            'locale' => 'th_TH',
            'lang' => 'th',
            'dir' => 'ltr',
            'description' => 'เรียนสร้างเว็บไซต์ด้วย HTML, CSS, JavaScript และ PHP ตั้งแต่เริ่มต้นจนสร้างเว็บไซต์ได้จริง'
        ];
    }

    /**
     * @return int
     */
    public static function cacheTtl(): int
    {
        return 3600; // seconds
    }
}
