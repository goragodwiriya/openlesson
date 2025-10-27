<?php

namespace App\Http;

class Response
{
    /** @var string */
    private $content;

    /** @var int */
    private $status;

    /** @var array */
    private $headers;

    /**
     * @param string $content
     * @param int $status
     * @param array $headers
     */
    public function __construct($content, $status = 200, array $headers = [])
    {
        $this->content = $content;
        $this->status = $status;
        $this->headers = $headers;
    }

    public function send()
    {
        http_response_code($this->status);
        foreach ($this->headers as $header => $value) {
            header($header.': '.$value, true, $this->status);
        }
        echo $this->content;
    }

    /**
     * @return string
     */
    public function content()
    {
        return $this->content;
    }

    /**
     * @param string $content
     * @param int $status
     * @param array $headers
     * @return self
     */
    public static function html($content, $status = 200, array $headers = [])
    {
        $headers = array_merge(['Content-Type' => 'text/html; charset=UTF-8'], $headers);

        return new self($content, $status, $headers);
    }

    /**
     * @param string $content
     * @return self
     */
    public static function notFound($content = 'Not Found')
    {
        return new self($content, 404, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    /**
     * @param string $content
     * @param int $status
     * @param array $headers
     * @return self
     */
    public static function xml($content, $status = 200, array $headers = [])
    {
        $headers = array_merge(['Content-Type' => 'application/xml; charset=UTF-8'], $headers);

        return new self($content, $status, $headers);
    }
}
