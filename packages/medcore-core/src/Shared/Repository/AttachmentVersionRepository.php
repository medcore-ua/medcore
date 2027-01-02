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

namespace MedCore\Core\Shared\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use MedCore\Core\Entity\AttachmentVersion;

class AttachmentVersionRepository extends EntityRepository
{
    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct($entityManager, $entityManager->getClassMetadata(AttachmentVersion::class));
    }

    public function getVersionsForAttachment(int $attachmentId) : array
    {
        return $this->createQueryBuilder('v')
            ->where('v.attachment = :attachment_id')
            ->orderBy('v.version_number', 'DESC')
            ->setParameter('attachment_id', $attachmentId)
            ->getQuery()
            ->getResult();
    }

    public function getVersion(int $attachmentId, int $versionNumber) : ?AttachmentVersion
    {
        return $this->createQueryBuilder('v')
            ->where('v.attachment = :attachment_id')
            ->andWhere('v.version_number = :version_number')
            ->setParameter('attachment_id', $attachmentId)
            ->setParameter('version_number', $versionNumber)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getMaxVersionNumber(int $attachmentId) : int
    {
        $result = $this->createQueryBuilder('v')
            ->select('MAX(v.version_number)')
            ->where('v.attachment = :attachment_id')
            ->setParameter('attachment_id', $attachmentId)
            ->getQuery()
            ->getSingleScalarResult();

        return null !== $result ? (int)$result : 0;
    }

    public function save(AttachmentVersion $version) : void
    {
        $this->getEntityManager()->persist($version);
        $this->getEntityManager()->flush();
    }
}
