<?php

namespace App\Docs;

use App\Cache\FileCache;
use App\Config;
use App\Rendering\MarkdownRenderer;
use App\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class DocumentRepository
{
    /** @var FileCache */
    private $cache;

    /** @var MarkdownRenderer */
    private $renderer;

    /**
     * @param FileCache $cache
     * @param MarkdownRenderer $renderer
     */
    public function __construct(FileCache $cache, MarkdownRenderer $renderer)
    {
        $this->cache = $cache;
        $this->renderer = $renderer;
    }

    /**
     * @param string $language
     * @param array $segments
     * @return mixed
     */
    public function getDocument(string $language, array $segments): ?Document
    {
        $language = $this->normalizeLanguage($language);
        $file = $this->resolvePath($language, $segments);
        if ($file === null || !is_file($file)) {
            return null;
        }

        $cacheKey = sprintf('doc_%s_%s_%s', $language, md5($file), filemtime($file));

        return $this->cache->remember($cacheKey, function () use ($file, $language, $segments) {
            $markdown = file_get_contents($file);
            $result = $this->renderer->render($markdown);
            $slug = implode('/', $segments) ?: 'index';

            return new Document(
                $language,
                $slug,
                $result['title'],
                $file,
                $result['html'],
                $result['headings'],
                $result['description'],
                new \DateTimeImmutable('@'.filemtime($file))
            );
        }, Config::cacheTtl());
    }

    /**
     * @param string $language
     * @return mixed
     */
    public function navigation(string $language): array
    {
        $language = $this->normalizeLanguage($language);
        $fingerprint = $this->languageFingerprint($language);
        $cacheKey = sprintf('nav_%s_%s', $language, $fingerprint);

        return $this->cache->remember($cacheKey, function () use ($language) {
            $root = $this->languageRoot($language);
            $tree = $this->buildTree($root, $language);

            return $tree['children'];
        }, Config::cacheTtl());
    }

    /**
     * Find title from navigation by slug.
     *
     * @param string $language
     * @param string $slug
     * @return string|null
     */
    public function getTitleBySlug(string $language, string $slug): ?string
    {
        $nav = $this->navigation($language);
        return $this->searchTitleInNav($nav, $slug);
    }

    /**
     * Recursively search for title in navigation tree.
     *
     * @param array $items
     * @param string $slug
     * @return string|null
     */
    private function searchTitleInNav(array $items, string $slug): ?string
    {
        foreach ($items as $item) {
            if ($item['slug'] === $slug) {
                return $item['title'];
            }
            if (!empty($item['children'])) {
                $result = $this->searchTitleInNav($item['children'], $slug);
                if ($result !== null) {
                    return $result;
                }
            }
        }
        return null;
    }



    /**
     * @param string $language
     * @param array $segments
     */
    private function resolvePath(string $language, array $segments): ?string
    {
        $root = $this->languageRoot($language);
        $segments = array_values(array_filter($segments, function($segment) { return $segment !== ''; }));
        foreach ($segments as $segment) {
            if (strpos($segment, '..') !== false) {
                return null;
            }
        }

        $path = $root.'/'.implode('/', $segments);
        $candidates = [];
        if ($path === $root.'/') {
            $candidates[] = $root.'/index.md';
        } else {
            $candidates[] = $path.'.md';
            $candidates[] = $path.'/index.md';
        }

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return realpath($candidate) ?: $candidate;
            }
        }

        return null;
    }

    /**
     * @param string $language
     */
    private function languageRoot(string $language): string
    {
        return Config::docsPath();
    }

    /**
     * @param string $language
     */
    private function normalizeLanguage(string $language): string
    {
        return Config::LANGUAGE;
    }

    /**
     * @param string $root
     * @param string $language
     * @param string $relative
     * @return mixed
     */
    private function buildTree(string $root, string $language, string $relative = ''): array
    {
        $basename = $relative === '' ? '' : basename($relative);
        $displayTitle = $relative === '' ? $language : $this->extractDisplayTitle($basename);

        $node = [
            'title' => $displayTitle,
            'slug' => $relative,
            'hasIndex' => $relative === '' ? false : is_file($root.'/'.$relative.'/index.md'),
            'children' => []
        ];

        $entries = glob($root.($relative ? '/'.$relative : '').'/*');
        if ($entries === false) {
            return $node;
        }

        $items = [];
        foreach ($entries as $entry) {
            if (is_dir($entry)) {
                $subRelative = ltrim(str_replace($root, '', $entry), '/');
                $child = $this->buildTree($root, $language, $subRelative);
                if ($child['hasIndex'] || !empty($child['children'])) {
                    $basename = basename($entry);
                    $items[] = [
                        'sortKey' => $basename,  // Keep original name with numbers for sorting
                        'isIndex' => false,
                        'data' => $child
                    ];
                }
                continue;
            }

            if (strtolower(pathinfo($entry, PATHINFO_EXTENSION)) !== 'md') {
                continue;
            }

            $slug = ltrim(str_replace($root, '', $entry), '/');
            $slug = preg_replace('/\.md$/', '', $slug);
            $title = $this->extractTitleFromMarkdown($entry);
            $basename = basename($entry, '.md');
            $isIndex = ($basename === 'index' || $slug === 'index');

            $items[] = [
                'sortKey' => $basename,  // Keep original name with numbers for sorting
                'isIndex' => $isIndex,
                'data' => [
                    'title' => $title,
                    'slug' => $slug,
                    'children' => []
                ]
            ];
        }

        // Sort: index.md first, then by original basename (with numbers) for natural ordering
        usort($items, function ($a, $b) {
            if ($a['isIndex']) {
                return -1;
            }
            if ($b['isIndex']) {
                return 1;
            }
            // Use natural sort for proper numeric ordering (1, 2, 10 instead of 1, 10, 2)
            return strnatcasecmp($a['sortKey'], $b['sortKey']);
        });

        // Build children array
        foreach ($items as $item) {
            $node['children'][$item['data']['title']] = $item['data'];
        }

        return $node;
    }

    /**
     * Get sort key by removing leading numbers and dots from filename/dirname.
     * Examples: "1.html" -> "html", "2.lesson" -> "lesson", "index" -> "index"
     *
     * @param string $name
     * @return string
     */
    private function getSortKey(string $name): string
    {
        // Remove leading numbers and dots (e.g., "1.html" -> "html", "2.lesson" -> "lesson")
        return preg_replace('/^[\d\.]+/', '', $name);
    }

    /**
     * Extract display title by removing leading numbers and dots, then humanize.
     * Examples: "1.html" -> "Html", "2.lesson" -> "Lesson"
     *
     * @param string $name
     * @return string
     */
    private function extractDisplayTitle(string $name): string
    {
        $cleanName = $this->getSortKey($name);
        return Str::humanize($cleanName);
    }

    /**
     * Extract title from markdown file's first H1 heading.
     * Returns only the part before ':' or '-' if present, otherwise returns the full title.
     * Falls back to humanized filename if no H1 is found.
     *
     * @param string $filePath
     * @return string
     */
    private function extractTitleFromMarkdown(string $filePath): string
    {
        if (!is_file($filePath)) {
            return Str::humanize(basename($filePath, '.md'));
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            return Str::humanize(basename($filePath, '.md'));
        }

        // Find first H1 heading (# Title)
        if (preg_match('/^#\s+(.+?)$/m', $content, $matches)) {
            $title = trim($matches[1]);

            // Extract only the part before ':' or '-'
            if (preg_match('/^([^:\-]+)[\:\-]/', $title, $parts)) {
                return trim($parts[1]);
            }

            return $title;
        }

        // Fallback to humanized filename
        return Str::humanize(basename($filePath, '.md'));
    }

    /**
     * @param string $root
     */
    private function markdownFiles(string $root): iterable
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if (strtolower($file->getExtension()) === 'md') {
                yield $file;
            }
        }
    }

    /**
     * @param string $language
     */
    private function languageFingerprint(string $language): string
    {
        $root = $this->languageRoot($language);
        $hash = hash_init('sha256');

        foreach ($this->markdownFiles($root) as $file) {
            hash_update($hash, $file->getPathname());
            hash_update($hash, (string) $file->getMTime());
        }

        return hash_final($hash);
    }

    /**
     * @param string $language
     * @param string $path
     */
    private function slugFromFile(string $language, string $path): string
    {
        $root = $this->languageRoot($language);
        $relative = ltrim(str_replace($root, '', $path), '/');

        return preg_replace('/\.md$/', '', $relative);
    }
}
