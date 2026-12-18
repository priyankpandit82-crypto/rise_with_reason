<?php

use App\Models\AddonBonusIncome;
use App\Models\DirectIncome;
use App\Models\ImportFund;
use App\Models\MemberDetail;
use App\Models\IbIncome;
use App\Models\PackageDetail;
use App\Services\PoolService;
use App\Models\RankIncome;
use App\Models\LevelIncome;
use App\Models\RewardIncome;
use App\Models\StakingDetail;
use App\Models\StakingIncome;
use App\Models\WalletTransfer;
use App\Models\WithdrawalRequest;
use App\Models\SetRate;
use App\Models\SpecialTradingBonus;
use Illuminate\Support\Facades\Date;

function walletTransfer($memberid, $amount, $type, $wallet, $walletType, $text, $reference = null, $status = 'Completed')
{
    if ($type == 'debit') {
        $ins = new WalletTransfer();
        $ins->memberid = $memberid;
        $ins->walletType = $walletType;
        $ins->debit = $amount;
        $ins->balance_before = $wallet;
        $ins->balance = $wallet + $amount;
        $ins->particular = $text;
        $ins->masterid = $reference;
        $ins->status = $status;
        $ins->save();
    } elseif ($type == 'credit') {
        $ins = new WalletTransfer();
        $ins->memberid = $memberid;
        $ins->walletType = $walletType;
        $ins->credit = $amount;
        $ins->balance_before = $wallet;
        $ins->balance = $wallet - $amount;
        $ins->particular = $text;
        $ins->masterid = $reference;
        $ins->status = $status;
        $ins->save();
    }
}

function p2pwalletTransfer($memberid, $amount, $type, $p2pwallet, $walletType, $text, $reference = null, $status = 'Completed')
{
    if ($type == 'debit') {
        $ins = new WalletTransfer();
        $ins->memberid = $memberid;
        $ins->walletType = $walletType;
        $ins->debit = $amount;
        $ins->balance_before = $p2pwallet;
        $ins->balance = $p2pwallet + $amount;
        $ins->particular = $text;
        $ins->masterid = $reference;
        $ins->status = $status;
        $ins->save();
    } elseif ($type == 'credit') {
        $ins = new WalletTransfer();
        $ins->memberid = $memberid;
        $ins->walletType = $walletType;
        $ins->credit = $amount;
        $ins->balance_before = $p2pwallet;
        $ins->balance = $p2pwallet - $amount;
        $ins->particular = $text;
        $ins->masterid = $reference;
        $ins->status = $status;
        $ins->save();
    }
}

function stakingCapping($memberid, $staking_id)
{
    $sum = StakingDetail::where([['memberid', $memberid], ['id', '<=', $staking_id]])->sum('invest_amount');
    $var = MemberDetail::where('memberid', $memberid)->first();
    $downline = $var->downline;

    if ($downline >= 1) {
        $cap = $sum * 5;
    } else {
        $cap = $sum * 3;
    }
    return $cap;
}

// function levelIncome($sponsorid, $memberid, $name, $package)
// {
//     if ($sponsorid != 'Root') {

//         for ($i = 1; $i < 16; $i++) {
//             $level = $i;
//             $amount = levelRate($level);

//             if ($sponsorid != 'Root') {
//                 $inc = MemberDetail::where('memberid', $sponsorid)->first();
//                 $downline = $inc['downline'];

//                 $insert = new LevelIncome();
//                 $insert->memberid = $sponsorid;
//                 $insert->level = $level;
//                 $insert->package = $package;
//                 $insert->amount = $amount;
//                 $insert->level_id = $memberid;
//                 $insert->name = $name;
//                 $insert->downline = $downline;

//                 if ($level >= 1 && $level <= 15 && $downline >= $level) {

//                     $insert->status = 'Paid';
//                     $insert->save();

//                     $var = MemberDetail::where('memberid', $sponsorid)->first();
//                     $wallet = $var->wallet;
//                     $wallet += $amount;
//                     $var->save();

