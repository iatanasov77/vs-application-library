<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;

#[AsMessageHandler]
final class SampleMessageHandler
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
    
    public function __invoke( SampleMessage $message )
    {
        \print_r( "SampleMessageHandler handled the message: {$message->getContent()}" );
        
        $email = ( new TemplatedEmail() )
                ->from( $this->agentMail )
                ->to( $this->agentMail )
                ->priority( Email::PRIORITY_HIGH )
                ->subject( "[VankoSoft Monitoring] Sample Message Message" )
                ->htmlTemplate( '@VSApplication/ApplicationMonitoring/sample_message.html.twig' )
                ->context([
                    'message'   => $message->getContent(),
                ]);
        
        $this->mailer->send( $email );
    }
}