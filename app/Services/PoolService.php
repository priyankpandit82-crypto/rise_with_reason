<?php

namespace App\Services;

use App\Models\MemberDetail;
use App\Models\PoolMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Global Single-Leg Autopool with FIFO batch placement (V1 -> V2 -> V3 -> V4)
 * and automatic V4 $40 Re-topup spawning 2x $20 Rebirth IDs back into V1.
 *
 * Capacities and rewards:
 * - V1: 5 entries under an ID => $10, promotes to V2
 * - V2: 4 entries under an ID => $20, promotes to V3
 * - V3: 3 entries under an ID => $30, promotes to V4
 * - V4: 2 entries under an ID => $50, auto $40 Re-topup -> 2x $20 Rebirth IDs in V1
 */
class PoolService
{
    public const RETOPUP_AMOUNT = 40.00;
    public const REBIRTH_ENTRY_AMOUNT = 20.00;
    public const REBIRTH_COUNT = 2;

    public const POOLS = [
        'V1' => ['required' => 5, 'reward' => 10.00, 'next' => 'V2', 'title' => 'V1 Pool'],
        'V2' => ['required' => 4, 'reward' => 20.00, 'next' => 'V3', 'title' => 'V2 Pool'],
        'V3' => ['required' => 3, 'reward' => 30.00, 'next' => 'V4', 'title' => 'V3 Pool'],
        'V4' => ['required' => 2, 'reward' => 50.00, 'next' => null, 'title' => 'V4 Pool'],
    ];

    /**
     * Place a newly activated member into the V1 global single-leg autopool queue.
     * Idempotent: calling multiple times for the same member will not duplicate their primary ID.
     */
    public function enterV1Pool(?string $memberid): void
    {
        if (empty($memberid) || !Schema::hasTable('pool_members')) {
            return;
        }

        DB::transaction(function () use ($memberid) {
            $entries = [];

            if (!PoolMember::where('pool_code', 'V1')->lockForUpdate()->exists()) {
                $company = MemberDetail::where('sponsorid', 'Root')->orderBy('id')->first();
                if ($company && $company->memberid !== $memberid) {
                    $entries[] = $this->makeQueueEntry($company->memberid, 'V1');
                }
            }

            $entries[] = $this->makeQueueEntry($memberid, 'V1');
            $this->enqueueBatch($entries);
        });
    }

    /**
     * Build a normalized queue payload for V1 entry or promotion.
     */
    private function makeQueueEntry(
        string $memberid,
        string $poolCode,
        ?string $positionCode = null,
        bool $isRebirth = false,
        int $rebirthIndex = 0,
        ?int $sourcePoolMemberId = null,
        ?string $sourcePositionCode = null,
        float $entryAmount = self::REBIRTH_ENTRY_AMOUNT
    ): array {
        return [
            'memberid' => $memberid,
            'position_code' => $positionCode ?: $memberid,
            'pool' => $poolCode,
            'is_rebirth' => $isRebirth,
            'rebirth_index' => $rebirthIndex,
            'source_pool_member_id' => $sourcePoolMemberId,
            'source_position_code' => $sourcePositionCode,
            'entry_amount' => $entryAmount,
        ];
    }

