<?php

declare(strict_types = 1);

namespace Frenet\Framework\Event;

use Frenet\Framework\Data\DataObject;

/**
 * Class Event
 *
 * Internalized in 1.2.0 from tiagosampaio/event-observer 1.1.0 (https://github.com/tiagosampaio/event-observer).
 * Copyright (c) 2018 Tiago Sampaio. Released under the MIT License, the same as this package (LICENSE).
 *
 * @package Frenet\Framework\Event
 */
class Event extends DataObject implements EventInterface
{
    /**
     * @var string|null
     */
    private $name = null;

    /**
     * @inheritdoc
     */
    public function getEventName()
    {
        return $this->name;
    }

    /**
     * @inheritdoc
     */
    public function setEvent($name, array $eventData = [])
    {
        $this->name = $name;
        $this->setData($eventData);

        return $this;
    }
}
