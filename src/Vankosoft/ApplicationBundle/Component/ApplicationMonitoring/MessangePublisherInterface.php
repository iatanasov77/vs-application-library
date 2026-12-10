<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

interface MessangePublisherInterface
{
    public function publish( string $content ): void;
}