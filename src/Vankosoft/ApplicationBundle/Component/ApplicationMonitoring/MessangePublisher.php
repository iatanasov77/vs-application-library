<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Symfony\Component\Messenger\MessageBusInterface;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\DoctrineMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\RabbitMqMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicDemoMessage;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicTestMessage;

class MessangePublisher implements MessangePublisherInterface
{
    /** @var MessageBusInterface */
    protected $defaultBus;
    
    /** @var MessageBusInterface */
    protected $doctrineBus;
    
    /** @var MessageBusInterface */
    protected $rabbitmqBus;
    
    /** @var MessageBusInterface */
    protected $kafkaTopicDemoBus;
    
    /** @var MessageBusInterface */
    protected $kafkaTopicTestBus;
    
    public function __construct(
        MessageBusInterface $defaultBus,
        MessageBusInterface $doctrineBus,
        MessageBusInterface $rabbitmqBus,
        MessageBusInterface $kafkaTopicDemoBus,
        MessageBusInterface $kafkaTopicTestBus
    ) {
        $this->defaultBus           = $defaultBus;
        $this->doctrineBus          = $doctrineBus;
        $this->rabbitmqBus          = $rabbitmqBus;
        $this->kafkaTopicDemoBus    = $kafkaTopicDemoBus;
        $this->kafkaTopicTestBus    = $kafkaTopicTestBus;
    }
    
    public function publish( string $content, ?string $transport = null, ?string $topic = null ): void
    {
        switch ( $transport ) {
            case Transport::DOCTRINE:
                return $this->doctrinePublish( $content );
                break;
            case Transport::RABBITMQ:
                return $this->rabbitmqPublish( $content );
                break;
            case Transport::KAFKA:
                return $this->kafkaPublish( $content, $topic );
                break;
            default:
                $message = new SampleMessage( $content );
                $this->defaultBus->dispatch( $message );
        }
    }
    
    protected function doctrinePublish( string $content ): void
    {
        $message = new DoctrineMessage( $content );
        $this->doctrineBus->dispatch( $message );
    }
    
    protected function rabbitmqPublish( string $content ): void
    {
        $message = new RabbitMqMessage( $content );
        $this->rabbitmqBus->dispatch( $message );
    }
    
    protected function kafkaPublish( string $content, ?string $topic = null ): void
    {
        switch ( $topic ) {
            case 'demo':
                $message = new KafkaTopicDemoMessage( $content );
                $this->kafkaTopicDemoBus->dispatch( $message );
                break;
            case 'test':
                $message = new KafkaTopicTestMessage( $content );
                $this->kafkaTopicTestBus->dispatch( $message );
                break;
            default:
                $message = new SampleMessage( $content );
                $this->defaultBus->dispatch( $message );
        }
    }
}