<?php namespace Vankosoft\ApplicationBundle\Command\ApplicationMonitoring;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Publisher;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\SampleMessage;

#[AsCommand(
    name: 'vankosoft:monitoring:sample-message',
    description: 'Publish SampleMessage to Monitoring.',
    hidden: false
)]
final class SampleMessageCommand extends Command
{
    /** @var Publisher */
    protected $publisher;
    
    public function __construct(
        Publisher $publisher
    ) {
        parent::__construct();
        
        $this->publisher = $publisher;
}
    
    protected function configure(): void
    {
        $this
            ->setHelp(<<<EOT
Usage: <info>bin/console vankosoft:monitoring:sample-message message</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $messageString  = $input->getArgument( 'message' );
        $message        = new SampleMessage( $messageString );
        
        $this->publisher->publish( $message );
        $output->writeln( 'Monitoring SampleMessage dispatched !' );
        
        return Command::SUCCESS;
    }
}