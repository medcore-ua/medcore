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

namespace App\Infrastructure\Serializer\Dto;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class AppointmentInputDto
{
    #[Assert\Positive]
    #[Groups(['appointment:write'])]
    public int $patient_id = 0;

    #[Assert\Positive]
    #[Groups(['appointment:write'])]
    public int $doctor_id = 0;

    #[Assert\NotBlank]
    #[Groups(['appointment:write'])]
    public string $start_time = '';

    #[Assert\NotBlank]
    #[Groups(['appointment:write'])]
    public string $end_time = '';

    #[Assert\Choice(choices: ['scheduled', 'confirmed', 'completed', 'cancelled'])]
    #[Groups(['appointment:write'])]
    public string $status = 'scheduled';

    #[Groups(['appointment:write'])]
    public ?string $notes = null;

    #[Assert\Positive]
    #[Groups(['appointment:write'])]
    public ?int $room_id = null;
}
