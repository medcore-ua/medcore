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

class PatientInputDto
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['patient:write'])]
    public string $first_name = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['patient:write'])]
    public string $last_name = '';

    #[Assert\Length(max: 255)]
    #[Groups(['patient:write'])]
    public ?string $middle_name = null;

    #[Assert\NotBlank]
    #[Assert\Date]
    #[Groups(['patient:write'])]
    public string $birth_date = '';

    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['male', 'female', 'other'])]
    #[Groups(['patient:write'])]
    public string $gender = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['patient:write'])]
    public string $phone = '';

    #[Assert\Email]
    #[Assert\Length(max: 255)]
    #[Groups(['patient:write'])]
    public ?string $email = null;

    #[Groups(['patient:write'])]
    public ?string $address = null;
}