//                     walletTransfer($sponsorid, $amount, 'debit', $wallet, 'Level Income', '' . $i . ' Level Income Amount Added into wallet. Payment Id-' . $insert->id);
//                 } else {
//                     $insert->status = 'Flushed';
//                     $insert->save();
//                 }

//                 $sponsorid = $inc['sponsorid'];
//             } else {
//                 break;
//             }
//         }
//     }
// }

function levelRate($level)
{

    if ($level == 1) {
        $rate = 7;
    } elseif ($level == 2) {
        $rate = 4;
    } elseif ($level == 3) {
        $rate = 3;
    } elseif ($level == 4) {
        $rate = 2.5;
    } elseif ($level >= 5 && $level <= 6) {
        $rate = 1.5;
    } elseif ($level >= 7 && $level <= 8) {
        $rate = 1;
    } else if ($level >= 9 && $level <= 15) {
        $rate = 0.5;
    } else {
        $rate = 0;
    }

    return $rate;
}

function getteamMember($userid, $memberid)
{
    $members = MemberDetail::where('sponsorid', $userid)->pluck('memberid')->toArray();
    $total = count($members);
    $array = $members;
    while (count($members) != 0) {
        $members = MemberDetail::whereIn('sponsorid', $members)->pluck('memberid')->toArray();
        $array = array_merge($array, $members);
        $total += count($members);
    }

    if (in_array($memberid, $array)) {
        return 1;
    } else {
        return 0;
    }
}

function activeTeamMember($memberid)
{
    $members = MemberDetail::where('sponsorid', $memberid)->pluck('memberid')->toArray();
    $total = count($members);
    $array = $members;
    while (count($members) != 0) {
        $members = MemberDetail::whereIn('sponsorid', $members)->pluck('memberid')->toArray();
        $array = array_merge($array, $members);
        $total += count($members);
    }
    $count = MemberDetail::whereIn('memberid', $array)->where('status', 'Active')->count();

    return $count;
}

function activeReferralMember($memberid)
{
    $count = MemberDetail::where([['sponsorid', $memberid], ['status', 'Active']])->count();

    return $count;
}

function team_invest_update($sponsorid, $amount)
{
    $limit = 1000;
    for ($i = 1; $i < $limit; $i++) {
        if ($sponsorid != 'Root') {
            $query = MemberDetail::where('memberid', $sponsorid)->first();
            if ($query->status == 'Active') {
                $query->team_biz += $amount;
            }
            $query->save();
            $sponsorid = $query->sponsorid;
        } else {
            break;
        }
    }
}

function dailyIncSetRate($package)
{
    if ($package >= 100 && $package <= 999) {
        $rate = 1.5;
    } elseif ($package >= 1000 && $package <= 4999) {
        $rate = 2;
    } elseif ($package >= 5000 && $package <= 9999) {
        $rate = 2.5;
    } elseif ($package >= 10000 && $package <= 24999) {
        $rate = 3;
    } elseif ($package >= 25000 && $package <= 99999) {
        $rate = 3.5;
    } elseif ($package >= 100000) {
        $rate = 4;
    }
    return $rate;
}

function getUsdgRate()
{
    $rate = SetRate::find(1);
    return $rate->usdg_rate;
}

function importFundCount($memberid)
{
    $count = ImportFund::where([['memberid', $memberid], ['status', 'Approved']])->count();
    return $count;
}

function addOnBonus($sponsorid, $deposit_amount, $count, $memberid)
{
    $rate = 5;
    $Bonusamount = $deposit_amount / 100 * $rate;

    if ($sponsorid == 'Active' || $sponsorid != 'Root') {

        $capping = capping($sponsorid);
        $achieved = Income3xachieved($sponsorid);
        $balance = $capping - $achieved;
        if ($balance <= $Bonusamount) {
            $amount = $balance;
        } else {
            $amount = $Bonusamount;
        }

        if ($amount > 0) {
            $var = new AddonBonusIncome();
            $var->memberid = $sponsorid;
            $var->deposit_no = $count;
            $var->deposit_amount = $deposit_amount;
            $var->amount = $amount;
            $var->rate = $rate;
            $var->depositid = $memberid;
            $var->status = 'Paid';
            $var->save();

            $mem = MemberDetail::where('memberid', $sponsorid)->first();
            $wallet = $mem->wallet;
            $mem->wallet += $amount;
            $mem->save();

            walletTransfer($sponsorid, $amount, 'debit', $wallet, 'Addon Bonus Income', 'Addon Bonus Income Amount Added into wallet.');
        }
    }
}

