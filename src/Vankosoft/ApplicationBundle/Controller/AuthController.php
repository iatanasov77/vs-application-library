<?php namespace Vankosoft\ApplicationBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Twig\Environment;

use Vankosoft\ApplicationBundle\Component\Context\ApplicationContextInterface;
use Vankosoft\UsersBundle\Security\SecurityBridge;

class AuthController extends AbstractController
{
    /** @var ApplicationContextInterface */
    protected $applicationContext;
    
    /** @var Environment */
    protected $templatingEngine;
    
    /** @var SecurityBridge */
    protected $securityBridge;
    
    public function __construct(
        ApplicationContextInterface $applicationContext,
        Environment $templatingEngine,
        SecurityBridge $securityBridge
    ) {
        $this->applicationContext   = $applicationContext;
        $this->templatingEngine     = $templatingEngine;
        $this->securityBridge       = $securityBridge;
    }
    
    public function login( AuthenticationUtils $authenticationUtils ): Response
    {
        $application    = $this->applicationContext->getApplication();
        if ( $application->getCode() == 'admin-panel' && $this->securityBridge->getUser() ) {
            return $this->redirectToRoute( 'vs_application_dashboard' );
        }
        
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        //var_dump($error); die;
        
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();
        
        $tplVars = array(
            'last_username' => $lastUsername,
            'error'         => $error,
        );
        
        // return new Response( $this->templatingEngine->render( $this->getTemplate( $application ), $tplVars ) );
        return $this->render( '@VSApplication/Pages/login.html.twig', $tplVars );
    }
    
    public function logout()
    {
        // controller can be blank: it will never be executed!
        throw new \Exception( 'Don\'t forget to activate logout in security.yaml' );
    }
    
    protected function getTemplate( $application ): string
    {
        $template   = '@VSApplication/Pages/login.html.twig';
        
        $appSettings    = $application->getSettings();
        if ( ! $appSettings->isEmpty() && $appSettings[0]->getTheme() ) {
            $template   = 'Pages/login.html.twig';
        }
        
        return $template;
    }
}

