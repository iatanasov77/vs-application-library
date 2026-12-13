<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicTestMessage;

#[AsMessageHandler]
final class KafkaTopicTestMessageHandler
{
    public function __invoke( KafkaTopicTestMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "KafkaTopicTestMessageHandler handled the message: {$message->getContent()}" );
    }
}