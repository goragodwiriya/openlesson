<?php

namespace App\Support;

class View
{
    /** @var string */
    private $basePath;

    /**
     * @param string $basePath
     */
    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
    }

    /**
     * @param string $template
     * @param array $data
     */
    public function render(string $template, array $data = []): string
    {
        $path = rtrim($this->basePath, '/').'/'.$template.'.php';
        if (!is_file($path)) {
            throw new \RuntimeException("View template {$template} not found");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $path;

        return ob_get_clean();
    }
}
