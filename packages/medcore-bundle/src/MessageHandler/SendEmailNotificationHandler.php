<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
 *  |_| |_| |_|\___|\__,_|\___\___/|_|  \___|      \__,_|\__,_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author MedCore Ukraine
 * @link https://medcore.pp.ua/
 *
 *
 */

namespace MedCore\Bundle\MessageHandler;

use MedCore\Core\Message\SendEmailNotification;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\Exception\UnrecoverableMessageHandlingException;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Exception\RfcComplianceException;

#[AsMessageHandler]
final class SendEmailNotificationHandler
{
    public function __construct(
        private readonly MailerInterface $mailer,
        #[Autowire('%env(MAIL_FROM)%')]
        private readonly string $fromAddress
    ) {
    }

    public function __invoke(SendEmailNotification $message) : void
    {
        try {
            $email = (new Email())
                ->from($this->fromAddress)
                ->to($message->recipient)
                ->subject($message->subject)
                ->text($message->body);
        } catch (RfcComplianceException $exception) {
            // An invalid address will never become valid, so do not retry.
            throw new UnrecoverableMessageHandlingException(
                sprintf('Invalid email address "%s".', $message->recipient),
                0,
                $exception
            );
        }

        // Transport errors propagate and trigger the retry strategy.
        $this->mailer->send($email);
    }
}
