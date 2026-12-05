<?php

declare(strict_types = 1);

namespace Frenet\Framework\Event;

use Frenet\Framework\Event\Observer\ObserverInterface;

/**
 * Class EventDispatcher
 *
 * Internalized in 1.2.0 from tiagosampaio/event-observer 1.1.0 (https://github.com/tiagosampaio/event-observer).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Event
 */
class EventDispatcher implements EventDispatcherInterface
{
    /**
     * @var ObserverInterface[]
     */
    private $observers = [];

    /**
     * @var EventFactory
     */
    private $eventFactory;

    public function __construct()
    {
        $this->eventFactory = new EventFactory();
    }

    /**
     * @inheritdoc
     */
    public function dispatch($eventName, array $eventData = [])
    {
        foreach ($this->observers as $observer) {
            $event = $this->eventFactory->create();
            $event->setEvent($eventName, (array) $eventData);
            $observer->execute($event);
        }
    }

    /**
     * @inheritdoc
     */
    public function addObserver(ObserverInterface $observer)
    {
        $this->observers[] = $observer;

        return $this;
    }
}
