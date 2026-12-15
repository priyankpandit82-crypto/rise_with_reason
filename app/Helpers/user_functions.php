<?php

use App\Models\AddonBonusIncome;
use App\Models\FundRequest;
use App\Models\DirectIncome;
use App\Models\IbIncome;
use App\Models\RewardIncome;
use App\Models\ImportFund;
use App\Models\LevelIncome;
use App\Models\MemberDetail;
use App\Models\PoolMember;
use App\Models\RankIncome;
use App\Models\SpecialTradingBonus;
use App\Models\StakingIncome;
use App\Models\TicketText;
use App\Models\UplineMember;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function userId()
{
    do {
        $userid = 'QRB' . rand(100000, 999999);
    } while (MemberDetail::where('memberid', $userid)->exists());

    return $userid;
}

function getName($memberid)
{
    $var = MemberDetail::where('memberid', $memberid)->first();
    return $var['name'];
}

function getAllData($memberid)
{
    $var = MemberDetail::where('memberid', $memberid)->first();
    return $var;
}

function AdmUnread($ticketid)
{
    $count = TicketText::where([['ticket_id', $ticketid], ['written_by', 'Admin'], ['status', 'Unread']])->count();
    if ($count > 0) {
        return $count;
    } else {
        return 0;
    }
}
function userUnread($ticketid)
{
    $count = TicketText::where([['ticket_id', $ticketid], ['written_by', 'Member'], ['status', 'Unread']])->count();
    if ($count > 0) {
        return $count;
    } else {
        return 0;
    }
}

function updateUpline($sponsorid, $memberid)
{
    // The sponsor may not have their own upline row yet (e.g. they're the top-of-tree member,
    // or 'Root' itself) - treat that as "no known ancestors" instead of crashing.
    $pool = UplineMember::where('memberid', $sponsorid)->first();

    $var = new UplineMember();
    $var->memberid = $memberid;
    $var->upline_1 = optional($pool)->memberid;
    $var->upline_2 = optional($pool)->upline_1;
    $var->upline_3 = optional($pool)->upline_2;
    $var->upline_4 = optional($pool)->upline_3;
    $var->upline_5 = optional($pool)->upline_4;
    $var->upline_6 = optional($pool)->upline_5;
    $var->upline_7 = optional($pool)->upline_6;
    $var->upline_8 = optional($pool)->upline_7;
    $var->upline_9 = optional($pool)->upline_8;
    $var->upline_10 = optional($pool)->upline_9;
    for ($lvl = 11; $lvl <= 15; $lvl++) {
        $col = "upline_{$lvl}";
        if (Schema::hasColumn('upline_members', $col)) {
            $prevCol = 'upline_' . ($lvl - 1);
            $var->{$col} = optional($pool)->{$prevCol};
        }
    }
    $var->save();
}

function totalsingleLevel($memberid, $level)
{
    $upline = 'upline_' . $level;
    $var = UplineMember::where($upline, $memberid)->count();
    return $var;
}

function updateDownline($sponsorid)
{
    if ($sponsorid != 'Root') {
        $var = MemberDetail::where('memberid', $sponsorid)->first();
        $var->downline += 1;
        $var->save();
    }
}

function todayWithdrawals($memberid)
{
    $var = WithdrawalRequest::where([['memberid', $memberid], ['status', 'Approved']])->whereDate('created_at', date('Y-m-d'))->sum('gross_amount');
    return $var;
}

function totalWithdrawals($memberid)
{
    $var = WithdrawalRequest::where([['memberid', $memberid], ['status', 'Approved']])->sum('gross_amount');
    return $var;
}

function totalDeposit($memberid)
{
    $var = ImportFund::where([['memberid', $memberid], ['status', 'Approved'], ['added_by', 'User']])->sum('amount');
    return $var;
}

function totalIncome($memberid)
{
    $total = totalLevelIncome($memberid)
        + totalRewardIncome($memberid)
        + totalGlobalSingleLegIncome($memberid)
        + totalBinaryIncome($memberid)
        + totalDaoBinaryIncome($memberid)
        + totalDaoIncome($memberid)
        + totalRecoveryIncome($memberid);
    return $total;
}

function sumPaidIncomeFromTable(string $table, $memberid, string $column = 'memberid'): float
{
    if (empty($memberid) || !Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
        return 0.0;
    }

    $query = DB::table($table)->where($column, $memberid);
    if (Schema::hasColumn($table, 'status')) {
        $query->where('status', 'Paid');
    }

    return (float) $query->sum('amount');
}

function totalGlobalSingleLegIncome($memberid)
{
    return sumPaidIncomeFromTable('global_single_leg_incomes', $memberid);
}

function totalBinaryIncome($memberid)
{
    return sumPaidIncomeFromTable('binary_incomes', $memberid);
}

function totalDaoBinaryIncome($memberid)
{
    return sumPaidIncomeFromTable('dao_binary_incomes', $memberid);
}

