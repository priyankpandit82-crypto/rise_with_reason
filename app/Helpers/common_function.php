<?php

use App\Models\BinaryIncome;
use App\Models\DaoDetail;
use App\Models\DaoIncome;
use App\Models\LevelIncome;
use App\Models\MemberDetail;
use App\Models\PackageDetail;
use App\Models\RecoveryIncome;
use App\Models\RewardIncome;
use App\Models\StakingDetail;

function getDirectCount($memberid)
{
    $directCount = MemberDetail::where('sponsorid', $memberid)->count();
    return $directCount;
}

function getLevelData($memberid)
{
    $directs = MemberDetail::where('sponsorid', $memberid)->get();
    return $directs;
}

function binary_count_update($memberid, $placementid, $position)
{
    while ($placementid != 'Root') {
        if ($position == 'Left') {
            $query = MemberDetail::where('memberid', $placementid)->first();
            $query->left_count = $query->left_count + 1;
            $query->save();
            $position = $query->position;
            $placementid = $query->placementid;
        } elseif ($position == 'Right') {
            $query = MemberDetail::where('memberid', $placementid)->first();
            $query->right_count = $query->right_count + 1;
            $query->save();
            $position = $query->position;
            $placementid = $query->placementid;
        }
    }
}

function binary_biz_update($memberid, $placementid, $position, $value)
{
    while ($placementid != 'Root') {
        if ($position == 'Left') {
            $query = MemberDetail::where('memberid', $placementid)->first();
            $query->left_amount += $value;
            $query->left_balance += $value;
            if ($value == 1250) {
                $query->dao_left += $value;
            }
            $query->save();
            $position = $query->position;
            $placementid = $query->placementid;
        } elseif ($position == 'Right') {
            $query = MemberDetail::where('memberid', $placementid)->first();
            $query->right_amount += $value;
            $query->right_balance += $value;
            if ($value == 1250) {
                $query->dao_right += $value;
            }
            $query->save();
            $position = $query->position;
            $placementid = $query->placementid;
        }
    }
}

function checkForwarded($memberid, $side)
{
    $var = BinaryIncome::where('memberid', $memberid)->latest()->first();

    if ($var) {
        if ($side == 'Left') {
            $forward = $var->forward_left;
        } elseif ($side == 'Right') {
            $forward = $var->forward_right;
        }
        return $forward;
    } else {
        return 0;
    }
}

function capping($memberid)
{
    $var = MemberDetail::where('masterid', $memberid)->first();
    if (!$var) {
        return 0;
    }

    $biz = PackageDetail::where([['masterid', $memberid], ['package_type', '!=', 'DAO Activation']])
        ->sum('package_value');
    $dao_sum = PackageDetail::where([['memberid', $memberid], ['package_type', 'DAO Activation']])
        ->sum('package_value');

    if ($var['dao_status'] == 0) {
        $cap = $biz * 3;
    } else {
        $cap = $dao_sum * 4;
    }

    return $cap;
}


// function Income3xachieved($memberid)
// {
//     $var = MemberDetail::where([['masterid', $memberid], ['status', '!=', 'Temp']])->first();
//     if ($var) {
//         $date = $var['activated_at'];
//         $binary = BinaryIncome::where([['status', 'Paid'], ['memberid', $memberid], ['created_at', '>=', $date]])->sum('amount');
//         $level = LevelIncome::where([['status', 'Paid'], ['memberid', $memberid], ['created_at', '>=', $date]])->sum('amount');
//         $Reward = RewardIncome::where([['status', 'Paid'], ['memberid', $memberid], ['created_at', '>=', $date]])->sum('amount');
//         $dao = DaoIncome::where([['status', 'Paid'], ['memberid', $memberid], ['created_at', '>=', $date]])->sum('amount');

//         $totalAmount = $binary + $level + $Reward + $dao;
//     } else {
//         $totalAmount = 0;
//     }

//     return $totalAmount;
// }

function Income3xachieved($memberid)
{
    // User ki Master ID find karo
    $var = MemberDetail::where([['memberid', $memberid], ['status', '!=', 'Temp']])->first();

    if ($var) {

        $masterid = $var->masterid;

        // Master ID ka record find karo
        $master = MemberDetail::where('memberid', $masterid)->first();

        if ($master) {

            $date = $master->activated_at;

            $binary = BinaryIncome::where([
                ['masterid', $masterid],
                ['status', 'Paid'],
                ['created_at', '>=', $date]
            ])->sum('amount');
            $level = LevelIncome::where([
                ['masterid', $masterid],
                ['status', 'Paid'],
                ['created_at', '>=', $date]
            ])->sum('amount');
            $Reward = RewardIncome::where([
                ['masterid', $masterid],
                ['status', 'Paid'],
                ['created_at', '>=', $date]
            ])->sum('amount');
            $dao = DaoIncome::where([
                ['masterid', $masterid],
                ['status', 'Paid'],
                ['created_at', '>=', $date]
            ])->sum('amount');
            $Recovery = RecoveryIncome::where([
                ['masterid', $masterid],
                ['status', 'Paid'],
                ['created_at', '>=', $date]
            ])->sum('amount');

            return $binary + $level + $Reward + $dao + $Recovery;
        }

    }

    return 0;
}

