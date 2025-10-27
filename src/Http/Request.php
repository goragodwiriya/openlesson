<?php

namespace App\Http;

class Request
{
    /** @var string */
    private $path;

    /** @var array */
    private $query;

    /** @var string */
    private $scheme;

    /** @var string */
    private $host;

    /** @var string */
    private $basePath;

    /**
     * @param string $path
     * @param array $query
     * @param string $scheme
     * @param string $host
     * @param string $basePath
     */
    public function __construct($path, array $query = [], $scheme = 'http', $host = 'localhost', $basePath = '')
    {
        $this->path = '/'.ltrim($path, '/');
        $this->query = $query;
        $this->scheme = $scheme;
        $this->host = $host;
        $this->basePath = '/'.ltrim($basePath, '/');
    }

    public static function fromGlobals()
    {
        $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
        $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
        $path = parse_url($uri, PHP_URL_PATH);
        $path = $path !== null ? $path : '/';
        if ($base && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base));
        }
        $path = $path ?: '/';

        $https = isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'off';
        $scheme = (!empty($https) && $https !== 'off') ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : (isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost');

        return new self($path, isset($_GET) ? $_GET : [], $scheme, $host, $base);
    }

    /**
     * @return string
     */
    public function path()
    {
        return $this->path;
    }

    /**
     * @return array
     */
    public function segments()
    {
        $segments = array_values(array_filter(explode('/', trim($this->path, '/'))));
        if (empty($segments)) {
            return [];
        }

        return $segments;
    }

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function query($key, $default = null)
    {
        return isset($this->query[$key]) ? $this->query[$key] : $default;
    }

    /**
     * @param string $key
     * @return bool
     */
    public function hasQuery($key)
    {
        return array_key_exists($key, $this->query);
    }

    /**
     * @return string
     */
    public function scheme()
    {
        return $this->scheme;
    }

    /**
     * @return string
     */
    public function host()
    {
        return $this->host;
    }

    /**
     * @return string
     */
    public function basePath()
    {
        return $this->basePath === '/' ? '' : $this->basePath;
    }

    /**
     * @param string $slug
     * @param array $query
     * @return string
     */
    public function urlFor($slug = '', array $query = [])
    {
        $path = rtrim($this->basePath(), '/');
        if ($slug !== '' && $slug !== 'index') {
            $path .= '/'.trim($slug, '/');
        }
        $path = $path ?: '/';
        $queryString = $query ? ('?'.http_build_query($query)) : '';

        return sprintf('%s://%s%s', $this->scheme(), $this->host(), $path).$queryString;
    }

    /**
     * @return string
     */
    public function fullUrl()
    {
        $queryString = $this->query ? ('?'.http_build_query($this->query)) : '';

        return sprintf('%s://%s%s%s', $this->scheme(), $this->host(), $this->path, $queryString);
    }
}
