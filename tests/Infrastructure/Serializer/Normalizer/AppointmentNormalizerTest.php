<?php

namespace App\Tests\Infrastructure\Serializer\Normalizer;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use MedCore\Core\Domain\User\User;
use App\Infrastructure\Serializer\Normalizer\AppointmentNormalizer;
use DateTime;
use PHPUnit\Framework\TestCase;
use stdClass;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;

class AppointmentNormalizerTest extends TestCase
{
    public function testSupportsNormalizationAndSupportedTypes() : void
    {
        $normalizer = new AppointmentNormalizer();

        $this->assertTrue($normalizer->supportsNormalization(new Appointment()));
        $this->assertFalse($normalizer->supportsNormalization(new stdClass()));
        $this->assertSame([Appointment::class => true], $normalizer->getSupportedTypes('json'));
    }

    public function testNormalizesAppointmentForCalendarListAndDetailGroups() : void
    {
        $patient = (new Patient())
            ->setId(15)
            ->setFirstName('Іван')
            ->setLastName('Шевченко');

        $doctor = (new User())
            ->setId(4)
            ->setFirstName('Марія')
            ->setLastName('Бойко');

        $appointment = (new Appointment())
            ->setId(101)
            ->setPatient($patient)
            ->setDoctor($doctor)
            ->setStartTime(new DateTime('2026-11-29 09:00:00'))
            ->setEndTime(new DateTime('2026-11-29 09:30:00'))
            ->setStatus('confirmed')
            ->setRoomId(3)
            ->setNotes('Консультація кардіолога')
            ->setWaitlistId(8)
            ->setEhealthEpisodeId('EP-900')
            ->setCreatedAt(new DateTime('2026-11-28T12:00:00+02:00'))
            ->setUpdatedAt(new DateTime('2026-11-28T12:30:00+02:00'));

        $normalizer = new AppointmentNormalizer();

        $calendarView = $normalizer->normalize(
            $appointment,
            'json',
            ['groups' => AppointmentNormalizer::GROUP_CALENDAR]
        );
        $this->assertSame(101, $calendarView['id']);
        $this->assertSame('2026-11-29 09:00:00', $calendarView['start_time']);
        $this->assertSame(3, $calendarView['room_id']);
        $this->assertArrayNotHasKey('patient_name', $calendarView);
        $this->assertArrayNotHasKey('notes', $calendarView);

        $listView = $normalizer->normalize(
            $appointment,
            'json',
            ['groups' => [AppointmentNormalizer::GROUP_LIST]]
        );
        $this->assertSame(15, $listView['patient_id']);
        $this->assertSame('Шевченко Іван', $listView['patient_name']);
        $this->assertSame(4, $listView['doctor_id']);
        $this->assertSame('Бойко Марія', $listView['doctor_name']);
        $this->assertArrayNotHasKey('notes', $listView);

        $detailView = $normalizer->normalize($appointment, 'json', []);
        $this->assertSame('Консультація кардіолога', $detailView['notes']);
        $this->assertSame(8, $detailView['waitlist_id']);
        $this->assertSame('EP-900', $detailView['ehealth_episode_id']);
        $this->assertNotNull($detailView['created_at']);

        $unassignedView = $normalizer->normalize(new Appointment(), 'json', []);
        $this->assertNull($unassignedView['patient_id']);
        $this->assertNull($unassignedView['patient_name']);
        $this->assertNull($unassignedView['doctor_id']);
        $this->assertNull($unassignedView['doctor_name']);
    }

    public function testThrowsWhenSubjectIsNotAppointment() : void
    {
        $normalizer = new AppointmentNormalizer();

        $this->expectException(InvalidArgumentException::class);

        $normalizer->normalize(new stdClass());
    }
}
