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

namespace MedCore\Core\Domain\Appointment;

use MedCore\Core\Domain\Patient\Patient;
use MedCore\Core\Domain\User\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AppointmentRepository::class)]
#[ORM\Table(name: 'appointments')]
class Appointment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['appointment:list', 'appointment:detail', 'appointment:calendar'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(name: 'patient_id', referencedColumnName: 'id', nullable: false)]
    #[Groups(['appointment:list', 'appointment:detail'])]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'doctor_id', referencedColumnName: 'id', nullable: false)]
    #[Groups(['appointment:list', 'appointment:detail'])]
    private ?User $doctor = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['appointment:list', 'appointment:detail', 'appointment:calendar'])]
    private ?\DateTimeInterface $start_time = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Groups(['appointment:list', 'appointment:detail', 'appointment:calendar'])]
    private ?\DateTimeInterface $end_time = null;

    #[ORM\Column(length: 50, options: ['default' => 'created'])]
    #[Groups(['appointment:list', 'appointment:detail', 'appointment:calendar'])]
    private string $status = 'created';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['appointment:detail'])]
    private ?string $notes = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    #[Groups(['appointment:detail'])]
    private ?int $waitlist_id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    #[Groups(['appointment:list', 'appointment:detail', 'appointment:calendar'])]
    private ?int $room_id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['appointment:detail'])]
    private ?string $ehealth_episode_id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['appointment:detail'])]
    private ?\DateTimeInterface $created_at = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['appointment:detail'])]
    private ?\DateTimeInterface $updated_at = null;

    public function getId() : ?int
    {
        return $this->id;
    }

    public function getPatient() : ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient) : static
    {
        $this->patient = $patient;
        return $this;
    }

    public function getDoctor() : ?User
    {
        return $this->doctor;
    }

    public function setDoctor(?User $doctor) : static
    {
        $this->doctor = $doctor;
        return $this;
    }

    public function getStartTime() : ?\DateTimeInterface
    {
        return $this->start_time;
    }

    public function setStartTime(\DateTimeInterface $startTime) : static
    {
        $this->start_time = $startTime;
        return $this;
    }

    public function getEndTime() : ?\DateTimeInterface
    {
        return $this->end_time;
    }

    public function setEndTime(\DateTimeInterface $endTime) : static
    {
        $this->end_time = $endTime;
        return $this;
    }

    public function getStatus() : string
    {
        return $this->status;
    }

    public function setStatus(string $status) : static
    {
        $this->status = $status;
        return $this;
    }

    public function getNotes() : ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes) : static
    {
        $this->notes = $notes;
        return $this;
    }

    public function getWaitlistId() : ?int
    {
        return $this->waitlist_id;
    }

    public function setWaitlistId(?int $waitlistId) : static
    {
        $this->waitlist_id = $waitlistId;
        return $this;
    }

    public function getRoomId() : ?int
    {
        return $this->room_id;
    }

    public function setRoomId(?int $roomId) : static
    {
        $this->room_id = $roomId;
        return $this;
    }

    public function getCreatedAt() : ?\DateTimeInterface
    {
        return $this->created_at;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt) : static
    {
        $this->created_at = $createdAt;
        return $this;
    }

    public function getUpdatedAt() : ?\DateTimeInterface
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt) : static
    {
        $this->updated_at = $updatedAt;
        return $this;
    }

    public function setId(?int $id) : self
    {
        $this->id = $id;
        return $this;
    }

    public function getEhealthEpisodeId() : ?string
    {
        return $this->ehealth_episode_id;
    }

    public function setEhealthEpisodeId(?string $ehealth_episode_id) : self
    {
        $this->ehealth_episode_id = $ehealth_episode_id;
        return $this;
    }
}
