<?php

declare(strict_types = 1);

namespace FrenetTest\Framework\Data;

use Frenet\Framework\Data\DataObject;
use Frenet\Framework\Data\DataObjectException;
use Frenet\Framework\Event\EventDispatcher;
use Frenet\Framework\Event\EventInterface;
use Frenet\Framework\Event\Observer\ObserverAbstract;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The data object and the event dispatcher internalized from tiagosampaio/data-object and tiagosampaio/event-observer
 * behave as the packages did: magic accessors on snake_case keys, ArrayAccess, and events reaching the observers bound
 * to their name.
 */
class DataObjectTest extends TestCase
{
    #[Test]
    public function magicAccessorsUseSnakeCaseKeys()
    {
        $object = new DataObject(['first_name' => 'Ana']);

        $this->assertSame('Ana', $object->getFirstName());
        $this->assertSame($object, $object->setShippingPrice2(10.5));
        $this->assertSame(['first_name' => 'Ana', 'shipping_price_2' => 10.5], $object->getData());
        $this->assertTrue($object->hasFirstName());
        $object->unsFirstName();
        $this->assertFalse($object->hasFirstName());
        $this->assertNull($object->getFirstName());

        $this->expectException(DataObjectException::class);
        $object->doSomething();
    }

    #[Test]
    public function arrayAccessReadsAndWritesTheData()
    {
        $object = new DataObject();
        $object['carrier'] = 'Correios';

        $this->assertTrue(isset($object['carrier']));
        $this->assertSame('Correios', $object['carrier']);
        unset($object['carrier']);
        $this->assertFalse(isset($object['carrier']));
        $this->assertTrue($object->isEmpty());
        $this->assertSame(['a' => 1, 'b' => null], $object->addData(['a' => 1, 'c' => 0])->export(['a', 'b']));
    }

    #[Test]
    public function anEventReachesOnlyTheObserversBoundToItsName()
    {
        $observer = new class extends ObserverAbstract {
            public $seen = [];
            protected $bindEvents = ['connection_request_result'];

            protected function process(EventInterface $event)
            {
                $this->seen[] = [$event->getEventName(), $event->getData('uri')];
            }
        };

        $dispatcher = new EventDispatcher();
        $this->assertSame($dispatcher, $dispatcher->addObserver($observer));
        $dispatcher->dispatch('other_event', ['uri' => 'x']);
        $dispatcher->dispatch('connection_request_result', ['uri' => 'https://api.frenet.com.br/shipping/quote']);

        $this->assertSame([['connection_request_result', 'https://api.frenet.com.br/shipping/quote']], $observer->seen);
    }
}
