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

namespace App\Infrastructure\Serializer;

use App\Infrastructure\Export\JsonExporter;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ApiInputDeserializer
{
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        ?SerializerInterface $serializer = null,
        ?ValidatorInterface $validator = null
    ) {
        $this->serializer = $serializer ?? JsonExporter::createDefaultSerializer();
        $this->validator = $validator ?? Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    /**
     * @template T of object
     * @param class-string<T> $targetClass
     * @param string[] $groups
     * @return T
     */
    public function deserializeAndValidate(
        string $jsonPayload,
        string $targetClass,
        array $groups = []
    ) : object {
        if ('' === trim($jsonPayload)) {
            throw new ApiValidationException(
                'Request payload cannot be empty.',
                ['payload' => ['Request payload cannot be empty.']]
            );
        }

        $context = [] !== $groups ? ['groups' => $groups] : [];

        try {
            /** @var T $dto */
            $dto = $this->serializer->deserialize(
                $jsonPayload,
                $targetClass,
                JsonEncoder::FORMAT,
                $context
            );
        } catch (ExceptionInterface $e) {
            throw new ApiValidationException(
                'Malformed or invalid JSON payload: ' . $e->getMessage(),
                ['payload' => [$e->getMessage()]]
            );
        }

        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $field = $violation->getPropertyPath() ?: 'payload';
                $errors[$field][] = (string)$violation->getMessage();
            }

            throw new ApiValidationException('Validation failed for API input.', $errors);
        }

        return $dto;
    }
}
