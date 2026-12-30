<?php

namespace Database\Seeders;

use App\Models\MktIkatan2027RewardMatrix;
use App\Models\MktIkatan2027Tier;
use Illuminate\Database\Seeder;

class ProgramIkatan2027SkemaSeeder extends Seeder
{
    public function run(): void
    {
        $kodeProgram = config('programikatan2027.kode_program_default', 'PRIK271');
        $baselineTiers = config('programikatan2027.baseline_tiers', []);
        $rewardMatrix = config('programikatan2027.reward_matrix', []);

        foreach ($baselineTiers as $tierKe => $tier) {
            MktIkatan2027Tier::updateOrCreate(
                [
                    'kode_program' => $kodeProgram,
                    'tier_ke' => (int) $tierKe,
                ],
                [
                    'label' => $tier['label'],
                    'min_omzet' => (int) $tier['min'],
                    'max_omzet' => $tier['max'] !== null ? (int) $tier['max'] : null,
                    'is_new_outlet' => ((int) $tierKe === 0),
                ]
            );
        }

        foreach ($rewardMatrix as $tierKe => $growthMap) {
            foreach ($growthMap as $growthTarget => $reward) {
                MktIkatan2027RewardMatrix::updateOrCreate(
                    [
                        'kode_program' => $kodeProgram,
                        'tier_ke' => (int) $tierKe,
                        'growth_target' => (int) $growthTarget,
                    ],
                    [
                        'reward' => (int) $reward,
                    ]
                );
            }
        }
    }
}
