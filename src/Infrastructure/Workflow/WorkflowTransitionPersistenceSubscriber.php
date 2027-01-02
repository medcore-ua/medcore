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

namespace App\Infrastructure\Workflow;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use MedCore\Core\Event\EntityChangedEvent;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class WorkflowTransitionPersistenceSubscriber implements EventSubscriberInterface
{
    private EntityManagerInterface $entityManager;
    private ?EventDispatcherInterface $eventDispatcher;

    public function __construct(
        EntityManagerInterface $entityManager,
        ?EventDispatcherInterface $eventDispatcher = null
    ) {
        $this->entityManager = $entityManager;
        $this->eventDispatcher = $eventDispatcher;
    }

    public static function getSubscribedEvents() : array
    {
        return [
            'workflow.patient_treatment.completed' => 'onTransitionCompleted',
            'workflow.appointment_approval.completed' => 'onTransitionCompleted',
        ];
    }

    public function onTransitionCompleted(CompletedEvent $event) : void
    {
        $subject = $event->getSubject();
        $transition = $event->getTransition();
        $froms = $transition->getFroms();
        $previousState = $froms[0] ?? null;

        if ($subject instanceof Patient) {
            $subject->setUpdatedAt(new DateTime());
            $this->entityManager->persist($subject);
            $this->entityManager->flush();

            $this->eventDispatcher?->dispatch(new EntityChangedEvent(
                'patient',
                (int)$subject->getId(),
                'update',
                ['status' => $previousState],
                ['status' => $subject->getStatus(), 'transition' => $transition->getName()]
            ));

            return;
        }

        if ($subject instanceof Appointment) {
            $subject->setUpdatedAt(new DateTime());
            $this->entityManager->persist($subject);
            $this->entityManager->flush();

            $this->eventDispatcher?->dispatch(new EntityChangedEvent(
                'appointment',
                (int)$subject->getId(),
                'update',
                ['status' => $previousState],
                ['status' => $subject->getStatus(), 'transition' => $transition->getName()]
            ));
        }
    }
}
