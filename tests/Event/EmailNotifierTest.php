<?php

namespace App\Tests\Event;

use App\Event\Listener\EmailNotifier;
use App\Event\NotificationRequestedEvent;
use App\Message\SendEmailNotification;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

class EmailNotifierTest extends TestCase
{
    public function testDispatchesEmailMessageForEmailNotifications() : void
    {
        $bus = $this->createMock(MessageBusInterface::class);
        $bus->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(static function (object $message) : bool {
                return $message instanceof SendEmailNotification
                    && 'doctor@medcore.pp.ua' === $message->recipient
                    && 'New appointment' === $message->body;
            }))
            ->willReturnCallback(static fn (object $message) => new Envelope($message));

        (new EmailNotifier($bus))->onNotificationRequested(
            new NotificationRequestedEvent('email', 'doctor@medcore.pp.ua', 'New appointment')
        );
    }

    public function testIgnoresNonEmailNotifications() : void
    {
        $bus = $this->createMock(MessageBusInterface::class);
        $bus->expects($this->never())->method('dispatch');

        (new EmailNotifier($bus))->onNotificationRequested(
            new NotificationRequestedEvent('sms', '+380501234567', 'New appointment')
        );
    }
}
