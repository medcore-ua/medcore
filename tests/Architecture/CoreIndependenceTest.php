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

namespace App\Tests\Architecture;

use PHPUnit\Framework\TestCase;

class CoreIndependenceTest extends TestCase
{
    public function testCoreDoesNotImportAFrameworkOrTheHostApplication() : void
    {
        $forbidden = '/^use\s+(App|Illuminate|MedCore\\\\(Bundle|Bridge)|Doctrine\\\\Bundle|Symfony\\\\Bundle'
            . '|Symfony\\\\Component\\\\(HttpKernel|HttpFoundation|DependencyInjection|Security|Messenger|EventDispatcher))\\\\/m';

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(__DIR__ . '/../../packages/medcore-core/src', \FilesystemIterator::SKIP_DOTS)
        );

        $checked = 0;
        foreach ($files as $file) {
            $this->assertDoesNotMatchRegularExpression($forbidden, file_get_contents($file->getPathname()), $file->getPathname());
            $checked++;
        }

        $this->assertGreaterThan(100, $checked);
    }
}
