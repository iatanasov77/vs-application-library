<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\MessageBusInterface;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\MessengerMessageInterface;

class Publisher implements PublisherInterface
{
    /** @var MessageBusInterface */
    protected $defaultBus;
    
    public function __construct(
        MessageBusInterface $defaultBus
    ) {
        $this->defaultBus = $defaultBus;
    }
    
    public function publish( MessengerMessageInterface $message ): void
    {
        $this->defaultBus->dispatch( $message );
    }
}