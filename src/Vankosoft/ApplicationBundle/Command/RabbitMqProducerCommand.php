<?php namespace Vankosoft\ApplicationBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\MessangerPublisherInterface;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Transport;

#[AsCommand(
    name: 'vankosoft:monitoring:rabbitmq-publish',
    description: 'Publish Messages to RabbitMQ.',
    hidden: false
)]
class RabbitMqProducerCommand extends Command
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
Usage: <info>bin/console vankosoft:monitoring:rabbitmq-publish message</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
            
            ->addOption( 'exchange', 'r', InputOption::VALUE_OPTIONAL, 'RabbitMq Exchange', null )
            ->addOption( 'routing-key', 'r', InputOption::VALUE_IS_ARRAY, 'RabbitMq Routing Key', null )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $message    = $input->getArgument( 'message' );
        $exchange   = $input->getOption( 'exchange' );
        $routingKey = $input->getOption( 'routing-key' );
        
        $this->publisher->publish( $message, Transport::RABBITMQ );
        $output->writeln( 'Message dispatched to RabbitMQ' );
        
        return Command::SUCCESS;
    }
}