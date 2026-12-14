<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\KafkaTopicTestMessage;

#[AsMessageHandler]
final class KafkaTopicTestMessageHandler
{
    /** @var string */
    private $agentMail;
    
    /** @var ParameterBagInterface */
    private $params;
    
    /** @var MailerInterface */
    private $mailer;
    
    public function __construct(
        ParameterBagInterface $params,
        MailerInterface $mailer
    ) {
        $this->params       = $params;
        $this->mailer       = $mailer;
        
        $this->agentMail    = $this->params->get( 'vs_application.agent_target_email' );
    }
    
    public function __invoke( KafkaTopicTestMessage $message )
    {
        \print_r( "KafkaTopicTestMessageHandler handled the message: {$message->getContent()}" );
        
        $email = ( new TemplatedEmail() )
                ->from( $this->agentMail )
                ->to( $this->agentMail )
                ->priority( Email::PRIORITY_HIGH )
                ->subject( "[VankoSoft Monitoring] Kafka Topic Message" )
                ->htmlTemplate( '@VSApplication/ApplicationMonitoring/kafka_message.html.twig' )
                ->context([
                    'transport' => 'kafka_topic_test_bus',
                    'topic'     => 'test',
                    'message'   => $message->getContent(),
                ]);
        
        $this->mailer->send( $email );
    }
}