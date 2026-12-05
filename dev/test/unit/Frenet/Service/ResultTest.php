<?php

declare(strict_types = 1);

namespace FrenetTest\Service;

use FrenetTest\TestCase;

/**
 * Class ResultTest
 *
 * @package FrenetTest\Service
 */
class ResultTest extends TestCase
{
    /**
     * @var \Frenet\Service\ResultInterface
     */
    private $object;
    
    /**
     * @var \Frenet\Framework\Http\Response\ResponseInterface
     */
    private $response;
    
    protected function setUp(): void
    {
        $this->response = $this->createMock(\Frenet\Framework\Http\Response\ResponseInterface::class);
        $this->object = $this->createObject(\Frenet\Service\ResultInterface::class, [
            'response' => $this->response,
        ]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getResponse()
    {
        $this->assertInstanceOf(
            \Frenet\Framework\Http\Response\ResponseInterface::class,
            $this->object->getResponse()
        );
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function parseFalse()
    {
        $this->assertFalse(
            $this->object->parse()
        );
    }
}