function team_roi_update($sponsorid, $value)
{
    $limit = 21;
    for ($i = 1; $i < $limit; $i++) {
        if ($sponsorid != 'Root') {
            $query = MemberDetail::where('memberid', $sponsorid)->first();
            $query->roi_biz += $value;
            $query->save();
            if ($query->reward_status > 0) {
                break;
            }
            $sponsorid = $query->sponsorid;
        } else {
            break;
        }
    }
}

function getTradingRate($rank)
{
    if ($rank == 'Silver') {
        $rate = 15;
    } elseif ($rank == 'Gold') {
        $rate = 30;
    } elseif ($rank == 'Diamond') {
        $rate = 40;
    } else {
        $rate = 40;
    }

    return $rate;
}

function insertSpecialTradingBonus($sponsorid, $team_income, $rate, $memberid, $rank)
{
    $tradeBonus = $team_income / 100 * $rate;

    $capping = capping($sponsorid);
    $achieved = Income3xachieved($sponsorid);
    $balance = $capping - $achieved;
    if ($balance <= $tradeBonus) {
        $amount = $balance;
    } else {
        $amount = $tradeBonus;
    }

    if ($amount > 0) {

        $var = new SpecialTradingBonus();
        $var->memberid = $sponsorid;
        $var->downlineid = $memberid;
        $var->rank = $rank;
        $var->share = $rate;
        $var->team_biz = $team_income;
        $var->amount = $amount;
        $var->status = 'Paid';
        $var->save();

        $qry = MemberDetail::where('memberid', $sponsorid)->first();
        $wallet = $qry->wallet;
        $qry->wallet += $amount;
        $qry->save();

        walletTransfer($sponsorid, $amount, 'debit', $wallet, 'Special Trading Bonus', 'Special Trading Bonus Amount Added into wallet.');
    }
}

function team_biz_update($sponsorid, $value)
{
    $limit = 21;
    for ($i = 1; $i < $limit; $i++) {
        if ($sponsorid != 'Root') {
            $query = MemberDetail::where('memberid', $sponsorid)->first();
            $query->team_biz += $value;
            $query->save();
            $sponsorid = $query->sponsorid;
        }
    }
}

/**
 * Walk up the sponsor chain (up to 20 levels) and increment dao_team_biz on each upline.
 */
function dao_team_biz_update($sponsorid, $value)
{
    $limit = 21;
    for ($i = 1; $i < $limit; $i++) {
        if (empty($sponsorid) || $sponsorid == 'Root') {
            break;
        }
        $query = MemberDetail::where('memberid', $sponsorid)->first();
        if (!$query) {
            break;
        }
        $query->dao_team_biz += $value;
        $query->save();
        $sponsorid = $query->sponsorid;
    }
}

function getJWttoken()
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "https://api.nowpayments.io/v1/auth");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    $post = array(
        'email' => 'quantum20dfghj@gmail.com',
        'password' => 'dfghjk@2026#$#',
    );

    $post = json_encode($post);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $post);
    curl_setopt($curl, CURLOPT_POST, 1);

    $headers = array();
    $headers[] = "Content-Type: application/json";
    $headers[] = "x-api-key: X4HRFC2-86Q41FN-HPYYPQM-Z340BJD";
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($curl);
    curl_close($curl);
    $response = json_decode($result, true);
    return $response['token'];
}

