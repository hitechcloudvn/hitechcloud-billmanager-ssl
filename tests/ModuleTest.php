<?php

declare(strict_types=1);

namespace HiTechCloud\BillManager\Ssl\Tests;

use HiTechCloud\BillManager\Testing\ServiceModuleTestCase;

final class ModuleTest extends ServiceModuleTestCase
{
    protected function group(): string
    {
        return 'ssl';
    }

    protected function entry(): string
    {
        return dirname(__DIR__) . '/processing/pmhitechcloudssl';
    }
}
