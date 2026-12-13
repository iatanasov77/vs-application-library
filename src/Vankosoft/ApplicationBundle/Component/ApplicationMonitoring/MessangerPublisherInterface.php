<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

interface MessangerPublisherInterface
{
    public function publish( string $content ): void;
}