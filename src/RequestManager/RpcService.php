<?php


namespace Fh\RequestServer\RequestManager;


use Vladmeh\RabbitMQ\Contracts\RetryAwareRpcClient;
use Vladmeh\RabbitMQ\Contracts\RpcClient;

class RpcService
{
    /**
     * @var RpcClient
     */
    private $rpcClient;

    /**
     * @var string[]
     */
    private $idempotentPrefixes;

    /**
     * @param RpcClient $rpcClient
     * @param string[]  $idempotentPrefixes
     */
    public function __construct(RpcClient $rpcClient, array $idempotentPrefixes = [])
    {
        $this->rpcClient = $rpcClient;
        $this->idempotentPrefixes = $idempotentPrefixes;
    }

    /**
     * @return string
     */
    public function response(): string
    {
        return $this->rpcClient->getResponse();
    }

    /**
     * @param string $message
     * @param string $queue
     * @return RpcService
     */
    public function request(string $message, string $queue): self
    {
        if ($this->rpcClient instanceof RetryAwareRpcClient) {
            $this->rpcClient->requestWithOptions($message, $queue, [
                'retry_ambiguous' => $this->isIdempotent($message),
            ]);

            return $this;
        }

        $this->rpcClient->request($message, $queue);

        return $this;
    }

    /**
     * Идемпотентность запроса определяется префиксом его типа.
     *
     * @param string $message
     * @return bool
     */
    private function isIdempotent(string $message): bool
    {
        if (!preg_match('/type="([^"]+)"/', $message, $matches)) {
            return false;
        }

        foreach ($this->idempotentPrefixes as $prefix) {
            if ($prefix !== '' && strpos($matches[1], $prefix) === 0) {
                return true;
            }
        }

        return false;
    }
}
