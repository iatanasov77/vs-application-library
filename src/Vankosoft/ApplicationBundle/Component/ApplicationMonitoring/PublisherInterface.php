<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\MessengerMessageInterface;

interface PublisherInterface
{
    public function publish( MessengerMessageInterface $message, array $params = [] ): void;
}
