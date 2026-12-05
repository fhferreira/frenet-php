<?php

declare(strict_types = 1);

namespace FrenetTest\Config;

use Frenet\Framework\Exception\WrongDataTypeException;
use FrenetTest\TestCase;

/**
 * Class ServiceTest
 *
 * @package FrenetTest\Config
 */
class ServiceTest extends TestCase
{
    /**
     * @var \Frenet\Config\Service
     */
    private $object;
    
    protected function setUp(): void
    {
        $this->object = $this->createObject(\Frenet\Config\Service::class);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function tokenSetterAndGetter()
    {
        $this->assertEquals('http', $this->object->getProtocol());
        $this->assertEquals('api.frenet.com.br', $this->object->getHost());
    }

    /**
     * @throws WrongDataTypeException
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function customProtocol()
    {
        $expectedProtocol = 'https';

        $this->object->setProtocol('https');
        $this->assertEquals($expectedProtocol, $this->object->getProtocol());

        $this->object->setProtocol('HTTPS');
        $this->assertEquals($expectedProtocol, $this->object->getProtocol());

        $this->object->setProtocol('HtTpS');
        $this->assertEquals($expectedProtocol, $this->object->getProtocol());
    }

    /**
     * @throws WrongDataTypeException
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function customWrongProtocol()
    {
        $this->expectException(WrongDataTypeException::class);
        $this->expectExceptionMessage('Invalid protocol provided.');
        $this->object->setProtocol('httpz');
    }

    /**
     * @throws WrongDataTypeException
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function customHostname()
    {
        $expectedHostname = 'custom.frenet.com.br';

        $this->object->setHostname('custom.frenet.com.br');
        $this->assertEquals($expectedHostname, $this->object->getHostname());
    }

    /**
     * @throws WrongDataTypeException
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function customWrongHostname()
    {
        $this->expectException(WrongDataTypeException::class);
        $this->expectExceptionMessage('Invalid hostname format provided.');
        $this->object->setHostname('');
    }
}
