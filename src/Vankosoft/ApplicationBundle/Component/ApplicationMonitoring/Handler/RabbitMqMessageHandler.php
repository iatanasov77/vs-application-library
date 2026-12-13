<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\RabbitMqMessage;

#[AsMessageHandler]
final class RabbitMqMessageHandler
{
    public function __invoke( RabbitMqMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "RabbitMqMessageHandler handled the message: {$message->getContent()}" );
    }
}