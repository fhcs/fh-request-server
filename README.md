# fh-request-server

## Introduction

Web Request Server Api для взаимодействия с внутренним RS через брокер сообщений

## Features
* php v7.4
* [Laravel v7.*](https://laravel.com/docs/7.x)
* [vladmeh/rabbitmq-client v3.1+](https://github.com/vladmeh/rabbitmq-client)
* [vladmeh/xml-utils v3.1.*](https://github.com/vladmeh/xml-utils)

> **PHP 8 support** обеспечивается php-amqplib v3 и `vladmeh/rabbitmq-client` v3.1+.

### Version Compatibility

| Laravel | Request Server | min PHP |
|:--------|:---------------|:--------|
| 6.x     | 1.x            | 7.2     |
| 7.x     | 2.x            | 7.4     |
| 8.x     | --             | --      |

## Installation

### Composer

add the following to your requirement part within the composer.json:

```json
{
    "require": {
        "fitnesshouse/fh-request-server": "^2.0"
    },
    "repositories": [
        {
            "type": "vcs",
            "url":  "https://github.com/fhcs/fh-request-server"
        }
    ]
}
```

and

```bash
$ composer install
```

## Configuration

Пакет поставляет значения по умолчанию, публикация конфига не обязательна.

### Подключение к RabbitMQ

Параметры соединения (`hosts`, `connection_timeout`, `read_write_timeout`, `channel_rpc_timeout`) берутся
из `config/rabbit.php` приложения, который поставляет `vladmeh/rabbitmq-client`. Пакет не задаёт таймауты жёстко.

Переопределить параметры соединения только для request-server можно в `config/request-server.php`:

```php
'rabbit' => [
    'connection' => [
        'read_write_timeout' => 10.0,
        'channel_rpc_timeout' => 10.0,
    ],
],
```

### Повторы RPC

Секция `request-server.rabbit.rpc`:

| Ключ                   | По умолчанию        | Назначение                                                        |
|:-----------------------|:--------------------|:------------------------------------------------------------------|
| `attempts`             | `3`                 | всего попыток, включая первую                                     |
| `backoff_ms`           | `[100, 300]`        | паузы между попытками, мс                                         |
| `idempotent_prefixes`  | `['get_', 'find_']` | префиксы `type`, для которых повтор разрешён при неоднозначном сбое |

Запрос идемпотентен, если его `type` в XML начинается с одного из префиксов. Для таких запросов
`RpcService` включает `retry_ambiguous`; остальные повторяются только при отказе соединения
(см. `vladmeh/rabbitmq-client` v3.1).

### Ошибки

При исчерпании попыток клиент бросает исключение — наследник
`Vladmeh\RabbitMQ\Exceptions\RpcException` (`RpcConnectionException`, `RpcTimeoutException`,
`RpcPublishException`, `RpcResponseException`) — и отправляет событие
`Vladmeh\RabbitMQ\Events\RpcFailed`. HTTP-код ответа (например, 503) формирует приложение.

Связанная задача: [#9192](http://svn.fhclub.ru/issues/9192).

## Usage
