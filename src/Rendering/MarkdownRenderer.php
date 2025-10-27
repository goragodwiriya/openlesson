<?php

namespace App\Rendering;

use App\Support\Str;
use ParsedownExtra;

class MarkdownRenderer
{
    /** @var ParsedownExtra */
    private $parser;

    public function __construct()
    {
        $this->parser = new ParsedownExtra();
        $this->parser->setBreaksEnabled(true);
        $this->parser->setUrlsLinked(true);
    }

    /**
     * @param string $markdown
     * @return array
     */
    public function render($markdown)
    {
        $html = $this->parser->text($markdown);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $previousLibxml = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxml);

        $xpath = new \DOMXPath($dom);
        $headings = [];
        $title = '';

        foreach ($xpath->query('//h1 | //h2 | //h3 | //h4') as $heading) {
            /** @var \DOMElement $heading */
            $text = trim($heading->textContent);
            if ($text === '') {
                continue;
            }
            $id = $heading->getAttribute('id') ?: Str::slug($text);
            $heading->setAttribute('id', $id);
            $level = (int) substr($heading->tagName, 1);
            if ($level === 1 && $title === '') {
                $title = $text;
            }
            $headings[] = [
                'level' => $level,
                'text' => $text,
                'id' => $id
            ];
        }

        if ($title === '') {
            $title = isset($headings[0]['text']) ? $headings[0]['text'] : 'Documentation';
        }

        $description = '';
        foreach ($xpath->query('//p') as $paragraph) {
            /** @var \DOMElement $paragraph */
            $description = trim($paragraph->textContent);
            if ($description !== '') {
                break;
            }
        }

        $description = Str::limit($description ?: $title);

        return [
            'html' => $dom->saveHTML(),
            'title' => $title,
            'headings' => $headings,
            'description' => $description
        ];
    }
}
