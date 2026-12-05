<?php

declare(strict_types = 1);

namespace FrenetTest\Framework;

use FrenetTest\TestCase;

/**
 * Class ObjectManagerTest
 *
 * @package FrenetTest\Framework
 */
class ObjectManagerTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function create()
    {
        /**
         * @var \Frenet\Framework\Data\DataObject $dataObject1
         * @var \Frenet\Framework\Data\DataObject $dataObject2
         */
        $dataObject1 = \Frenet\Framework\ObjectManager::create(\Frenet\Framework\Data\DataObject::class);
        $dataObject2 = \Frenet\Framework\ObjectManager::create(\Frenet\Framework\Data\DataObject::class);
        
        $this->assertInstanceOf(\Frenet\Framework\Data\DataObject::class, $dataObject1);
        $this->assertInstanceOf(\Frenet\Framework\Data\DataObject::class, $dataObject2);
        
        $dataObject1->setId(123);
        $dataObject2->setId(321);
        
        $this->assertNotEquals($dataObject1->getId(), $dataObject2->getId());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function get()
    {
        /**
         * @var \Frenet\Framework\Data\DataObject $dataObject1
         * @var \Frenet\Framework\Data\DataObject $dataObject2
         */
        $dataObject1 = \Frenet\Framework\ObjectManager::get(\Frenet\Framework\Data\DataObject::class);
        $dataObject2 = \Frenet\Framework\ObjectManager::get(\Frenet\Framework\Data\DataObject::class);
    
        $this->assertInstanceOf(\Frenet\Framework\Data\DataObject::class, $dataObject1);
        $this->assertInstanceOf(\Frenet\Framework\Data\DataObject::class, $dataObject2);
    
        $dataObject1->setId(123);
        $dataObject2->setId(321);
    
        $this->assertEquals($dataObject1->getId(), $dataObject2->getId());
    }
}
