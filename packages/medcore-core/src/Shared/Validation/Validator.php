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

namespace MedCore\Core\Shared\Validation;

use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;

class Validator
{
    private array $errors = [];

    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function validate(array $data, array $rules) : bool
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule) {
                $value = $data[$field] ?? null;
                if (str_starts_with($rule, 'unique:')) {
                    $this->validateUnique($field, $value, substr($rule, 7));
                    continue;
                }

                $message = $this->validateRule($field, $value, $rule);
                if (null !== $message) {
                    $this->addError($field, $message);
                }
            }
        }

        return ! $this->hasErrors();
    }

    private function validateRule(string $field, mixed $value, string $rule) : ?string
    {
        if ('required' === $rule) {
            if (null === $value || false === $value || '' === $value || [] === $value) {
                return "Поле '{$field}' обов'язкове для заповнення.";
            }
            return null;
        }

        if ('array' === $rule) {
            return is_array($value) ? null : "Поле '{$field}' повинно бути масивом.";
        }

        if (str_starts_with($rule, 'in:')) {
            $options = explode(',', substr($rule, 3));
            return in_array((string)$value, $options, true)
                ? null
                : "Поле '{$field}' повинно мати одне зі значень: " . implode(', ', $options) . '.';
        }

        if (str_starts_with($rule, 'min:')) {
            $minimum = (int)substr($rule, 4);
            $length = $this->stringLength($value);
            return null === $length || $length >= $minimum
                ? null
                : "Поле '{$field}' повинно містити не менше {$minimum} символів.";
        }

        if (str_starts_with($rule, 'max:')) {
            $maximum = (int)substr($rule, 4);
            $length = $this->stringLength($value);
            return null === $length || $length <= $maximum
                ? null
                : "Поле '{$field}' повинно містити не більше {$maximum} символів.";
        }

        if (null === $value || '' === $value) {
            return null;
        }

        if ('email' === $rule) {
            return is_string($value) && false !== filter_var($value, FILTER_VALIDATE_EMAIL)
                ? null
                : "Поле '{$field}' повинно містити дійсну електронну адресу.";
        }

        if ('date' === $rule) {
            return $this->matchesDateFormat($value, 'Y-m-d')
                ? null
                : "Поле '{$field}' повинно містити дійсну дату.";
        }

        if ('datetime' === $rule) {
            return $this->matchesDateFormat($value, 'Y-m-d H:i:s')
                || $this->matchesDateFormat($value, 'Y-m-d H:i')
                ? null
                : "Поле '{$field}' повинно містити дійсні дату та час.";
        }

        if ('numeric' === $rule) {
            return is_scalar($value) && 1 === preg_match('/^[0-9]+(\.[0-9]+)?$/', (string)$value)
                ? null
                : "Поле '{$field}' повинно бути числом.";
        }

        if (str_starts_with($rule, 'min_value:')) {
            $minimum = (float)substr($rule, 10);
            return is_numeric($value) && (float)$value >= $minimum
                ? null
                : "Поле '{$field}' повинно бути не менше {$minimum}.";
        }

        if (str_starts_with($rule, 'max_value:')) {
            $maximum = (float)substr($rule, 10);
            return is_numeric($value) && (float)$value <= $maximum
                ? null
                : "Поле '{$field}' повинно бути не більше {$maximum}.";
        }

        return null;
    }

    private function validateUnique(string $field, mixed $value, string $parameters) : void
    {
        if (null === $value || '' === $value) {
            return;
        }

        $parts = explode(',', $parameters);
        $table = $parts[0] ?? '';
        $column = $parts[1] ?? $field;
        $whereColumn = null;
        $whereValue = null;
        $ignoreColumn = null;
        $ignoreValue = null;

        if (count($parts) >= 4) {
            $whereColumn = $parts[2];
            $whereValue = $parts[3];
            if (count($parts) >= 6) {
                $ignoreColumn = $parts[4];
                $ignoreValue = $parts[5];
            }
        } elseif (isset($parts[2]) && '' !== $parts[2]) {
            $ignoreColumn = 'id';
            $ignoreValue = $parts[2];
        }

        $connection = $this->entityManager->getConnection();
        $sql = 'SELECT COUNT(*) FROM ' . $this->quoteIdentifier($connection, $table)
            . ' WHERE ' . $this->quoteIdentifier($connection, $column) . ' = :value';
        $parameters = ['value' => $value];

        if (null !== $whereColumn) {
            $sql .= ' AND ' . $this->quoteIdentifier($connection, $whereColumn) . ' = :where_value';
            $parameters['where_value'] = $whereValue;
        }

        if (null !== $ignoreColumn && null !== $ignoreValue) {
            $sql .= ' AND ' . $this->quoteIdentifier($connection, $ignoreColumn) . ' != :ignore_value';
            $parameters['ignore_value'] = $ignoreValue;
        }

        if ($connection->executeQuery($sql, $parameters)->fetchOne() > 0) {
            $this->addError($field, "Значення поля '{$field}' вже існує.");
        }
    }

    private function quoteIdentifier(object $connection, string $identifier) : string
    {
        $parts = explode('.', $identifier);
        foreach ($parts as $part) {
            if (1 !== preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $part)) {
                throw new InvalidArgumentException('Invalid SQL identifier in unique validation rule.');
            }
        }

        $quotedParts = [];
        foreach ($parts as $part) {
            $quotedParts[] = $connection->quoteIdentifier($part);
        }

        return implode('.', $quotedParts);
    }

    private function stringLength(mixed $value) : ?int
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $string = (string)$value;
        $length = preg_match_all('/./us', $string, $matches);
        return false === $length ? strlen($string) : $length;
    }

    private function matchesDateFormat(mixed $value, string $format) : bool
    {
        if (! is_string($value)) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat('!' . $format, $value);
        $errors = \DateTimeImmutable::getLastErrors();

        return false !== $date
            && $date->format($format) === $value
            && (false === $errors || (0 === $errors['warning_count'] && 0 === $errors['error_count']));
    }

    public function addError(string $field, string $message) : void
    {
        $this->errors[$field][] = $message;
    }

    public function hasErrors() : bool
    {
        return ! empty($this->errors);
    }

    public function getErrors() : array
    {
        return $this->errors;
    }
}
