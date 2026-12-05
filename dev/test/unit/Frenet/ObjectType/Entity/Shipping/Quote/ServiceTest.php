<?php

declare(strict_types = 1);

namespace FrenetTest\ObjectType\Entity\Shipping\Quote;

use FrenetTest\TestCase;

/**
 * Class ServiceTest
 *
 * @package FrenetTest\ObjectType\Entity\Shipping\Quote
 */
class ServiceTest extends TestCase
{
    /**
     * @var \Frenet\ObjectType\Entity\Shipping\Quote\ServiceInterface
     */
    private $object;

    /**
     * @var array
     */
    private $data = [
        'ServiceCode'           => '04014',
        'ServiceDescription'    => 'Shipping using Correios company.',
        'Carrier'               => 'CorreiosCarrier',
        'ShippingPrice'         => '10.89',
        'OriginalShippingPrice' => '17.12',
        'DeliveryTime'          => '5',
        'OriginalDeliveryTime'  => 7,
        'Error'                 => 'false',
        'ResponseTime'          => 3.7865,
        'Msg'                   => 'Erro: Peso excedido.',
    ];

    protected function setUp(): void
    {
        $this->object = $this->createObject(\Frenet\ObjectType\Entity\Shipping\Quote\ServiceInterface::class, [
            'data' => $this->data
        ]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getServiceCode()
    {
        $this->assertEquals('04014', $this->object->getServiceCode());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getServiceDescription()
    {
        $this->assertEquals('Shipping using Correios company.', $this->object->getServiceDescription());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getCarrier()
    {
        $this->assertEquals('CorreiosCarrier', $this->object->getCarrier());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getShippingPrice()
    {
        $this->assertEquals(10.89, $this->object->getShippingPrice());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getOriginalShippingPrice()
    {
        $this->assertEquals(17.12, $this->object->getOriginalShippingPrice());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getDeliveryTime()
    {
        $this->assertEquals(5, $this->object->getDeliveryTime());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getOriginalDeliveryTime()
    {
        $this->assertEquals(7, $this->object->getOriginalDeliveryTime());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function isError()
    {
        $this->assertFalse($this->object->isError());
        $this->object->setData('error', true);
        $this->assertTrue($this->object->isError());
        $this->object->setData('error', 'true');
        $this->assertTrue($this->object->isError());
        $this->object->setData('error', 'false');
        $this->assertFalse($this->object->isError());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getResponseTime()
    {
        $this->assertEquals(3.7865, $this->object->getResponseTime());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getMessage()
    {
        $this->assertEquals('Erro: Peso excedido.', $this->object->getMessage());
    }
}
