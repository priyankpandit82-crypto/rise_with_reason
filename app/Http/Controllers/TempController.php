<?php

namespace App\Http\Controllers;

use App\Models\BinaryIncome;
use App\Models\DaoIncome;
use App\Models\RewardIncome;
use App\Models\LevelIncome;
use App\Models\MemberDetail;
use App\Models\PackageDetail;
use App\Models\RecoveryIncome;
use App\Models\SetRate;
use App\Models\SingleLegIncome;
use App\Models\StakingDetail;
use App\Models\StakingIncome;
use App\Models\WithdrawalRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TempController extends Controller
{
    public function binaryIncomedis()
    {
        $members = MemberDetail::where([['status', 'Active'], ['left_balance', '>=', 20], ['right_balance', '>=', 20]])->get();
        foreach ($members as $member) {

            $left = $member['left_balance'];
            $right = $member['right_balance'];

            if ($left != 0 && $right != 0) {

                $left_balance = 0;
                $right_balance = 0;

                if ($left > $right) {
                    $matching = $right;
                    $left_balance = $left - $right;
                    $right_balance = 0;
                } elseif ($right > $left) {
                    $matching = $left;
                    $right_balance = $right - $left;
                    $left_balance = 0;
                } elseif ($right == $left) {
                    $matching = $left;
                    $left_balance = 0;
                    $right_balance = 0;
                }
                $memberid = $member['memberid'];

                if ($matching > 0) {

                    $rate = 3;

                    $capping = capping($memberid);
                    $achieved = Income3xachieved($memberid);
                    $balance = $capping - $achieved;

                    $c_amount = $rate * $matching;

                    if ($c_amount > $balance) {
                        $amount = $balance;
                        $flushout = $c_amount - $balance;
                    } else {
                        $amount = $c_amount;
                        $flushout = 0;
                    }

                    $frd_left = checkForwarded($memberid, 'Left');
                    $frd_right = checkForwarded($memberid, 'Right');

                    $var = new BinaryIncome();
                    $var->memberid = $memberid;
                    $var->left_forwarded = $frd_left;
                    $var->left_new = $left - $frd_left;
                    $var->total_left = $left;
                    $var->right_forwarded = $frd_right;
                    $var->right_new = $right - $frd_right;
                    $var->total_right = $right;
                    $var->matching = $matching;
                    $var->total_amount = $c_amount;
                    $var->flushout = $flushout;
                    $var->amount = $amount;
                    $var->forward_left = $left_balance;
                    $var->forward_right = $right_balance;
                    $var->status = 'Paid';
                    $var->save();

                    $member->left_balance = $left_balance;
                    $member->right_balance = $right_balance;
                    $member->save();


                    $master = MemberDetail::where('memberid', $member->masterid)->first();
                    if ($amount > 0 && $master) {

                        $wallet = $master->wallet;
                        $master->wallet += $amount;
                        $master->save();

                        walletTransfer($master->memberid, $amount, 'debit', $wallet, 'Binary Income', 'Binary Income Amount Added into wallet.');
                    }
                }
            }
        }
    }

    public function levelIncomedis()
    {
        $incomes = SingleLegIncome::where([['status', 'Paid'], ['level_status', 0]])->whereDate('created_at', date('Y-m-d'))->get();
        foreach ($incomes as $value) {
            $memberid = $value['memberid'];
            $name = getName($memberid);
            // $share = $value['amount'];
            $sponsorid = getSponsorid($memberid);
            $limit = 16;
            for ($i = 1; $i < $limit; $i++) {
                $level = $i;

                $level_amount = levelRate($level);

                if ($sponsorid != 'Root') {
                    $var = MemberDetail::where('memberid', $sponsorid)->first();
                    $status = $var->status;
                    $downline = $var->downline;

                    $capping = capping($sponsorid);
                    $achieved = Income3xachieved($sponsorid);
                    $balance = $capping - $achieved;

                    if ($balance <= $level_amount) {
                        $amount = $balance;
                    } else {
                        $amount = $level_amount;
                    }

                    if ($amount > 0 && $status == 'Active') {

                        $insert = new LevelIncome();
                        $insert->memberid = $sponsorid;
                        $insert->level = $level;
                        $insert->level_id = $memberid;
                        $insert->amount = $amount;
                        $insert->downline = $downline;
                        $insert->name = $name;
                        // $insert->staking_income = $share;

                        if ($level >= 1 && $level <= 15 && $downline >= $level) {

                            $insert->status = 'Paid';
                            $insert->save();

                            // Master ID find
                            $master = MemberDetail::where('memberid', $var->masterid)->first();

                            if ($amount > 0 && $master) {

                                $wallet = $master->wallet;
                                $master->wallet += $amount;
                                $master->save();

                                walletTransfer(
                                    $master->memberid,
                                    $amount,
                                    'debit',
                                    $wallet,
                                    'Level Income',
                                    $i . ' Level Income Amount Added into Master Wallet from Slave ID ' . $sponsorid
                                );
                            }

                        } else {
                            $insert->status = 'Flushed';
                            $insert->save();
                        }
                    }

                    $sponsorid = $var['sponsorid'];
                }
            }
            $update = SingleLegIncome::where('id', $value->id)->update(['level_status' => 1]);
        }
    }

    public function singleLegIncome1()
    {
        $members = MemberDetail::where([['status', 'Active'], ['rank_status', 0]])->get();
        foreach ($members as $value) {
            $memberid = $value->memberid;

            $activated_at = $value->activated_at;

            $totalMembers = MemberDetail::where('activated_at', '>=', $activated_at)->count();

            if ($totalMembers >= 5) {
                $amount = 10;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->save();

                    $value->rank_status += 1;
                    $value->save();

                    // Master ID find
                    $master = MemberDetail::where('memberid', $value->masterid)->first();

                    // Master wallet mein income add
                    if ($amount > 0 && $master) {

                        $wallet = $master->wallet;
                        $master->wallet += $amount;
                        $master->save();

                        walletTransfer(
                            $master->memberid,
                            $amount,
                            'debit',
                            $wallet,
                            'Single Leg Income',
                            'Single Leg Income Amount Added into Master Wallet from Slave ID ' . $memberid
                        );

                    }
                    

                }
            }
        }
    }

    public function singleLegIncome2()
    {
        $members = MemberDetail::where([['status', 'Active'], ['rank_status', 1]])->get();
        foreach ($members as $value) {
            $memberid = $value->memberid;

            $activated_at = $value->pool2_activated_at;

            $totalMembers = MemberDetail::where('pool2_activated_at', '>=', $activated_at)->count();

            if ($totalMembers >= 4) {
                $amount = 20;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->save();

                    $value->rank_status += 1;
                    $value->save();

                    // Master ID find
                    $master = MemberDetail::where('memberid', $value->masterid)->first();

                    // Master wallet mein income add
                    if ($amount > 0 && $master) {

                        $wallet = $master->wallet;
                        $master->wallet += $amount;
                        $master->save();

                        walletTransfer(
                            $master->memberid,
                            $amount,
                            'debit',
                            $wallet,
                            'Single Leg Income',
                            'Single Leg Income Amount Added into Master Wallet from Slave ID ' . $memberid
                        );
                    }
                }
            }
        }

    }

    public function singleLegIncome3()
    {
        $members = MemberDetail::where([['status', 'Active'], ['rank_status', 2]])->get();
        foreach ($members as $value) {
            $memberid = $value->memberid;

            $activated_at = $value->pool3_activated_at;

            $totalMembers = MemberDetail::where('pool3_activated_at', '>=', $activated_at)->count();

            if ($totalMembers >= 3) {
                $amount = 30;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->save();

                    $value->rank_status += 1;
                    $value->save();
                    // Master ID find
                    $master = MemberDetail::where('memberid', $value->masterid)->first();

                    // Master wallet mein income add
                    if ($amount > 0 && $master) {

                        $wallet = $master->wallet;
                        $master->wallet += $amount;
                        $master->save();

                        walletTransfer(
                            $master->memberid,
                            $amount,
                            'debit',
                            $wallet,
                            'Single Leg Income',
                            'Single Leg Income Amount Added into Master Wallet from Slave ID ' . $memberid
                        );
                    }
                }
            }
        }

    }

    public function singleLegIncome4()
    {
        $members = MemberDetail::where([['status', 'Active'], ['rank_status', 3]])->get();
        foreach ($members as $value) {
            $memberid = $value->memberid;

            $activated_at = $value->pool4_activated_at;

            $totalMembers = MemberDetail::where('pool4_activated_at', '>=', $activated_at)->count();

            if ($totalMembers >= 2) {
                $amount = 50;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->save();

                    $value->rank_status += 1;
                    $value->save();

                    // Master ID find
                    $master = MemberDetail::where('memberid', $value->masterid)->first();

                    // Master wallet mein income add
                    if ($amount > 0 && $master) {

                        $wallet = $master->wallet;
                        $master->wallet += $amount;
                        $master->save();

                        walletTransfer(
                            $master->memberid,
                            $amount,
                            'debit',
                            $wallet,
                            'Single Leg Income',
                            'Single Leg Income Amount Added into Master Wallet from Slave ID ' . $memberid
                        );
                        // generate two slave ids for the member
                        generateTwoSlaveIds($value, $memberid);
                    }
                }
            }
        }

    }

    public function rewardGen()
    {
        \App\Console\Commands\RewardGen::processRewards();
    }

    private function monthlyCTO()
    {
        $start = date('Y-m-01 00:01:00', strtotime('last Month'));
        $last = date('Y-m-t 23:59:59', strtotime('last Month'));
        $count = PackageDetail::whereBetween('created_at', [$start, $last])->count();
        return $count * 2;
    }

    public function daoIncomeDis()
    {
        
        $cto = $this->monthlyCTO();
        $members = MemberDetail::where([['status', 'Active'], ['dao_status', 1]])->get();
        $membersCount = count($members);
        if ($cto > 0 && $membersCount > 0) {
            $total_amount = $cto / 100 * 5;
            $amount = $total_amount / $membersCount;
            foreach ($members as $value) {
                $memberid = $value->memberid;
                $capping = capping($memberid);
                $achieved = Income3xachieved($memberid);
                $balance = $capping - $achieved;
                $amount = $balance <= $amount ? $balance : $amount;

                $insert = new DaoIncome();
                $insert->memberid = $memberid;
                $insert->monthly_cto = $cto;
                $insert->members = $membersCount;
                $insert->total_amount = $total_amount;
                $insert->amount = $amount;
                $insert->dao_rank = 'Member';
                $insert->status = 'Paid';
                $insert->save();

                // Master ID find
                $master = MemberDetail::where('memberid', $value->masterid)->first();

                // Master wallet mein income add
                if ($amount > 0 && $master) {

                    $wallet = $master->wallet;
                    $master->wallet += $amount;
                    $master->save();

                    walletTransfer(
                        $master->memberid,
                        $amount,
                        'debit',
                        $wallet,
                        'DAO Income',
                        'DAO Income amount has been transferred into Master wallet from Slave ID ' . $memberid
                    );
                }
            }
        }

    }


    public function recoveryIncomeDis()
    {
        $now = Carbon::now();

        $members = MemberDetail::where([
            ['status', 'Active'],
            ['package', '>', 0],
        ])->get();

        foreach ($members as $value) {

            $memberid = $value->memberid;
            $packageAmount = (float) $value->package;

            if ($packageAmount <= 0) {
                continue;
            }

            // Member must have been active for at least 1 month
            $activeFrom = $value->activated_at ?? $value->package_activated_at ?? $value->created_at;

            if (!$activeFrom || Carbon::parse($activeFrom)->copy()->addMonthNoOverflow()->gt($now)) {
                continue;
            }

            // If Single Leg Income grew within the last 1 month, Recovery Income stops/pauses
            $lastSingleLeg = SingleLegIncome::where('memberid', $memberid)
                ->where('status', 'Paid')
                ->whereNotNull('created_at')
                ->latest('created_at')
                ->first();

            if ($lastSingleLeg && Carbon::parse($lastSingleLeg->created_at)->copy()->addMonthNoOverflow()->gt($now)) {
                continue;
            }

            // Monthly payout guard: skip if recovery was already paid within the last 1 month
            $lastRecovery = RecoveryIncome::where('memberid', $memberid)
                ->where('status', 'Paid')
                ->whereNotNull('created_at')
                ->latest('created_at')
                ->first();

            if ($lastRecovery && Carbon::parse($lastRecovery->created_at)->copy()->addMonthNoOverflow()->gt($now)) {
                continue;
            }

            // Cap recovery strictly at 100% of package amount
            $alreadyRecovered = (float) RecoveryIncome::where('memberid', $memberid)
                ->where('status', 'Paid')
                ->sum('amount');

            $package_amount = $packageAmount * 1.5;

            $remainingCap = round($package_amount - $alreadyRecovered, 4);

            if ($remainingCap <= 0) {
                continue;
            }

            $monthlyAmount = round($package_amount * 5 / 100, 4);

            $amount = $remainingCap <= $monthlyAmount ? $remainingCap : $monthlyAmount;

            if ($amount > 0) {

                $installment = RecoveryIncome::where('memberid', $memberid)->count() + 1;

                $insert = new RecoveryIncome();
                $insert->memberid = $memberid;
                $insert->package_amount = $package_amount;
                $insert->rate = 5;
                $insert->installment = $installment;
                $insert->amount = $amount;
                $insert->total_recovered = round($alreadyRecovered + $amount, 4);
                $insert->status = 'Paid';
                $insert->save();

                // Master ID find
                $master = MemberDetail::where('memberid', $value->masterid)->first();

                // Master wallet mein income add
                if ($amount > 0 && $master) {

                    $wallet = $master->wallet;
                    $master->wallet += $amount;
                    $master->save();

                    walletTransfer(
                        $master->memberid,
                        $amount,
                        'debit',
                        $wallet,
                        'Recovery Income',
                        'Recovery Income amount has been transferred into Master wallet from Slave ID ' . $memberid
                    );
                }
            }
        }
    }

    public function fakeids(Request $request)
    {
        set_time_limit(0);

        // Apni sponsorid, position ('Left' ya 'Right') aur count yahan set karein ya query params se pass karein
        $sponsorid = $request->input('sponsorid', 'QRB123456');
        $position = ucfirst(strtolower((string) $request->input('position', 'Left')));
        $count = (int) $request->input('count', 1);
        $package_amount = 20;

        if (!in_array($position, ['Left', 'Right'], true)) {
            return response()->json(['status' => false, 'message' => 'Position must be Left or Right.'], 422);
        }

        if ($count < 1) {
            return response()->json(['status' => false, 'message' => 'Count must be at least 1.'], 422);
        }

        $sponsor = MemberDetail::where('memberid', $sponsorid)->first();
        if (!$sponsor) {
            return response()->json(['status' => false, 'message' => 'Sponsor ID not found: ' . $sponsorid], 404);
        }

        $createdIds = [];

        for ($i = 1; $i <= $count; $i++) {
            $memid = userId();

            $var = new MemberDetail();
            $var->memberid = $memid;
            $var->masterid = $memid;
            $var->sponsorid = $sponsorid;
            $var->position = $position;
            $var->name = 'User ' . $memid;
            $var->email = strtolower($memid) . '@example.com';
            $var->mobile = '9' . str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
            $var->password = Hash::make('123456');
            $var->txn_password = Hash::make('123456');
            $var->country = $sponsor->country ?? 'India';
            $var->status = 'Active';
            $var->activated_at = now();
            $var->package = $package_amount;
            $var->self_biz = $package_amount;
            $var->team_biz = $package_amount;
            $var->save();

            $staking = new PackageDetail();
            $staking->memberid = $memid;
            $staking->package = $package_amount;
            $staking->package_value = $package_amount;
            $staking->package_type = 'Activaction';
            $staking->status = 'Active';
            $staking->save();

            updateUpline($sponsorid, $memid);
            binary_count_update($memid, $sponsorid, $position);
            addPlacementId($memid, $sponsorid, $position);

            $var->refresh();
            updateDownline($sponsorid);
            app(\App\Services\PoolService::class)->enterV1Pool($memid);

            binary_biz_update($memid, $var->placementid, $position, $package_amount);
            team_biz_update($sponsorid, $package_amount);

            $createdIds[] = $memid;

            if ($i < $count) {
                sleep(1);
            }
        }

        return response()->json([
            'status' => true,
            'sponsorid' => $sponsorid,
            'position' => $position,
            'count' => count($createdIds),
            'package' => $package_amount,
            'created_ids' => $createdIds,
        ]);
    }
}