function totalDaoIncome($memberid)
{
    return sumPaidIncomeFromTable('dao_incomes', $memberid);
}

function totalRecoveryIncome($memberid)
{
    return sumPaidIncomeFromTable('recovery_incomes', $memberid);
}

/**
 * Sum active income streams recorded specifically against a pool Re-topup/Rebirth position code.
 */
function retopupPositionIncomesSummary(?string $positionCode): array
{
    $globalSingleLeg = sumPaidIncomeFromTable('global_single_leg_incomes', $positionCode, 'position_code');
    $binary = sumPaidIncomeFromTable('binary_incomes', $positionCode, 'position_code');
    $daoBinary = sumPaidIncomeFromTable('dao_binary_incomes', $positionCode, 'position_code');
    $reward = sumPaidIncomeFromTable('reward_incomes', $positionCode, 'position_code');
    $level = sumPaidIncomeFromTable('level_incomes', $positionCode, 'position_code');

    return [
        'total' => $globalSingleLeg + $binary + $daoBinary + $reward + $level,
        'global_single_leg' => $globalSingleLeg,
        'binary' => $binary,
        'dao_binary' => $daoBinary,
        'reward' => $reward,
        'level' => $level,
    ];
}

function poolQueueIdsNeededForRow(?PoolMember $entry): int
{
    if (!$entry || $entry->status === 'Qualified') {
        return 0;
    }

    $waitingRows = PoolMember::where('pool_code', $entry->pool_code)
        ->where('status', 'Waiting')
        ->where('queue_no', '<=', $entry->queue_no)
        ->get(['required_slots', 'filled_slots']);

    $needed = 0;
    foreach ($waitingRows as $w) {
        $needed += max(0, (int) $w->required_slots - (int) $w->filled_slots);
    }

    return $needed;
}

/**
 * Build detailed Pool stage progress and qualified rewards summary for a single Re-topup/Rebirth ID.
 */
function retopupPositionPoolSummary(?string $positionCode, ?string $ownerMemberId = null): ?array
{
    if (empty($positionCode) || !Schema::hasTable('pool_members') || !Schema::hasColumn('pool_members', 'position_code')) {
        return null;
    }

    $query = PoolMember::where('position_code', $positionCode);
    if (!empty($ownerMemberId)) {
        $query->where('memberid', $ownerMemberId);
    }

    $rows = $query->get()->keyBy('pool_code');
    if ($rows->isEmpty()) {
        return null;
    }

    $current = null;
    foreach (['V4', 'V3', 'V2', 'V1'] as $code) {
        if ($rows->has($code)) {
            $current = $rows->get($code);
            break;
        }
    }

    $v1Row = $rows->get('V1') ?? $current;
    $v4Row = $rows->get('V4');
    $qualifiedRewardTotal = 0.0;
    $stages = [];

    foreach (\App\Services\PoolService::POOLS as $code => $cfg) {
        $stageRow = $rows->get($code);
        $status = $stageRow ? $stageRow->status : 'Pending';
        if ($stageRow && $stageRow->status === 'Qualified') {
            $qualifiedRewardTotal += (float) $stageRow->reward_amount;
        }
        $stages[$code] = [
            'pool_code' => $code,
            'title' => $cfg['title'],
            'reward_amount' => (float) ($stageRow->reward_amount ?? $cfg['reward']),
            'required_slots' => (int) ($stageRow->required_slots ?? $cfg['required']),
            'filled_slots' => (int) ($stageRow->filled_slots ?? 0),
            'queue_no' => $stageRow ? (int) $stageRow->queue_no : null,
            'status' => $status,
        ];
    }

    return [
        'id' => (int) $current->id,
        'memberid' => $current->memberid,
        'position_code' => $current->displayPositionCode(),
        'pool_code' => $current->pool_code,
        'queue_no' => (int) $current->queue_no,
        'filled_slots' => (int) $current->filled_slots,
        'required_slots' => (int) $current->required_slots,
        'queue_ids_needed' => poolQueueIdsNeededForRow($current),
        'status' => $current->status,
        'is_rebirth' => (bool) ($v1Row->is_rebirth ?? $current->is_rebirth),
        'rebirth_index' => (int) ($v1Row->rebirth_index ?? $current->rebirth_index),
        'source_position_code' => $v1Row->source_position_code ?? $current->source_position_code,
        'entry_amount' => (float) ($v1Row->entry_amount ?? 20.00),
        'retopup_triggered' => (bool) ($v4Row->retopup_triggered ?? false),
        'retopup_amount' => (float) ($v4Row->retopup_amount ?? 0.0),
        'qualified_reward_total' => $qualifiedRewardTotal,
        'stages' => $stages,
    ];
}

