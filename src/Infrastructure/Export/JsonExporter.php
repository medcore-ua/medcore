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

namespace App\Infrastructure\Export;

use App\Infrastructure\Serializer\Normalizer\AppointmentNormalizer;
use App\Infrastructure\Serializer\Normalizer\PatientNormalizer;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;

class JsonExporter
{
    private SerializerInterface $serializer;

    public function __construct(?SerializerInterface $serializer = null)
    {
        $this->serializer = $serializer ?? self::createDefaultSerializer();
    }

    /**
     * @param array<mixed>|object $data
     * @param string[] $groups
     */
    public function generate(array|object $data, array $groups = []) : string
    {
        $context = [
            JsonEncode::OPTIONS => JSON_PRETTY_PRINT,
        ];

        if ([] !== $groups) {
            $context['groups'] = $groups;
        }

        return $this->serializer->serialize($data, JsonEncoder::FORMAT, $context);
    }

    public static function createDefaultSerializer() : SerializerInterface
    {
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());

        return new Serializer(
            [
                new PatientNormalizer(),
                new AppointmentNormalizer(),
                new DateTimeNormalizer(),
                new ObjectNormalizer($classMetadataFactory),
            ],
            [
                new JsonEncoder(),
            ]
        );
    }
}
