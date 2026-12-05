<?php

declare(strict_types = 1);

namespace Frenet\Framework\Event;

/**
 * Interface EventInterface
 *
 * Internalized in 1.2.0 from tiagosampaio/event-observer 1.1.0 (https://github.com/tiagosampaio/event-observer).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Event
 */
interface EventInterface
{
    /**
     * @return string|null
     */
    public function getEventName();

    /**
     * @param string $name
     * @param array  $eventData
     *
     * @return $this
     */
    public function setEvent($name, array $eventData = []);
}
