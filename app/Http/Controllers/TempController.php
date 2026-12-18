<?php

namespace App\Http\Controllers;

use App\Models\BinaryIncome;
use App\Models\DaoIncome;
use App\Models\RewardIncome;
use App\Models\LevelIncome;
use App\Models\MemberDetail;
use App\Models\PackageDetail;
use App\Models\RecoveryIncome;
use App\Models\RecycleId;
use App\Models\SetRate;
use App\Models\SingleLegIncome;
use App\Models\StakingDetail;
use App\Models\StakingIncome;
use App\Models\WithdrawalRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;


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
                $masterid = $member['masterid'];

                if ($matching > 0) {

                    $rate = 3;

                    $capping = capping($memberid);
                    $achieved = Income3xachieved($memberid);
                    $balance = $capping - $achieved;

                    $c_amount = $rate * $matching / 100;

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
                    $var->masterid = $masterid;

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
            $masterid = $value['masterid'];
            $name = getName($memberid);
            $share = $value['amount'];
            $sponsorid = getSponsorid($memberid);

            $limit = 16;
            for ($i = 1; $i < $limit; $i++) {
                $level = $i;

                $level_amount = $share / 100 * levelRate($level);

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
                        $insert->masterid = $masterid;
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
            $masterid = $value->masterid;

            $activated_at = $value->activated_at;

            $totalMembers = MemberDetail::where('activated_at', '>=', $activated_at)->where('memberid', '!=', $memberid)->count();

            if ($totalMembers >= 5) {
                $amount = 10;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->masterid = $masterid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->pool = 'Pool 1';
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
            $masterid = $value->masterid;

            $activated_at = $value->pool2_activated_at;
            if (!$activated_at) {
                continue;
            }

            if (SingleLegIncome::where('memberid', $memberid)->where('amount', 20)->where('status', 'Paid')->exists()) {
                continue;
            }

            $totalMembers = MemberDetail::where('pool2_activated_at', '>=', $activated_at)->where('memberid', '!=', $memberid)->count();

            if ($totalMembers >= 4) {
                $amount = 20;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->masterid = $masterid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->pool = 'Pool 2';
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
            $masterid = $value->masterid;

            $activated_at = $value->pool3_activated_at;
            if (!$activated_at) {
                continue;
            }

            if (SingleLegIncome::where('memberid', $memberid)->where('amount', 30)->where('status', 'Paid')->exists()) {
                continue;
            }

            $totalMembers = MemberDetail::where('pool3_activated_at', '>=', $activated_at)->where('memberid', '!=', $memberid)->count();

            if ($totalMembers >= 3) {
                $amount = 30;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->masterid = $masterid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->pool = 'Pool 3';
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
            $masterid = $value->masterid;

            $activated_at = $value->pool4_activated_at;
            if (!$activated_at) {
                continue;
            }

            if (SingleLegIncome::where('memberid', $memberid)->where('amount', 50)->where('status', 'Paid')->exists()) {
                continue;
            }

            $totalMembers = MemberDetail::where('pool4_activated_at', '>=', $activated_at)->where('memberid', '!=', $memberid)->count();

            if ($totalMembers >= 2) {
                $amount = 50;

                if ($amount > 0) {

                    $insert = new SingleLegIncome;
                    $insert->memberid = $memberid;
                    $insert->masterid = $masterid;
                    $insert->team = $totalMembers;
                    $insert->amount = $amount;
                    $insert->status = 'Paid';
                    $insert->level_status = 0;
                    $insert->pool = 'Pool 4';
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

                        if ($value->member_type == 'Master') {
                            // generate two slave ids for the member (Master)
                            generateTwoSlaveIdsMaster($value, $memberid);
                        } else {
                            // generate two slave ids for the member (Slave)
                            generateTwoSlaveIdsSlave($value, $memberid);
                        }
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
        $start = date('Y-m-01 00:00:00', strtotime('last Month'));
        $last = date('Y-m-t 23:59:59', strtotime('last Month'));
        $count = PackageDetail::whereBetween('created_at', [$start, $last])->count();
        return $count * 2;
    }

    public function daoIncomeDis()
    {
        $cto = $this->monthlyCTO();
        $members = MemberDetail::where([['status', 'Active'], ['dao_status', 1]])->get();
        $membersCount = count($members);

        if ($cto <= 0 || $membersCount <= 0) {
            return;
        }

        $total_amount = ($cto / 100) * 5;
        $perMemberAmount = $total_amount / $membersCount;
        $now = Carbon::now();

        foreach ($members as $value) {
            $memberid = $value->memberid;
            $masterid = $value->masterid;

            // Monthly duplicate payout guard
            $alreadyPaid = DaoIncome::where('memberid', $memberid)
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->exists();
            if ($alreadyPaid) {
                continue;
            }

            $capping = capping($memberid);
            $achieved = Income3xachieved($memberid);
            $balance = $capping - $achieved;
            $amount = $balance <= $perMemberAmount ? $balance : $perMemberAmount;

            if ($amount <= 0) {
                continue;
            }

            DB::transaction(function () use ($value, $memberid, $masterid, $cto, $membersCount, $total_amount, $amount) {
                $insert = new DaoIncome();
                $insert->memberid = $memberid;
                $insert->masterid = $masterid;
                $insert->monthly_cto = $cto;
                $insert->members = $membersCount;
                $insert->total_amount = $total_amount;
                $insert->amount = $amount;
                $insert->dao_rank = 'Member';
                $insert->status = 'Paid';
                $insert->save();

                // Master ID find
                $master = MemberDetail::where('memberid', $value->masterid)
                    ->lockForUpdate()
                    ->first();

                // Master wallet mein income add
                if ($master) {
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
            });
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
            $masterid = $value->masterid;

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
                $insert->masterid = $masterid;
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

        $sponsorid = trim((string) $request->input('sponsorid', ''));
        $position = ucfirst(strtolower(trim((string) $request->input('position', 'Left'))));
        $count = $request->input('count');
        $package_amount = 20;

        $validator = Validator::make(
            [
                'sponsorid' => $sponsorid,
                'position' => $position,
                'count' => $count,
            ],
            [
                'sponsorid' => 'required|string',
                'position' => 'required|in:Left,Right',
                'count' => 'required|integer|min:1|max:500',
            ],
            [
                'count.max' => 'Maximum 500 fake IDs can be generated at a time.',
                'count.min' => 'Count must be at least 1.',
            ]
        );

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $count = (int) $count;
        $sponsor = MemberDetail::where('memberid', $sponsorid)->first();
        if (!$sponsor) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Sponsor ID not found: ' . $sponsorid], 404);
            }
            session()->flash('failedMsg', 'Member ID not found: ' . $sponsorid);
            return redirect()->back()->withInput();
        }

        $hasMasterId = Schema::hasColumn('member_details', 'masterid');
        $hasMemberType = Schema::hasColumn('member_details', 'member_type');
        if ($hasMemberType && $sponsor->member_type !== 'Master') {
            $errMsg = 'Only Master ID can be used as Sponsor ID. Slave ID is not allowed: ' . $sponsorid;
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => $errMsg], 422);
            }
            session()->flash('failedMsg', $errMsg);
            return redirect()->back()->withInput();
        }

        $passwordHash = Hash::make('123456');
        $hasPkgMasterId = Schema::hasColumn('package_details', 'masterid');
        $hasPkgTxnDate = Schema::hasColumn('package_details', 'txn_date');
        $hasPkgOrderId = Schema::hasColumn('package_details', 'order_id');
        $hasPkgPayMode = Schema::hasColumn('package_details', 'payment_mode');
        $poolService = app(\App\Services\PoolService::class);
        $now = now();

        $createdIds = [];

        for ($i = 1; $i <= $count; $i++) {
            $createdIds[] = DB::transaction(function () use ($i, $sponsorid, $sponsor, $position, $package_amount, $passwordHash, $hasMasterId, $hasMemberType, $hasPkgMasterId, $hasPkgTxnDate, $hasPkgOrderId, $hasPkgPayMode, $poolService, $now) {
                $memid = userId();

                $var = new MemberDetail();
                $var->memberid = $memid;
                if ($hasMasterId) {
                    $var->masterid = $memid;
                }
                if ($hasMemberType) {
                    $var->member_type = 'Master';
                }
                $var->sponsorid = $sponsorid;
                $var->position = $position;
                $var->name = 'User ' . $memid;
                $var->email = strtolower($memid) . '@example.com';
                $var->mobile = '9' . str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
                $var->password = $passwordHash;
                $var->txn_password = $passwordHash;
                $var->country = $sponsor->country ?? 'India';
                $var->status = 'Active';
                $var->activated_at = $now;
                $var->package = $package_amount;
                $var->self_biz = $package_amount;
                $var->team_biz = $package_amount;
                $var->save();

                $staking = new PackageDetail();
                if ($hasPkgTxnDate) {
                    $staking->txn_date = $now;
                }
                if ($hasPkgOrderId) {
                    $staking->order_id = 'FAKE' . $memid . $i;
                }
                $staking->memberid = $memid;
                if ($hasPkgMasterId) {
                    $staking->masterid = $memid;
                }
                $staking->package = $package_amount;
                $staking->package_value = $package_amount;
                $staking->package_type = 'Activaction';
                if ($hasPkgPayMode) {
                    $staking->payment_mode = 'Admin';
                }
                $staking->status = 'Active';
                $staking->save();

                updateUpline($sponsorid, $memid);
                binary_count_update($memid, $sponsorid, $position);
                addPlacementId($memid, $sponsorid, $position);

                $var->refresh();
                updateDownline($sponsorid);
                $poolService->enterV1Pool($memid);

                binary_biz_update($memid, $var->placementid, $position, $package_amount);
                team_biz_update($sponsorid, $package_amount);

                return $memid;
            }, 5);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'sponsorid' => $sponsorid,
                'position' => $position,
                'count' => count($createdIds),
                'package' => $package_amount,
                'created_ids' => $createdIds,
            ]);
        }

        session()->flash('successMsg', count($createdIds) . ' Fake ID(s) generated successfully under ' . $sponsorid . ' (' . $position . ').');
        return redirect()->back()->with([
            'createdIds' => $createdIds,
            'fakeSponsor' => $sponsorid,
            'fakePosition' => $position,
        ]);
    }

    /**
     * Generate 62 $20 Slave IDs (4 per minute via cron) for DAO-activated members
     * once their 4x capping is completed, tracking progress in recycle_ids.
     */

    public function daoRecycleIds()
    {
        if (!Schema::hasTable('recycle_ids')) {
            return response()->json(['status' => false, 'message' => 'recycle_ids table does not exist.'], 500);
        }

        $daoMembers = MemberDetail::where([
            ['status', 'Active'],
            ['dao_status', 1],
        ])->get();

        foreach ($daoMembers as $member) {
            $memberid = $member->memberid;
            $cap = (float) capping($memberid);
            $achieved = (float) Income3xachieved($memberid);

            if ($cap <= 0 || $achieved < $cap) {
                continue;
            }

            $existing = RecycleId::where('memberid', $memberid)->first();
            if (!$existing) {
                $rec = new RecycleId();
                $rec->memberid = $memberid;
                $rec->memberid = $memberid;
                $rec->total_ids = 62;
                $rec->created_count = 0;
                $rec->slave_ids = [];
                $rec->status = 'Processing';
                $rec->save();
            }
        }

        $pendingRecycles = RecycleId::where('status', 'Processing')
            ->whereColumn('created_count', '<', 'total_ids')
            ->get();

        $totalCreatedThisRun = 0;
        $package_amount = 20;

        foreach ($pendingRecycles as $pending) {
            $createdForMember = DB::transaction(function () use ($pending, $package_amount): int {
                $recycle = RecycleId::whereKey($pending->id)->lockForUpdate()->first();
                if (!$recycle || $recycle->status !== 'Processing' || $recycle->created_count >= $recycle->total_ids) {
                    return 0;
                }

                $master = MemberDetail::where('memberid', $recycle->memberid)->lockForUpdate()->first();
                if (!$master || $master->status !== 'Active') {
                    return 0;
                }

                $batchSize = min(4, (int) $recycle->total_ids - (int) $recycle->created_count);
                $slaveIds = is_array($recycle->slave_ids) ? $recycle->slave_ids : [];
                $now = now();
                $memberid = $master->memberid;

                for ($i = 1; $i <= $batchSize; $i++) {
                    $nextIndex = (int) $recycle->created_count + 1;
                    $position = ($nextIndex % 2 === 1) ? 'Left' : 'Right';

                    $memid = userId();
                    $var = new MemberDetail();
                    $var->memberid = $memid;
                    $var->masterid = $memberid;
                    $var->sponsorid = $memberid;
                    $var->position = $position;
                    $var->name = $master->name;
                    $var->email = $master->email;
                    $var->mobile = $master->mobile;
                    $var->password = $master->password;
                    $var->txn_password = $master->txn_password;
                    $var->country = $master->country;
                    $var->member_type = 'Slave';
                    $var->status = 'Active';
                    $var->activated_at = $now;
                    $var->package = $package_amount;
                    $var->self_biz = $package_amount;
                    $var->team_biz = $package_amount;
                    $var->save();

                    $staking = new PackageDetail();
                    $staking->memberid = $memid;
                    $staking->masterid = $memberid;
                    $staking->package = $package_amount;
                    $staking->package_value = $package_amount;
                    $staking->package_type = 'Activaction';
                    $staking->status = 'Active';
                    $staking->save();

                    updateDownline($memberid);
                    app(\App\Services\PoolService::class)->enterV1Pool($memid);

                    $wallet = $master->wallet;
                    $master->wallet -= $package_amount;
                    $master->save();

                    updateUpline($memberid, $memid);
                    binary_count_update($memid, $memberid, $position);
                    addPlacementId($memid, $memberid, $position);

                    $var->refresh();
                    binary_biz_update($memid, $var->placementid, $position, $package_amount);
                    team_biz_update($memberid, $package_amount);

                    walletTransfer(
                        $memberid,
                        $package_amount,
                        'credit',
                        $wallet,
                        'Activaction',
                        'Member ' . $memid . ' Activaction ' . $package_amount . ' $ deducted from Fund wallet'
                    );

                    $recycle->created_count = $nextIndex;
                    $slaveIds[] = $memid;
                }

                $recycle->slave_ids = $slaveIds;
                if ($recycle->created_count >= $recycle->total_ids) {
                    $recycle->status = 'Completed';
                    $recycle->completed_at = $now;
                }
                $recycle->save();

                return $batchSize;
            });

            $totalCreatedThisRun += $createdForMember;
        }

        return response()->json([
            'status' => true,
            'created_this_run' => $totalCreatedThisRun,
        ]);
    }

}


