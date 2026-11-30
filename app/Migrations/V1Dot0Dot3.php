<?php

declare(strict_types=1);

namespace NpdFields\Migrations;

use Atro\Core\Migration\Base;

class V1Dot0Dot3 extends Base
{
    public function getMigrationDateTime(): ?\DateTime
    {
        return new \DateTime('2026-11-30 08:15:00');
    }

    public function up(): void
    {
        $schema = $this->getCurrentSchema();
        if (!$schema->hasTable('product')) {
            return;
        }

        $table = $schema->getTable('product');
        if (!$table->hasColumn('npd_stage_before_hold')) {
            $this->getPDO()->exec('ALTER TABLE product ADD COLUMN npd_stage_before_hold VARCHAR(255) DEFAULT NULL');
        }
    }
}
