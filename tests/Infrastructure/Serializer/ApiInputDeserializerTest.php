<?php

namespace App\Tests\Infrastructure\Serializer;

use App\Infrastructure\Serializer\ApiInputDeserializer;
use App\Infrastructure\Serializer\ApiValidationException;
use App\Infrastructure\Serializer\Dto\AppointmentInputDto;
use App\Infrastructure\Serializer\Dto\PatientInputDto;
use PHPUnit\Framework\TestCase;

class ApiInputDeserializerTest extends TestCase
{
    public function testDeserializesAndValidatesPatientAndAppointmentDtos() : void
    {
        $deserializer = new ApiInputDeserializer();

        $patientPayload = json_encode([
            'first_name' => 'Андрій',
            'last_name' => 'Мельник',
            'birth_date' => '1992-07-21',
            'gender' => 'male',
            'phone' => '+380509998877',
            'email' => 'andrii@example.com',
        ], JSON_THROW_ON_ERROR);

        $patientDto = $deserializer->deserializeAndValidate(
            $patientPayload,
            PatientInputDto::class,
            ['patient:write']
        );

        $this->assertInstanceOf(PatientInputDto::class, $patientDto);
        $this->assertSame('Андрій', $patientDto->first_name);
        $this->assertSame('Мельник', $patientDto->last_name);
        $this->assertSame('1992-07-21', $patientDto->birth_date);

        $appointmentPayload = json_encode([
            'patient_id' => 10,
            'doctor_id' => 3,
            'start_time' => '2026-11-30 10:00:00',
            'end_time' => '2026-11-30 10:30:00',
            'status' => 'confirmed',
            'room_id' => 2,
        ], JSON_THROW_ON_ERROR);

        $appointmentDto = $deserializer->deserializeAndValidate(
            $appointmentPayload,
            AppointmentInputDto::class,
            ['appointment:write']
        );

        $this->assertInstanceOf(AppointmentInputDto::class, $appointmentDto);
        $this->assertSame(10, $appointmentDto->patient_id);
        $this->assertSame(3, $appointmentDto->doctor_id);
        $this->assertSame('confirmed', $appointmentDto->status);
    }

    public function testThrowsApiValidationExceptionOnEmptyPayload() : void
    {
        $deserializer = new ApiInputDeserializer();

        try {
            $deserializer->deserializeAndValidate('   ', PatientInputDto::class);
            $this->fail('Expected ApiValidationException was not thrown.');
        } catch (ApiValidationException $e) {
            $this->assertSame('Request payload cannot be empty.', $e->getMessage());
            $this->assertArrayHasKey('payload', $e->getErrors());
        }
    }

    public function testThrowsApiValidationExceptionOnMalformedJson() : void
    {
        $deserializer = new ApiInputDeserializer();

        try {
            $deserializer->deserializeAndValidate('{invalid-json', PatientInputDto::class);
            $this->fail('Expected ApiValidationException was not thrown.');
        } catch (ApiValidationException $e) {
            $this->assertStringContainsString('Malformed or invalid JSON payload', $e->getMessage());
            $this->assertArrayHasKey('payload', $e->getErrors());
        }
    }

    public function testThrowsApiValidationExceptionWithFieldErrorsOnInvalidData() : void
    {
        $deserializer = new ApiInputDeserializer();

        $invalidPayload = json_encode([
            'first_name' => '',
            'last_name' => 'Мельник',
            'birth_date' => 'not-a-date',
            'gender' => 'invalid',
            'phone' => '+380509998877',
            'email' => 'not-an-email',
        ], JSON_THROW_ON_ERROR);

        try {
            $deserializer->deserializeAndValidate($invalidPayload, PatientInputDto::class);
            $this->fail('Expected ApiValidationException was not thrown.');
        } catch (ApiValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('first_name', $errors);
            $this->assertArrayHasKey('birth_date', $errors);
            $this->assertArrayHasKey('gender', $errors);
            $this->assertArrayHasKey('email', $errors);
        }
    }
}
