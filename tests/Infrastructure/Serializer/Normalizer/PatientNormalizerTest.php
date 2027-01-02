<?php

namespace App\Tests\Infrastructure\Serializer\Normalizer;

use MedCore\Core\Domain\Patient\Patient;
use App\Infrastructure\Serializer\Normalizer\PatientNormalizer;
use DateTime;
use PHPUnit\Framework\TestCase;
use stdClass;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;

class PatientNormalizerTest extends TestCase
{
    public function testSupportsNormalizationAndSupportedTypes() : void
    {
        $normalizer = new PatientNormalizer();

        $this->assertTrue($normalizer->supportsNormalization(new Patient()));
        $this->assertFalse($normalizer->supportsNormalization(new stdClass()));
        $this->assertSame([Patient::class => true], $normalizer->getSupportedTypes('json'));
    }

    public function testNormalizesPatientForListAndDetailGroups() : void
    {
        $patient = (new Patient())
            ->setId(12)
            ->setFirstName('Олена')
            ->setLastName('Коваленко')
            ->setMiddleName('Іванівна')
            ->setBirthDate(new DateTime('1990-05-14'))
            ->setGender('female')
            ->setPhone('+380501112233')
            ->setEmail('olena@example.com')
            ->setAddress('м. Київ, вул. Хрещатик, 1')
            ->setTaxId('1234567890')
            ->setDocumentId('AA123456')
            ->setMaritalStatus('married')
            ->setStatus('active')
            ->setCreatedAt(new DateTime('2026-11-28T10:00:00+02:00'))
            ->setUpdatedAt(new DateTime('2026-11-28T11:00:00+02:00'));

        $normalizer = new PatientNormalizer();

        $listView = $normalizer->normalize($patient, 'json', ['groups' => PatientNormalizer::GROUP_LIST]);
        $this->assertSame(12, $listView['id']);
        $this->assertSame('Коваленко Олена Іванівна', $listView['full_name']);
        $this->assertSame('1990-05-14', $listView['birth_date']);
        $this->assertArrayNotHasKey('tax_id', $listView);
        $this->assertArrayNotHasKey('document_id', $listView);
        $this->assertArrayNotHasKey('address', $listView);

        $detailView = $normalizer->normalize($patient, 'json', ['groups' => [PatientNormalizer::GROUP_DETAIL]]);
        $this->assertSame('1234567890', $detailView['tax_id']);
        $this->assertSame('AA123456', $detailView['document_id']);
        $this->assertSame('м. Київ, вул. Хрещатик, 1', $detailView['address']);
        $this->assertSame('married', $detailView['marital_status']);
        $this->assertNotNull($detailView['created_at']);
    }

    public function testThrowsWhenSubjectIsNotPatient() : void
    {
        $normalizer = new PatientNormalizer();

        $this->expectException(InvalidArgumentException::class);

        $normalizer->normalize(new stdClass());
    }
}
