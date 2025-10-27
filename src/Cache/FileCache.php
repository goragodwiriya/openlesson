<?php

namespace App\Cache;

use App\Config;

/**
 * Simple file-based cache implementation for the App namespace.
 * Compatible with the limited API used in this project (remember, get, set, has, etc.).
 */
class FileCache
{
    /** @var string */
    private $cacheDir;

    /**
     * @param string|null $path
     */
    public function __construct($path = null)
    {
        $this->cacheDir = rtrim($path !== null ? $path : Config::cachePath(), '/\\').DIRECTORY_SEPARATOR;

        if (!is_dir($this->cacheDir)) {
            @mkdir($this->cacheDir, 0775, true);
        }

        if (!is_writable($this->cacheDir)) {
            // Try to set writable permissions; if it still fails, throw an exception
            @chmod($this->cacheDir, 0775);
            if (!is_writable($this->cacheDir)) {
                throw new \RuntimeException("Cache directory {$this->cacheDir} is not writable.");
            }
        }
    }

    /**
     * @param string $key
     * @param callable $callback
     * @param int|null $ttl
     * @return mixed
     */
    public function remember($key, callable $callback, $ttl = null)
    {
        if ($this->has($key)) {
            return $this->get($key);
        }

        $value = $callback();
        $this->set($key, $value, $ttl);

        return $value;
    }

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        if (!$this->has($key)) {
            return $default;
        }

        $filename = $this->getFilename($key);
        $data = @file_get_contents($filename);
        if ($data === false) {
            return $default;
        }

        $cacheData = @unserialize($data);
        if (!is_array($cacheData) || !array_key_exists('value', $cacheData)) {
            return $default;
        }

        return $cacheData['value'];
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param int|null $ttl
     * @return bool
     */
    public function set($key, $value, $ttl = null)
    {
        $filename = $this->getFilename($key);
        $expiration = ($ttl === null) ? null : time() + $ttl;
        $cacheData = [
            'key' => $key,
            'value' => $value,
            'expiration' => $expiration
        ];

        $data = serialize($cacheData);

        return file_put_contents($filename, $data) !== false;
    }

    /**
     * @param string $key
     * @return bool
     */
    public function has($key)
    {
        $filename = $this->getFilename($key);
        if (!file_exists($filename)) {
            return false;
        }

        $data = @file_get_contents($filename);
        if ($data === false) {
            return false;
        }

        $cacheData = @unserialize($data);
        if (!is_array($cacheData)) {
            return false;
        }

        if (isset($cacheData['expiration']) && $cacheData['expiration'] !== null && $cacheData['expiration'] < time()) {
            $this->delete($key);
            return false;
        }

        return true;
    }

    /**
     * @param string $key
     * @return bool
     */
    public function delete($key)
    {
        $filename = $this->getFilename($key);
        if (file_exists($filename)) {
            return @unlink($filename);
        }

        return false;
    }

    /**
     * @return bool
     */
    public function clear()
    {
        $files = glob($this->cacheDir.'*.cache');
        if ($files === false) {
            return false;
        }

        foreach ($files as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        return true;
    }

    /**
     * @param array $keys
     * @param mixed $default
     * @return array
     */
    public function getMultiple(array $keys, $default = null)
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
        }

        return $result;
    }

    /**
     * @param array $values
     * @param int|null $ttl
     * @return bool
     */
    public function setMultiple(array $values, $ttl = null)
    {
        $success = true;
        foreach ($values as $key => $value) {
            $success = $this->set($key, $value, $ttl) && $success;
        }

        return $success;
    }

    /**
     * @param array $keys
     * @return bool
     */
    public function deleteMultiple(array $keys)
    {
        $success = true;
        foreach ($keys as $key) {
            $success = $this->delete($key) && $success;
        }

        return $success;
    }

    /**
     * @param string $key
     * @return string
     */
    private function getFilename($key)
    {
        $hash = md5($key);
        return $this->cacheDir.$hash.'.cache';
    }
}