function generateTwoSlaveIdsMaster($value, $memberid)
{
    for ($i = 1; $i <= 2; $i++) {

        $memid = userId();
        $var = new MemberDetail();
        $var->memberid = $memid;
        $var->masterid = $memberid;
        $var->sponsorid = $memberid;

        // First ID Left, Second ID Right
        if ($i == 1) {
            $var->position = 'Left';
        } else {
            $var->position = 'Right';
        }

        $package_amount = 20;

        $var->name = $value->name;
        $var->email = $value->email;
        $var->mobile = $value->mobile;
        $var->password = $value->password;
        $var->txn_password = $value->txn_password;
        $var->country = $value->country;
        $var->member_type = 'Slave';
        $var->status = 'Active';
        $var->activated_at = now();
        $var->package = $package_amount;
        $var->self_biz = $package_amount;
        $var->team_biz = $package_amount;
        $var->save();

        // Create investment
        $staking = new PackageDetail();
        $staking->memberid = $memid;
        $staking->masterid = $memberid;
        $staking->package = $package_amount;
        $staking->package_value = $package_amount;
        $staking->package_type = 'Activaction';
        $staking->status = 'Active';
        $staking->save();

        updateDownline($memberid);
        app(PoolService::class)->enterV1Pool($memid);

        $wallet = $value->wallet;
        $value->wallet -= $package_amount;
        $value->save();

        // Existing income flow - keep as it is
        updateUpline($memberid, $memid);
        binary_count_update($memid, $memberid, $var->position);
        addPlacementId($memid, $memberid, $var->position);

        $var->refresh();
        binary_biz_update($memid, $var->placementid, $var->position, $package_amount);
        team_biz_update($memid, $package_amount);

        // Existing wallet transaction
        walletTransfer(
            $memberid,
            $package_amount,
            'credit',
            $wallet,
            'Activaction',
            'Member ' . $memid . ' Activaction ' . $package_amount . ' $ deducted from Fund wallet'
        );

    }
}

function generateTwoSlaveIdsSlave($value, $memberid)
{
    $oppositeMap = [
        'Left' => 'Right',
        'Right' => 'Left',
    ];
    $targetPosition = $oppositeMap[$value->position] ?? null;

    $masterid = $value->masterid;

    for ($i = 1; $i <= 2; $i++) {

        $memid = userId();
        $var = new MemberDetail();
        $var->memberid = $memid;
        $var->masterid = $masterid;
        $var->sponsorid = $masterid;

        // If parent ID is Left, place both IDs on Right; if Right, place both on Left
        $var->position = $targetPosition ?? ($i == 1 ? 'Left' : 'Right');

        $package_amount = 20;

        $var->name = $value->name;
        $var->email = $value->email;
        $var->mobile = $value->mobile;
        $var->password = $value->password;
        $var->txn_password = $value->txn_password;
        $var->country = $value->country;
        $var->member_type = 'Slave';
        $var->status = 'Active';
        $var->activated_at = now();
        $var->package = $package_amount;
        $var->self_biz = $package_amount;
        $var->team_biz = $package_amount;
        $var->save();

        // Create investment
        $staking = new PackageDetail();
        $staking->memberid = $memid;
        $staking->masterid = $masterid;
        $staking->package = $package_amount;
        $staking->package_value = $package_amount;
        $staking->package_type = 'Activaction';
        $staking->status = 'Active';
        $staking->save();

        updateDownline($memberid);

        $master = MemberDetail::where('memberid', $value->masterid)->first();
        app(PoolService::class)->enterV1Pool($memid);

        $wallet = $master->wallet;
        $master->wallet -= $package_amount;
        $master->save();

        // Existing income flow - keep as it is
        updateUpline($masterid, $memid);
        binary_count_update($memid, $memberid, $var->position);
        addPlacementId($memid, $memberid, $var->position);

        $var->refresh();
        binary_biz_update($memid, $var->placementid, $var->position, $package_amount);
        team_biz_update($memid, $package_amount);

        // Existing wallet transaction
        walletTransfer(
            $master->masterid,
            $package_amount,
            'credit',
            $wallet,
            'Activaction',
            'Member ' . $memid . ' Activaction ' . $package_amount . ' $ deducted from Fund wallet'
        );

    }
}