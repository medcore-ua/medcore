<?php

namespace App\Tests\MessageHandler;

use MedCore\Core\Message\SendEmailNotification;
use MedCore\Bundle\MessageHandler\SendEmailNotificationHandler;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Exception\UnrecoverableMessageHandlingException;
use Symfony\Component\Mime\Email;

class SendEmailNotificationHandlerTest extends TestCase
{
    public function testSendsPlainTextEmail() : void
    {
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->once())
            ->method('send')
            ->with($this->callback(static function (Email $email) : bool {
                return 'no-reply@medcore.pp.ua' === $email->getFrom()[0]->getAddress()
                    && 'doctor@medcore.pp.ua' === $email->getTo()[0]->getAddress()
                    && 'Notification' === $email->getSubject()
                    && 'New appointment' === $email->getTextBody();
            }));

        $handler = new SendEmailNotificationHandler($mailer, 'no-reply@medcore.pp.ua');
        $handler(new SendEmailNotification('doctor@medcore.pp.ua', 'Notification', 'New appointment'));
    }

    public function testInvalidRecipientIsNotRetried() : void
    {
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->never())->method('send');

        $handler = new SendEmailNotificationHandler($mailer, 'no-reply@medcore.pp.ua');

        $this->expectException(UnrecoverableMessageHandlingException::class);
        $handler(new SendEmailNotification('not-an-email', 'Notification', 'Hello'));
    }

    public function testTransportFailurePropagatesSoTheMessageIsRetried() : void
    {
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->method('send')->willThrowException(new TransportException('SMTP is down'));

        $handler = new SendEmailNotificationHandler($mailer, 'no-reply@medcore.pp.ua');

        $this->expectException(TransportException::class);
        $handler(new SendEmailNotification('doctor@medcore.pp.ua', 'Notification', 'Hello'));
    }
}
