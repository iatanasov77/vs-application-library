<?php namespace Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message;

interface MessengerMessageInterface
{
    public function getContent(): string;
}