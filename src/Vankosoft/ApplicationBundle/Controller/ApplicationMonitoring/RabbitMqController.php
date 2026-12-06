<?php namespace Vankosoft\ApplicationBundle\Controller\ApplicationMonitoring;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Messenger\MessageBusInterface;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\SampleMessage;

/**
 * Manuals
 * =======
 * https://symfony.com/doc/7.4/the-fast-track/en/32-rabbitmq.html
 * https://dev.to/fabiothiroki/introduction-to-rabbitmq-and-symfony-2an4
 */
class RabbitMqController extends AbstractController
{
    /** @var MessageBusInterface */
    protected $bus;
    
    public function __construct(
        MessageBusInterface $bus
    ) {
        $this->bus = $bus;
    }
    
    public function sampleAction( $content, Request $request ): Response
    {
        $message = new SampleMessage( $content );
        $this->bus->dispatch( $message );
        
        return new Response( \sprintf( "Message with content: '%s' was published\n", $message->getContent() ) );
    }
}