    /**
     * Process FIFO pool placements iteratively so V1 -> V2 -> V3 -> V4 promotions
     * and V4 $40 Re-topup rebirths execute safely inside the active transaction.
     *
     * @param array<int, array<string, mixed>> $initialEntries
     */
    private function enqueueBatch(array $initialEntries): void
    {
        $queue = array_values($initialEntries);
        $pendingMaxRebirth = [];
        $ops = 0;
        $maxOps = 2000;

        while (!empty($queue)) {
            if (++$ops > $maxOps) {
                throw new RuntimeException('Pool placement exceeded safety operation limit.');
            }

            $item = array_shift($queue);
            $mid = $item['memberid'];
            $posCode = $item['position_code'] ?? $mid;
            $code = $item['pool'];

            if (!isset(self::POOLS[$code])) {
                continue;
            }

            $alreadyExists = PoolMember::where('pool_code', $code)
                ->where('position_code', $posCode)
                ->lockForUpdate()
                ->exists();

            if ($alreadyExists) {
                continue;
            }

            $config = self::POOLS[$code];
            $nextQueueNo = ((int) PoolMember::where('pool_code', $code)->lockForUpdate()->max('queue_no')) + 1;

            $parent = PoolMember::where('pool_code', $code)
                ->where('status', 'Waiting')
                ->whereColumn('filled_slots', '<', 'required_slots')
                ->orderBy('queue_no')
                ->lockForUpdate()
                ->first();

            PoolMember::create([
                'pool_code' => $code,
                'queue_no' => $nextQueueNo,
                'memberid' => $mid,
                'position_code' => $posCode,
                'parent_pool_id' => $parent?->id,
                'parent_memberid' => $parent?->memberid,
                'parent_position_code' => $parent?->displayPositionCode(),
                'slot_no' => $parent ? ((int) $parent->filled_slots + 1) : null,
                'required_slots' => $config['required'],
                'filled_slots' => 0,
                'reward_amount' => $config['reward'],
                'retopup_amount' => 0.00,
                'retopup_triggered' => false,
                'status' => 'Waiting',
                'is_rebirth' => (bool) ($item['is_rebirth'] ?? false),
                'rebirth_index' => (int) ($item['rebirth_index'] ?? 0),
                'source_pool_member_id' => $item['source_pool_member_id'] ?? null,
                'source_position_code' => $item['source_position_code'] ?? null,
                'entry_amount' => (float) ($item['entry_amount'] ?? self::REBIRTH_ENTRY_AMOUNT),
            ]);

            $poolActivationColumnMap = [
                'V2' => 'pool2_activated_at',
                'V3' => 'pool3_activated_at',
                'V4' => 'pool4_activated_at',
            ];
            if (isset($poolActivationColumnMap[$code])) {
                $activationCol = $poolActivationColumnMap[$code];
                if (Schema::hasColumn('member_details', $activationCol)) {
                    MemberDetail::where('memberid', $mid)
                        ->whereNull($activationCol)
                        ->update([$activationCol => now()]);
                }
            }

            if ($parent) {
                $parent->filled_slots = (int) $parent->filled_slots + 1;

                if ($parent->filled_slots >= $parent->required_slots) {
                    $parent->status = 'Qualified';
                    $parent->qualified_at = now();
                    $parent->save();

                    $this->recordSingleLegIncomeIfTableExists($parent, $code, $config['reward']);

                    if ($config['next'] !== null) {
                        $queue[] = $this->makeQueueEntry(
                            $parent->memberid,
                            $config['next'],
                            $parent->displayPositionCode(),
                            (bool) $parent->is_rebirth,
                            (int) $parent->rebirth_index,
                            $parent->source_pool_member_id ? (int) $parent->source_pool_member_id : null,
                            $parent->source_position_code,
                            (float) ($parent->entry_amount ?? self::REBIRTH_ENTRY_AMOUNT)
                        );
                    } elseif (!$parent->retopup_triggered) {
                        $this->triggerV4RetopupRebirth($parent, $queue, $pendingMaxRebirth);
                    }
                } else {
                    $parent->save();
                }
            }
        }
    }

    /**
     * Mark V4 completion with $40 auto Re-topup and queue 2x $20 Rebirth IDs into V1 FIFO.
     *
     * @param array<int, array<string, mixed>> $queue
     * @param array<string, int> $pendingMaxRebirth
     */
    private function triggerV4RetopupRebirth(PoolMember $qualifiedV4Row, array &$queue, array &$pendingMaxRebirth): void
    {
        $qualifiedV4Row->retopup_amount = self::RETOPUP_AMOUNT;
        $qualifiedV4Row->retopup_triggered = true;
        $qualifiedV4Row->retopup_at = now();
        $qualifiedV4Row->save();

        $ownerMemberId = $qualifiedV4Row->memberid;
        $dbMax = (int) PoolMember::where('pool_code', 'V1')
            ->where('memberid', $ownerMemberId)
            ->lockForUpdate()
            ->max('rebirth_index');

        $currentMax = max($dbMax, $pendingMaxRebirth[$ownerMemberId] ?? 0);
        $sourcePosCode = $qualifiedV4Row->displayPositionCode();

        for ($i = 1; $i <= self::REBIRTH_COUNT; $i++) {
            $nextIdx = $currentMax + $i;
            $pendingMaxRebirth[$ownerMemberId] = $nextIdx;
            $rebirthCode = $ownerMemberId . '-R' . $nextIdx;

            $queue[] = $this->makeQueueEntry(
                $ownerMemberId,
                'V1',
                $rebirthCode,
                true,
                $nextIdx,
                (int) $qualifiedV4Row->id,
                $sourcePosCode,
                self::REBIRTH_ENTRY_AMOUNT
            );
        }
    }

    private function recordSingleLegIncomeIfTableExists(PoolMember $qualifiedRow, string $poolCode, float $reward): void
    {
        if (!Schema::hasTable('global_single_leg_incomes')) {
            return;
        }

        $row = [
            'memberid' => $qualifiedRow->memberid,
            'amount' => $reward,
            'status' => 'Paid',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('global_single_leg_incomes', 'level')) {
            $row['level'] = $poolCode;
        } elseif (Schema::hasColumn('global_single_leg_incomes', 'rank')) {
            $row['rank'] = $poolCode;
        }

        if (Schema::hasColumn('global_single_leg_incomes', 'position_code')) {
            $row['position_code'] = $qualifiedRow->displayPositionCode();
        }
        if (Schema::hasColumn('global_single_leg_incomes', 'is_rebirth')) {
            $row['is_rebirth'] = (bool) $qualifiedRow->is_rebirth;
        }

        DB::table('global_single_leg_incomes')->insert($row);
    }
}
