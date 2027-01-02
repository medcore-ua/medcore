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

namespace App\Infrastructure\Serializer\Normalizer;

use MedCore\Core\Domain\Appointment\Appointment;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class AppointmentNormalizer implements NormalizerInterface
{
    public const GROUP_CALENDAR = 'appointment:calendar';
    public const GROUP_LIST = 'appointment:list';
    public const GROUP_DETAIL = 'appointment:detail';

    /**
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []) : array
    {
        if (! $data instanceof Appointment) {
            throw new InvalidArgumentException(sprintf('Expected instance of "%s".', Appointment::class));
        }

        $groups = $this->extractGroups($context);
        $isCalendarOnly = [self::GROUP_CALENDAR] === $groups;
        $includeDetail = [] === $groups || in_array(self::GROUP_DETAIL, $groups, true);

        $normalized = [
            'id' => $data->getId(),
            'start_time' => $data->getStartTime()?->format('Y-m-d H:i:s'),
            'end_time' => $data->getEndTime()?->format('Y-m-d H:i:s'),
            'status' => $data->getStatus(),
            'room_id' => $data->getRoomId(),
        ];

        if ($isCalendarOnly) {
            return $normalized;
        }

        $patient = $data->getPatient();
        $doctor = $data->getDoctor();

        $normalized['patient_id'] = $patient?->getId();
        $normalized['patient_name'] = null !== $patient
            ? trim(sprintf('%s %s', (string)$patient->getLastName(), (string)$patient->getFirstName()))
            : null;
        $normalized['doctor_id'] = $doctor?->getId();
        $normalized['doctor_name'] = null !== $doctor
            ? trim(sprintf('%s %s', (string)$doctor->getLastName(), (string)$doctor->getFirstName()))
            : null;

        if ($includeDetail) {
            $normalized['notes'] = $data->getNotes();
            $normalized['waitlist_id'] = $data->getWaitlistId();
            $normalized['ehealth_episode_id'] = $data->getEhealthEpisodeId();
            $normalized['created_at'] = $data->getCreatedAt()?->format(DATE_ATOM);
            $normalized['updated_at'] = $data->getUpdatedAt()?->format(DATE_ATOM);
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []) : bool
    {
        return $data instanceof Appointment;
    }

    /**
     * @return array<string, bool>
     */
    public function getSupportedTypes(?string $format) : array
    {
        return [
            Appointment::class => true,
        ];
    }

    /**
     * @param array<string, mixed> $context
     * @return string[]
     */
    private function extractGroups(array $context) : array
    {
        $groups = $context['groups'] ?? [];
        if (is_string($groups)) {
            return [$groups];
        }

        return is_array($groups) ? array_values($groups) : [];
    }
}
