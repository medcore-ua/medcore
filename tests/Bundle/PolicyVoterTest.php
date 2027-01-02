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

namespace App\Tests\Bundle;

use MedCore\Bundle\Security\PolicyVoter;
use MedCore\Core\Domain\Billing\BillingPolicy;
use MedCore\Core\Domain\User\User;
use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\RoleHierarchy;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

class PolicyVoterTest extends TestCase
{
    public function testVotesAccordingToTheCorePolicy() : void
    {
        $this->assertSame(VoterInterface::ACCESS_GRANTED, $this->vote('ROLE_BILLING', BillingPolicy::MANAGE));
        $this->assertSame(VoterInterface::ACCESS_DENIED, $this->vote('ROLE_NURSE', BillingPolicy::MANAGE));
        $this->assertSame(VoterInterface::ACCESS_ABSTAIN, $this->vote('ROLE_BILLING', 'SOMETHING_ELSE'));
    }

    private function vote(string $role, string $attribute) : int
    {
        $access = $this->createMock(AccessChecker::class);
        $access->method('isGranted')->willReturnCallback(
            static fn (string $wanted) : bool => in_array($wanted, RoleHierarchy::reachable([$role]), true)
        );

        $token = new UsernamePasswordToken(new User(), 'main', [$role]);

        return (new PolicyVoter([new BillingPolicy($access)]))->vote($token, null, [$attribute]);
    }
}
