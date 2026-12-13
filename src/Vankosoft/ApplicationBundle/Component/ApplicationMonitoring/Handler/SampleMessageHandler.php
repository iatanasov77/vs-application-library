<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;

#[AsMessageHandler]
final class SampleMessageHandler
{
    public function __invoke( SampleMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "SampleMessageHandler handled the message: {$message->getContent()}" );
    }
}