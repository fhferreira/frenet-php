<?php

declare(strict_types = 1);

namespace FrenetTest\Framework\Object;

use FrenetTest\TestCase;

/**
 * Class GodFactoryTest
 *
 * @package FrenetTest\Framework\Object
 */
class GodFactoryTest extends TestCase
{
    /**
     * @var \Frenet\Framework\Object\GodFactory
     */
    private $object;
    
    protected function setUp(): void
    {
        $this->object = $this->createObject(\Frenet\Framework\Object\GodFactory::class);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function assertCreateObject()
    {
        $this->assertInstanceOf(
            \Frenet\Framework\Data\DataObject::class,
            $this->object->createObject(\Frenet\Framework\Data\DataObject::class)
        );
        
        $this->assertFalse($this->object->createObject(''));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function makeThrowException()
    {
        $exception = new \Exception('Test Exception');
        
        $objectManager = $this->createMock(\Frenet\Framework\ObjectManager::class);
        $objectManager->method('create')->willThrowException($exception);
        
        $this->object = $this->createObject(\Frenet\Framework\Object\GodFactory::class, [
            'objectManager' => $objectManager
        ]);
        
        $this->assertFalse($this->object->createObject(\Frenet\Framework\Data\DataObjectInterface::class));
    }
}
