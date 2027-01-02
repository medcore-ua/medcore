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

use MedCore\Core\Domain\Patient\Patient;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class PatientNormalizer implements NormalizerInterface
{
    public const GROUP_LIST = 'patient:list';
    public const GROUP_DETAIL = 'patient:detail';
    public const GROUP_EXPORT = 'patient:export';

    /**
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []) : array
    {
        if (! $data instanceof Patient) {
            throw new InvalidArgumentException(sprintf('Expected instance of "%s".', Patient::class));
        }

        $groups = $this->extractGroups($context);
        $includeDetail = [] === $groups
            || in_array(self::GROUP_DETAIL, $groups, true)
            || in_array(self::GROUP_EXPORT, $groups, true);

        $fullNameParts = array_filter([
            $data->getLastName(),
            $data->getFirstName(),
            $data->getMiddleName(),
        ], static fn (?string $part) : bool => null !== $part && '' !== $part);

        $normalized = [
            'id' => $data->getId(),
            'first_name' => $data->getFirstName(),
            'last_name' => $data->getLastName(),
            'middle_name' => $data->getMiddleName(),
            'full_name' => implode(' ', $fullNameParts),
            'birth_date' => $data->getBirthDate()?->format('Y-m-d'),
            'gender' => $data->getGender(),
            'phone' => $data->getPhone(),
            'email' => $data->getEmail(),
            'status' => $data->getStatus(),
        ];

        if ($includeDetail) {
            $normalized['address'] = $data->getAddress();
            $normalized['tax_id'] = $data->getTaxId();
            $normalized['document_id'] = $data->getDocumentId();
            $normalized['marital_status'] = $data->getMaritalStatus();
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
        return $data instanceof Patient;
    }

    /**
     * @return array<string, bool>
     */
    public function getSupportedTypes(?string $format) : array
    {
        return [
            Patient::class => true,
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
