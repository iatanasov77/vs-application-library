<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicDemoMessage;

#[AsMessageHandler]
final class KafkaTopicDemoMessageHandler
{
    public function __invoke( KafkaTopicDemoMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "KafkaTopicDemoMessageHandler handled the message: {$message->getContent()}" );
    }
}