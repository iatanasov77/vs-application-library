<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\DoctrineMessage;

#[AsMessageHandler]
final class DoctrineMessageHandler
{
    public function __invoke( DoctrineMessage $message )
    {
        // magically invoked when an instance of SampleMessage is dispatched
        \print_r( "DoctrineMessageHandler handled the message: {$message->getContent()}" );
    }
}