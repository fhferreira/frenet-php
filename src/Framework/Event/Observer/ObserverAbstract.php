<?php

declare(strict_types = 1);

namespace Frenet\Framework\Event\Observer;

use Frenet\Framework\Event\EventInterface;

/**
 * Class ObserverAbstract
 *
 * Internalized in 1.2.0 from tiagosampaio/event-observer 1.1.0 (https://github.com/tiagosampaio/event-observer).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Event\Observer
 */
abstract class ObserverAbstract implements ObserverInterface
{
    /**
     * @var string[] the event names this observer runs for
     */
    protected $bindEvents = [];

    /**
     * @inheritdoc
     */
    final public function execute(EventInterface $event)
    {
        if (!$this->canExecute($event)) {
            return;
        }

        $this->process($event);
    }

    /**
     * @param EventInterface $event
     *
     * @return void
     */
    abstract protected function process(EventInterface $event);

    /**
     * @param EventInterface $event
     *
     * @return bool
     */
    protected function canExecute(EventInterface $event)
    {
        if (!$this->bind($event->getEventName())) {
            return false;
        }

        return true;
    }

    /**
     * @param string|null $eventName
     *
     * @return bool
     */
    private function bind($eventName)
    {
        return (bool) in_array($eventName, $this->bindEvents);
    }
}
