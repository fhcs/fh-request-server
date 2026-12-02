<?php

namespace Fh\RequestServer\Tests\Support;

use Vladmeh\RabbitMQ\Contracts\RetryAwareRpcClient;

class RetryAwareRpcClientDouble implements RetryAwareRpcClient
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
     * @var array
     */
    public $options = [];

    /**
     * @var int
     */
    public $requestCalls = 0;

    /**
     * @var int
     */
    public $requestWithOptionsCalls = 0;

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
     * @param $message
     * @param $queue
     * @param array $options
     * @return $this
     */
    public function requestWithOptions($message, $queue, array $options = []): self
    {
        $this->requestWithOptionsCalls++;
        $this->message = $message;
        $this->queue = $queue;
        $this->options = $options;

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
