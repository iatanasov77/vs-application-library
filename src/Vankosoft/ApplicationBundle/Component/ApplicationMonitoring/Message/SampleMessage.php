<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message;

final class SampleMessage implements MessengerMessageInterface
{
    public function __construct( private string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
}