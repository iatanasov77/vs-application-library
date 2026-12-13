<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message;

final class KafkaTopicDemoMessage
{
    public function __construct( private string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
}