<?php namespace Vankosoft\ApplicationBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\MessangerPublisherInterface;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Transport;

#[AsCommand(
    name: 'vankosoft:monitoring:kafka-publish',
    description: 'Publish Messages to Kafka.',
    hidden: false
)]
class KafkaProducerCommand extends Command
{
    /** @var MessangerPublisherInterface */
    private $publisher;
    
    public function __construct(
        MessangerPublisherInterface $publisher
    ) {
        parent::__construct();
        
        $this->publisher = $publisher;
    }
    
    protected function configure(): void
    {
        $this
            ->setHelp(<<<EOT
Usage: <info>bin/console vankosoft:monitoring:kafka-publish message</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
            ->addOption( 'message-class', 'r', InputOption::VALUE_REQUIRED, 'Kafka Message Class', null )
            //->addOption( 'topic', 'r', InputOption::VALUE_REQUIRED, 'Kafka Topic', null )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $messageClass   = $input->getOption( 'message-class' );
        $message        = $input->getArgument( 'message' );
        $instance       = new $messageClass( $message );
        var_dump( $messageClass ); die;
        
        
        
        
        $topic      = $input->getOption( 'topic' );
        
        $this->publisher->publish( $message, TRANSPORT::KAFKA, $topic );
        $output->writeln( 'Message dispatched to Kafka!' );
        
        return Command::SUCCESS;
    }
}