<?php

declare(strict_types=1);

namespace NpdFields\Migrations;

use Atro\Core\Migration\Base;

class V1Dot0Dot4 extends Base
{
    public function getMigrationDateTime(): ?\DateTime
    {
        return new \DateTime('2026-11-30 10:40:00');
    }

    public function up(): void
    {
        $pdo = $this->getPDO();
        $userId = $pdo->query("SELECT id FROM \"user\" WHERE user_name = 'admin' AND deleted = false LIMIT 1")->fetchColumn();
        if ($userId === false) {
            $userId = $pdo->query("SELECT id FROM \"user\" WHERE deleted = false ORDER BY created_at LIMIT 1")->fetchColumn();
        }
        if ($userId === false) {
            return;
        }

        $data = json_encode([
            'condition' => 'and',
            'rules' => [
                [
                    'type' => 'and',
                    'value' => [
                        [
                            'type' => 'or',
                            'value' => [
                                ['attribute' => 'npdStage', 'type' => 'in', 'value' => ['handedOver', 'postLaunchReview']],
                                ['attribute' => 'status', 'type' => 'equals', 'value' => 'ready'],
                            ],
                        ],
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $statement = $pdo->prepare(
            'INSERT INTO saved_search (id, name, data, user_id, entity_type, is_public, deleted) '
            . 'VALUES (:id, :name, :data, :user, :entity, true, false)'
        );
        $statement->execute([
            ':id' => 'npd-production-products',
            ':name' => 'NPD — In production',
            ':data' => $data,
            ':user' => (string) $userId,
            ':entity' => 'Product',
        ]);
    }
}
