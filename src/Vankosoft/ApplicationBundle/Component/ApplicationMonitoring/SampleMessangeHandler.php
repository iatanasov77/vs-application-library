<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;

#[AsMessageHandler]
final class SampleMessangeHandler
{
    public function __invoke( SampleMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "SampleMessangeHandler handled the message: {$message->getContent()}" );
    }
}