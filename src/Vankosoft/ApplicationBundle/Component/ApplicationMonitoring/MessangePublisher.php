<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\MessageBusInterface;

class MessangePublisher implements MessangePublisherInterface
{
    /** @var MessageBusInterface */
    protected $defaultBus;
    
    public function __construct(
        MessageBusInterface $defaultBus
    ) {
        $this->defaultBus   = $defaultBus;
    }
    
    public function publish( string $content ): void
    {
        $message = new SampleMessage( $content );
        $this->defaultBus->dispatch( $message );
    }
}