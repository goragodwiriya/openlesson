<?php

namespace App\Docs;

class Document
{
    /** @var string */
    public $language;

    /** @var string */
    public $slug;

    /** @var string */
    public $title;

    /** @var string */
    public $path;

    /** @var string */
    public $content;

    /** @var array */
    public $headings;

    /** @var string */
    public $description;

    /** @var \DateTimeImmutable */
    public $updatedAt;

    /**
     * @param string $language
     * @param string $slug
     * @param string $title
     * @param string $path
     * @param string $content
     * @param array $headings
     * @param string $description
     * @param \DateTimeImmutable $updatedAt
     */
    public function __construct(
        string $language,
        string $slug,
        string $title,
        string $path,
        string $content,
        array $headings,
        string $description,
        \DateTimeImmutable $updatedAt
    ) {
        $this->language = $language;
        $this->slug = $slug;
        $this->title = $title;
        $this->path = $path;
        $this->content = $content;
        $this->headings = $headings;
        $this->description = $description;
        $this->updatedAt = $updatedAt;
    }

    /**
     * Recreate an instance from var_export() output (used by FileCache).
     *
     * @param array $properties
     * @return self
     */
    public static function __set_state(array $properties): self
    {
        return new self(
            $properties['language'],
            $properties['slug'],
            $properties['title'],
            $properties['path'],
            $properties['content'],
            $properties['headings'] ?? [],
            $properties['description'] ?? '',
            $properties['updatedAt'] ?? new \DateTimeImmutable()
        );
    }
}
