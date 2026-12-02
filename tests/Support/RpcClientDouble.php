<?php

namespace Fh\RequestServer\Tests\Support;

use Vladmeh\RabbitMQ\Contracts\RpcClient;

class RpcClientDouble implements RpcClient
{
    /**
     * @var string|null
     */
    public $message;

    /**
     * @var string|null
     */
    public $queue;

    /**
     * @var int
     */
    public $requestCalls = 0;

    /**
     * @param $message
     * @param $queue
     * @return $this
     */
    public function request($message, $queue)
    {
        $this->requestCalls++;
        $this->message = $message;
        $this->queue = $queue;

        return $this;
    }

    /**
     * @return string
     */
    public function getResponse()
    {
        return '<RESPONSE/>';
    }
}
