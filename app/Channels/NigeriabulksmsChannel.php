<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use InvalidArgumentException;
use Ossycodes\Nigeriabulksms\Client;
use Ossycodes\Nigeriabulksms\Configuration;
use Ossycodes\Nigeriabulksms\Objects\TextMessage;
use UnexpectedValueException;

class NigeriabulksmsChannel
{
    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toNigeriabulksms($notifiable);

        if (! $message instanceof NigeriabulksmsMessage) {
            throw new UnexpectedValueException('The Nigeria Bulk SMS notification must return a NigeriabulksmsMessage.');
        }

        if ($recipients = $notifiable->routeNotificationFor('nigeriabulksms')) {
            $message->setRecipients($recipients);
        }

        if (empty($message->from)) {
            $message->setFrom(config('services.nigeriabulksms.sender'));
        }

        if (empty($message->recipients)) {
            throw new InvalidArgumentException('A Nigeria Bulk SMS recipient is required.');
        }

        $configuration = (new Configuration())
            ->setUsername(config('services.nigeriabulksms.username'))
            ->setPassword(config('services.nigeriabulksms.password'));
        $client = new Client($configuration);

        $sms = new TextMessage();
        $sms->sender = $message->getFrom();
        $sms->recipients = $message->getRecipients();
        $sms->body = $message->getContent();

        return $client->message->send($sms);
    }
}