function memberPoolDashboardSummary($memberid): ?array
{
    if (empty($memberid) || !Schema::hasTable('pool_members')) {
        return null;
    }

    $entry = null;
    foreach (['V4', 'V3', 'V2', 'V1'] as $code) {
        $row = PoolMember::where('pool_code', $code)
            ->where('memberid', $memberid)
            ->where('status', 'Waiting')
            ->orderBy('rebirth_index')
            ->orderBy('queue_no')
            ->first();

        if ($row) {
            $entry = $row;
            break;
        }
    }

    if (!$entry) {
        foreach (['V4', 'V3', 'V2', 'V1'] as $code) {
            $row = PoolMember::where('pool_code', $code)
                ->where('memberid', $memberid)
                ->orderByDesc('id')
                ->first();

            if ($row) {
                $entry = $row;
                break;
            }
        }
    }

    if (!$entry) {
        return null;
    }

    $rebirthCount = (int) PoolMember::where('pool_code', 'V1')
        ->where('memberid', $memberid)
        ->where('is_rebirth', true)
        ->count();
    $retopupCount = (int) PoolMember::where('pool_code', 'V4')
        ->where('memberid', $memberid)
        ->where('retopup_triggered', true)
        ->count();

    return [
        'pool_code' => $entry->pool_code,
        'position_code' => $entry->displayPositionCode(),
        'is_rebirth' => (bool) $entry->is_rebirth,
        'queue_no' => (int) $entry->queue_no,
        'filled_slots' => (int) $entry->filled_slots,
        'required_slots' => (int) $entry->required_slots,
        'queue_ids_needed' => poolQueueIdsNeededForRow($entry),
        'status' => $entry->status,
        'rebirth_count' => $rebirthCount,
        'retopup_count' => $retopupCount,
    ];
}

function totalStakingIncome($memberid)
{
    $var = StakingIncome::where([['status', 'Paid'], ['memberid', $memberid]])->sum('amount');
    return $var;
}

function totalLevelIncome($memberid)
{
    $var = LevelIncome::where([['status', 'Paid'], ['memberid', $memberid]])->sum('amount');
    return $var;
}

function totalRewardIncome($memberid)
{
    $var = RewardIncome::where([['status', 'Paid'], ['memberid', $memberid]])->sum('amount');
    return $var;
}

function totalDirectIncome($memberid)
{
    $var = DirectIncome::where([['status', 'Paid'], ['memberid', $memberid]])->sum('amount');
    return $var;
}

function totalDownlines($memberid)
{
    $members = MemberDetail::where('sponsorid', $memberid)->count();
    return $members;
}

function getSponsorid($memberid)
{
    $member = MemberDetail::where('memberid', $memberid)->first();
    return $member['sponsorid'];
}

function powerLegBiz($memberid)
{
    $first = MemberDetail::where([['sponsorid', $memberid], ['status', 'Active']])->orderBy('team_biz', 'DESC')->first();
    if ($first) {
        $first_biz = $first->team_biz;
    } else {
        $first_biz = 0;
    }

    return $first_biz;
}

function otherLegBiz($memberid)
{
    $first = MemberDetail::where([['sponsorid', $memberid], ['status', 'Active']])->orderBy('team_biz', 'DESC')->first();
    if ($first) {
        $first_biz = $first->team_biz;
        $total = MemberDetail::where([['sponsorid', $memberid], ['status', 'Active']])->sum('team_biz');
        $other_biz = $total - $first_biz;
    } else {
        $other_biz = 0;
    }

    return $other_biz;
}

function totalLevelMembers($memberid)
{
    $members = MemberDetail::where('sponsorid', $memberid)->pluck('memberid');
    $total = count($members);
    while (count($members) != 0) {
        $members = MemberDetail::whereIn('sponsorid', $members)->pluck('memberid');
        $total += count($members);
    }

    return $total;
}

function checkTxnid($txnid)
{
    $check = ImportFund::where('txnid', $txnid)->first();
    if (!$check) {
        $check2 = FundRequest::where('tran_id', $txnid)->first();
        if (!$check2) {
            $count = 0;
        } else {
            $count = 1;
        }
    } else {
        $count = 1;
    }
    return $count;
}



function addPlacementId($userid, $sponsor, $position)
{
    if ($position == 'Left') {

        $left = MemberDetail::where('memberid', $sponsor)->first();
        if ($left['left_id'] == NULL) {
            $left->left_id = $userid;
            $left->save();
            $userUpdate = MemberDetail::where('memberid', $userid)->update(['placementid' => $sponsor]);
        } else {
            addPlacementId($userid, $left['left_id'], $position);
        }
    } elseif ($position == 'Right') {
        $right = MemberDetail::where('memberid', $sponsor)->first();
        if ($right['right_id'] == NULL) {
            $right->right_id = $userid;
            $right->save();
            $userUpdate = MemberDetail::where('memberid', $userid)->update(['placementid' => $sponsor]);
        } else {
            addPlacementId($userid, $right['right_id'], $position);
        }
    }
}