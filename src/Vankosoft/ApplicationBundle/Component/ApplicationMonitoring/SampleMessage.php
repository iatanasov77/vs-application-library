<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

final class SampleMessage
{
    public function __construct( private string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
}