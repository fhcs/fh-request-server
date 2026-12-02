<?php

namespace Fh\RequestServer\Tests;

use Fh\RequestServer\RequestManager\RpcService;
use ReflectionProperty;
use Vladmeh\RabbitMQ\Contracts\RetryAwareRpcClient;
use Vladmeh\RabbitMQ\Services\Rpc;

class RequestServerServiceProviderTest extends TestCase
{
    public function test_rpc_config_defaults_are_merged(): void
    {
        $this->assertSame(3, config('request-server.rabbit.rpc.attempts'));
        $this->assertSame([100, 300], config('request-server.rabbit.rpc.backoff_ms'));
        $this->assertSame(['get_', 'find_'], config('request-server.rabbit.rpc.idempotent_prefixes'));
        $this->assertSame([], config('request-server.rabbit.connection'));
    }

    public function test_rpc_service_is_resolved_with_retry_aware_client(): void
    {
        $service = $this->app->make(RpcService::class);
        $client = $this->clientOf($service);

        $this->assertInstanceOf(Rpc::class, $client);
        $this->assertInstanceOf(RetryAwareRpcClient::class, $client);
    }

    public function test_retry_settings_are_passed_to_client(): void
    {
        $client = $this->clientOf($this->app->make(RpcService::class));

        $this->assertSame(3, $client->getProperty('rpc')['attempts']);
        $this->assertSame([100, 300], $client->getProperty('rpc')['backoff_ms']);
    }

    public function test_idempotent_prefixes_are_passed_to_service(): void
    {
        $service = $this->app->make(RpcService::class);
        $property = new ReflectionProperty(RpcService::class, 'idempotentPrefixes');

        $this->assertSame(['get_', 'find_'], $property->getValue($service));
    }

    private function clientOf(RpcService $service): Rpc
    {
        $property = new ReflectionProperty(RpcService::class, 'rpcClient');

        return $property->getValue($service);
    }
}
