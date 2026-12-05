<?php

declare(strict_types = 1);

namespace Frenet\Framework\Data;

/**
 * Class DataObject
 *
 * Internalized in 1.2.0 from tiagosampaio/data-object 1.1.1 (https://github.com/tiagosampaio/data-object).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 * It is no longer maintained and its ArrayAccess methods raised PHP 8.1+ deprecations: here they carry
 * #[\ReturnTypeWillChange] (a comment before PHP 8), so behaviour and return values stay the same.
 *
 * @package Frenet\Framework\Data
 */
class DataObject implements DataObjectInterface, \ArrayAccess
{
    /**
     * @var array
     */
    protected $data = [];

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * get<Key>(), set<Key>($value), uns<Key>() and has<Key>() on the snake_case key.
     *
     * @param string $method
     * @param array  $args
     *
     * @return mixed
     *
     * @throws DataObjectException
     */
    public function __call($method, $args)
    {
        $key = $this->underscore(substr($method, 3));

        switch (substr($method, 0, 3)) {
            case 'get':
                return $this->getData($key);
            case 'set':
                $value = isset($args[0]) ? $args[0] : null;
                return $this->setData($key, $value);
            case 'uns':
                return $this->unsetData($key);
            case 'has':
                return $this->hasData($key);
        }

        $class = get_class($this);
        throw new DataObjectException("The method {$method} does not exist in the class {$class}.");
    }

    /**
     * @inheritdoc
     */
    public function getData($key = null)
    {
        if (null === $key) {
            return $this->data;
        }

        if (is_array($key)) {
            return $this->data;
        }

        if (!isset($this->data[$key])) {
            return null;
        }

        return $this->data[$key];
    }

    /**
     * @inheritdoc
     */
    public function setData($key, $value = null)
    {
        if (is_array($key)) {
            $this->data = (array) $key;
        }

        if (!is_array($key)) {
            $this->data[$key] = $value;
        }

        return $this;
    }

    /**
     * @inheritdoc
     */
    public function unsetData($key = null)
    {
        if (null === $key) {
            $this->setData([]);
        }

        if (is_string($key)) {
            if (isset($this->data[$key]) || array_key_exists($key, $this->data)) {
                unset($this->data[$key]);
            }
        }

        if (is_array($key)) {
            foreach ($key as $element) {
                $this->unsetData($element);
            }
        }

        return $this;
    }

    /**
     * @inheritdoc
     */
    public function addData(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (empty($key) || empty($value)) {
                continue;
            }

            $this->data[$key] = $value;
        }

        return $this;
    }

    /**
     * @inheritdoc
     */
    public function hasData($key)
    {
        return (bool) isset($this->data[$key]);
    }

    /**
     * @inheritdoc
     */
    public function isEmpty()
    {
        return empty($this->data);
    }

    /**
     * @inheritdoc
     */
    public function resetData()
    {
        $this->data = [];
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function debug()
    {
        return (array) $this->data;
    }

    /**
     * @inheritdoc
     */
    public function export(array $keys = [])
    {
        if (empty($keys)) {
            return (array) $this->data;
        }

        $result = [];

        foreach ($keys as $key) {
            $result[$key] = $this->getData($key);
        }

        return (array) $result;
    }

    /**
     * @param mixed $offset
     * @param mixed $value
     *
     * @return $this
     */
    #[\ReturnTypeWillChange]
    public function offsetSet($offset, $value)
    {
        return $this->setData($offset, $value);
    }

    /**
     * @param mixed $offset
     *
     * @return bool
     */
    #[\ReturnTypeWillChange]
    public function offsetExists($offset)
    {
        return $this->hasData($offset);
    }

    /**
     * @param mixed $offset
     *
     * @return $this
     */
    #[\ReturnTypeWillChange]
    public function offsetUnset($offset)
    {
        return $this->unsetData($offset);
    }

    /**
     * @param mixed $offset
     *
     * @return mixed
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return $this->getData($offset);
    }

    /**
     * @param string $name
     *
     * @return string
     */
    private function underscore($name)
    {
        $result = preg_replace('/([A-Z]|[0-9]+)/', "_$1", $name);
        $result = trim($result, '_');
        $result = strtolower($result);

        return $result;
    }
}
