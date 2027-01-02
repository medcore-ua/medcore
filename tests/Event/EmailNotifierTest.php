<?php

namespace App\Tests\Event;

use MedCore\Core\Event\Listener\EmailNotifier;
use MedCore\Core\Event\NotificationRequestedEvent;
use MedCore\Core\Message\SendEmailNotification;
use PHPUnit\Framework\TestCase;
use MedCore\Core\Contract\MessageDispatcher;

class EmailNotifierTest extends TestCase
{
    public function testDispatchesEmailMessageForEmailNotifications() : void
    {
        $bus = $this->createMock(MessageDispatcher::class);
        $bus->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(static function (object $message) : bool {
                return $message instanceof SendEmailNotification
                    && 'doctor@medcore.pp.ua' === $message->recipient
                    && 'New appointment' === $message->body;
            }));

        (new EmailNotifier($bus))->onNotificationRequested(
            new NotificationRequestedEvent('email', 'doctor@medcore.pp.ua', 'New appointment')
        );
    }

    public function testIgnoresNonEmailNotifications() : void
    {
        $bus = $this->createMock(MessageDispatcher::class);
        $bus->expects($this->never())->method('dispatch');

        (new EmailNotifier($bus))->onNotificationRequested(
            new NotificationRequestedEvent('sms', '+380501234567', 'New appointment')
        );
    }
}
