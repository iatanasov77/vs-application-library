<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Bridge\Amqp\Transport\AmqpStamp;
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
    
    public function publish( MessengerMessageInterface $message, array $params = [] ): void
    {
        if ( isset( $params['routingKey'] ) ) {
            $stamp = new AmqpStamp( routingKey: $params['routingKey'] );
            $envelope = Envelope::wrap( $message )->with( $stamp );
            
            $this->defaultBus->dispatch( $envelope );
            return;
        }
        
        $this->defaultBus->dispatch( $message );
    }
}