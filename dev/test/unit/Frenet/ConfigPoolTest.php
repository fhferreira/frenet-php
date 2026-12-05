<?php

declare(strict_types = 1);

namespace FrenetTest;

/**
 * Class ConfigPoolTest
 *
 * @package FrenetTest
 */
class ConfigPoolTest extends TestCase
{
    /**
     * @var \Frenet\ConfigPool
     */
    private $object;
    
    protected function setUp(): void
    {
        $this->object = $this->createObject(\Frenet\ConfigPool::class);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function credentials()
    {
        $this->assertInstanceOf(\Frenet\Config\Credentials::class, $this->object->credentials());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function service()
    {
        $this->assertInstanceOf(\Frenet\Config\Service::class, $this->object->service());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function debugger()
    {
        $this->assertInstanceOf(\Frenet\Config\Debugger::class, $this->object->debugger());
    }
}
