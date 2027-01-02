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

namespace MedCore\Bridge\Laravel;

use Illuminate\Contracts\Bus\Dispatcher;
use InvalidArgumentException;
use MedCore\Bridge\Laravel\Jobs\HandleCalculateKpis;
use MedCore\Bridge\Laravel\Jobs\SendEmailJob;
use MedCore\Core\Contract\MessageDispatcher;
use MedCore\Core\Message\CalculateKpis;
use MedCore\Core\Message\SendEmailNotification;

final class LaravelMessageDispatcher implements MessageDispatcher
{
    public function __construct(private readonly Dispatcher $bus)
    {
    }

    public function dispatch(object $message) : void
    {
        $this->bus->dispatch(match (true) {
            $message instanceof SendEmailNotification => new SendEmailJob($message),
            $message instanceof CalculateKpis => new HandleCalculateKpis($message),
            default => throw new InvalidArgumentException(sprintf('Unsupported message %s.', $message::class)),
        });
    }
}
