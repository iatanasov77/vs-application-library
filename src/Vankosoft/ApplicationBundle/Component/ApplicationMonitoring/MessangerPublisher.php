<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\MessageBusInterface;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\DoctrineMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\RabbitMqMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicDemoMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicTestMessage;

class MessangerPublisher implements MessangerPublisherInterface
{
    /** @var MessageBusInterface */
    protected $defaultBus;
    
    public function __construct(
        MessageBusInterface $defaultBus
    ) {
        $this->defaultBus = $defaultBus;
    }
    
    public function publish( string $content, ?string $transport = null, ?string $topic = null ): void
    {
        switch ( $transport ) {
            case Transport::DOCTRINE:
                $this->doctrinePublish( $content );
                break;
            case Transport::RABBITMQ:
                $this->rabbitmqPublish( $content );
                break;
            case Transport::KAFKA:
                $this->kafkaPublish( $content, $topic );
                break;
            default:
                $message = new SampleMessage( $content );
                $this->defaultBus->dispatch( $message );
        }
    }
    
    protected function doctrinePublish( string $content ): void
    {
        $message = new DoctrineMessage( $content );
        $this->defaultBus->dispatch( $message );
    }
    
    protected function rabbitmqPublish( string $content ): void
    {
        $message = new RabbitMqMessage( $content );
        $this->defaultBus->dispatch( $message );
    }
    
    protected function kafkaPublish( string $content, ?string $topic = null ): void
    {
        switch ( $topic ) {
            case 'demo':
                $message = new KafkaTopicDemoMessage( $content );
                $this->defaultBus->dispatch( $message );
                break;
            case 'test':
                $message = new KafkaTopicTestMessage( $content );
                $this->defaultBus->dispatch( $message );
                break;
            default:
                $message = new SampleMessage( $content );
                $this->defaultBus->dispatch( $message );
        }
    }
}