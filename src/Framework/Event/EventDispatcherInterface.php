<?php

declare(strict_types = 1);

namespace Frenet\Framework\Event;

use Frenet\Framework\Event\Observer\ObserverInterface;

/**
 * Interface EventDispatcherInterface
 *
 * Internalized in 1.2.0 from tiagosampaio/event-observer 1.1.0 (https://github.com/tiagosampaio/event-observer).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Event
 */
interface EventDispatcherInterface
{
    /**
     * @param string $eventName
     * @param array  $eventData
     *
     * @return void
     */
    public function dispatch($eventName, array $eventData = []);

    /**
     * @param ObserverInterface $observer
     *
     * @return $this
     */
    public function addObserver(ObserverInterface $observer);
}
