<?php

declare(strict_types = 1);

namespace Frenet\Framework\Data;

/**
 * Interface DataObjectInterface
 *
 * Internalized in 1.2.0 from tiagosampaio/data-object 1.1.1 (https://github.com/tiagosampaio/data-object).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Data
 */
interface DataObjectInterface
{
    /**
     * @param string|null $key
     *
     * @return mixed
     */
    public function getData($key = null);

    /**
     * @param string $key
     *
     * @return bool
     */
    public function hasData($key);

    /**
     * @param string|array $key
     * @param mixed        $value
     *
     * @return $this
     */
    public function setData($key, $value = null);

    /**
     * @param string|array|null $key
     *
     * @return $this
     */
    public function unsetData($key = null);

    /**
     * @param array $data
     *
     * @return $this
     */
    public function addData(array $data = []);

    /**
     * @return $this
     */
    public function resetData();

    /**
     * @return array
     */
    public function debug();

    /**
     * @param array $fields
     *
     * @return array
     */
    public function export(array $fields = []);

    /**
     * @return bool
     */
    public function isEmpty();
}
