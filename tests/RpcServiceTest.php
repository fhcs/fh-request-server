<?php

namespace Fh\RequestServer\Tests;

use Fh\RequestServer\RequestManager\MessageRequest;
use Fh\RequestServer\RequestManager\RpcService;
use Fh\RequestServer\Tests\Support\RetryAwareRpcClientDouble;
use Fh\RequestServer\Tests\Support\RpcClientDouble;
use PHPUnit\Framework\TestCase;

class RpcServiceTest extends TestCase
{
    /**
     * @var string
     */
    private $queue = 'request_server';

    public function test_idempotent_request_enables_retry_for_ambiguous_failures(): void
    {
        $client = new RetryAwareRpcClientDouble();
        $service = new RpcService($client, ['get_', 'find_']);

        $service->request($this->message('get_clubs'), $this->queue);

        $this->assertSame(1, $client->requestWithOptionsCalls);
        $this->assertSame(0, $client->requestCalls);
        $this->assertSame(['retry_ambiguous' => true], $client->options);
        $this->assertSame($this->queue, $client->queue);
    }

    public function test_non_idempotent_request_does_not_enable_retry(): void
    {
        $client = new RetryAwareRpcClientDouble();
        $service = new RpcService($client, ['get_', 'find_']);

        $service->request($this->message('payment'), $this->queue);

        $this->assertSame(1, $client->requestWithOptionsCalls);
        $this->assertSame(['retry_ambiguous' => false], $client->options);
    }

    public function test_request_without_type_is_not_idempotent(): void
    {
        $client = new RetryAwareRpcClientDouble();
        $service = new RpcService($client, ['get_', 'find_']);

        $service->request('<REQUEST/>', $this->queue);

        $this->assertSame(['retry_ambiguous' => false], $client->options);
    }

    public function test_prefixes_are_configurable(): void
    {
        $client = new RetryAwareRpcClientDouble();
        $service = new RpcService($client, ['status_']);

        $service->request($this->message('status_ping'), $this->queue);

        $this->assertSame(['retry_ambiguous' => true], $client->options);
    }

    public function test_client_without_retry_support_uses_plain_request(): void
    {
        $client = new RpcClientDouble();
        $service = new RpcService($client, ['get_', 'find_']);

        $service->request($this->message('get_clubs'), $this->queue);

        $this->assertSame(1, $client->requestCalls);
        $this->assertSame($this->queue, $client->queue);
    }

    public function test_response_is_proxied_to_client(): void
    {
        $client = new RetryAwareRpcClientDouble();
        $service = new RpcService($client);

        $this->assertSame('<RESPONSE/>', $service->response());
    }

    private function message(string $type): string
    {
        return MessageRequest::make($type)->toXml(true);
    }
}
