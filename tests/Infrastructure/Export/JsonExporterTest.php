<?php

namespace Tests\Infrastructure\Export;

use MedCore\Core\Domain\Patient\Patient;
use App\Infrastructure\Export\JsonExporter;
use App\Infrastructure\Serializer\Normalizer\PatientNormalizer;
use DateTime;
use PHPUnit\Framework\TestCase;

class JsonExporterTest extends TestCase
{
    public function testGenerateReturnsValidJson() : void
    {
        $exporter = new JsonExporter();
        $data = ['name' => 'John', 'age' => 30];

        $json = $exporter->generate($data);

        $this->assertJson($json);
        $this->assertSame(json_encode($data, JSON_PRETTY_PRINT), $json);
    }

    public function testGenerateSerializesDomainModelsWithGroups() : void
    {
        $patient = (new Patient())
            ->setId(7)
            ->setFirstName('Тарас')
            ->setLastName('Бондар')
            ->setBirthDate(new DateTime('1985-03-10'))
            ->setGender('male')
            ->setPhone('+380671234567')
            ->setTaxId('9988776655');

        $exporter = new JsonExporter();

        $listJson = $exporter->generate($patient, [PatientNormalizer::GROUP_LIST]);
        $decodedList = json_decode($listJson, true);
        $this->assertIsArray($decodedList);
        $this->assertSame(7, $decodedList['id']);
        $this->assertSame('1985-03-10', $decodedList['birth_date']);
        $this->assertArrayNotHasKey('tax_id', $decodedList);

        $exportJson = $exporter->generate($patient, [PatientNormalizer::GROUP_EXPORT]);
        $decodedExport = json_decode($exportJson, true);
        $this->assertIsArray($decodedExport);
        $this->assertSame('9988776655', $decodedExport['tax_id']);
    }
}
