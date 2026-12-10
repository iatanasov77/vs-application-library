<?php namespace Vankosoft\ApplicationBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\MessangePublisherInterface;

#[AsCommand(
    name: 'vankosoft:monitoring:kafka-publish',
    description: 'Publish Messages to Kafka.',
    hidden: false
)]
class KafkaProducerCommand extends Command
{
    /** @var MessangePublisherInterface */
    private $publisher;
    
    public function __construct(
        MessangePublisherInterface $publisher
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
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $message = 'Hello Kafka';
        
        $this->publisher->publish( $message );
        $output->writeln( 'Message dispatched to Kafka!' );
        
        return Command::SUCCESS;
    }
}