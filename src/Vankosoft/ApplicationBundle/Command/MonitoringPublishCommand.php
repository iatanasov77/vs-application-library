<?php namespace Vankosoft\ApplicationBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'vankosoft:monitoring:publish',
    description: 'Publish Messages to Monitoring.',
    hidden: false
)]
class MonitoringPublishCommand extends Command
{
    /** @var MessageBusInterface */
    protected $defaultBus;
    
    public function __construct(
        MessageBusInterface $defaultBus
    ) {
        parent::__construct();
        
        $this->defaultBus = $defaultBus;
    }
    
    protected function configure(): void
    {
        $this
        ->setHelp(<<<EOT
Usage: <info>bin/console vankosoft:monitoring:publish message --message-class=\\Vankosoft\\ApplicationBundle\\Component\\ApplicationMonitoring\\Message\\SampleMessage</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
            ->addOption( 'message-class', 'r', InputOption::VALUE_REQUIRED, 'Kafka Message Class', null )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $messageClass   = $input->getOption( 'message-class' );
        $message        = $input->getArgument( 'message' );
        $instance       = new $messageClass( $message );
        
        $this->defaultBus->dispatch( $instance );
        $output->writeln( 'Monitoring Message dispatched !' );
        
        return Command::SUCCESS;
    }
}