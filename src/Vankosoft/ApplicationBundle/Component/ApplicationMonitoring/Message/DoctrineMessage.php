<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message;

final class DoctrineMessage implements MessengerMessageInterface
{
    public function __construct( private string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
}