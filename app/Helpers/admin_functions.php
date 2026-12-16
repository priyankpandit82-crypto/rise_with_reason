<?php

use App\Models\AddonBonusIncome;
use App\Models\MemberDetail;
use App\Models\ImportFund;
use App\Models\DirectIncome;
use App\Models\IbIncome;
use App\Models\LevelIncome;
use App\Models\PackageDetail;
use App\Models\PoolMember;
use App\Models\RewardIncome;
use App\Models\SpecialTradingBonus;
use App\Models\StakingDetail;
use App\Models\StakingIncome;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function totalMembersadmin()
{
    $count = MemberDetail::all();
    return count($count);
}

function totalActiveMembers()
{
    $count = MemberDetail::where('status', 'Active')->get();
    return count($count);
}

function totalTempMembers()
{
    $count = MemberDetail::where('status', 'Temp')->count();
    return $count;
}

function totalblockedMembers()
{
    $count = MemberDetail::where('status', 'Blocked')->count();
    return $count;
}

function todayStacking()
{
    $var = StakingDetail::whereDate('created_at', date('Y-m-d'))->sum('invest_amount');
    return $var;
}

function totalStaking()
{
    $var = StakingDetail::sum('invest_amount');
    return $var;
}

function todayPackages()
{
    $var = MemberDetail::whereDate('created_at', date('Y-m-d'))->sum('package');
    return $var;
}

function totalPackages()
{
    $var = MemberDetail::sum('package');
    return $var;
}

function todaysWithdrawal()
{
    $sum = WithdrawalRequest::where([['status', 'Approved'], ['payment_date', date('Y-m-d')]])->sum('gross_amount');
    return $sum;
}

function totalWithdrawal()
{
    $sum = WithdrawalRequest::where('status', 'Approved')->sum('gross_amount');
    return $sum;
}

function TodayinWallet()
{
    $sum = MemberDetail::where('status', 'Active')->whereDate('created_at', date('Y-m-d'))->sum('wallet');
    return $sum;
}

function totalinWallet()
{
    $sum = MemberDetail::where('status', 'Active')->sum('wallet');
    return $sum;
}

function totalinPrincipalWallet()
{
    $sum = MemberDetail::where('status', 'Active')->sum('principal_wallet');
    return $sum;
}

function TodayinFundWallet()
{
    $sum = MemberDetail::where('status', 'Active')->whereDate('created_at', date('Y-m-d'))->sum('p2p_wallet');
    return $sum;
}

function totalinFundWallet()
{
    $sum = MemberDetail::where('status', 'Active')->sum('p2p_wallet');
    return $sum;
}

function totalInc()
{
    $total = totalLevelInc()
        + totalRewardInc()
        + totalGlobalSingleLegInc()
        + totalBinaryInc()
        + totalDaoInc()
        + totalRecoveryInc();
    return $total;
}

function sumAdminIncomeTable(string $table): float
{
    if (!Schema::hasTable($table)) {
        return 0.0;
    }

    $query = DB::table($table);
    if (Schema::hasColumn($table, 'status')) {
        $query->where('status', 'Paid');
    }

    return (float) $query->sum('amount');
}

function totalGlobalSingleLegInc()
{
    return sumAdminIncomeTable('single_leg_incomes');
}

function totalBinaryInc()
{
    return sumAdminIncomeTable('binary_incomes');
}

function totalDaoBinaryInc()
{
    return sumAdminIncomeTable('dao_binary_incomes');
}

function totalDaoInc()
{
    return sumAdminIncomeTable('dao_incomes');
}

function totalRecoveryInc()
{
    return sumAdminIncomeTable('recovery_incomes');
}

function totalDaoAmount()
{
    if (!Schema::hasTable('package_details')) {
        return 0.0;
    }

    return (float) PackageDetail::where('package_type', 'DAO')
        ->where('status', 'Active')
        ->sum('package_value');
}

function totalDaoActiveCount()
{
    if (!Schema::hasTable('member_details') || !Schema::hasColumn('member_details', 'dao_status')) {
        return 0;
    }

    return (int) MemberDetail::where('dao_status', 1)->count();
}

function totalPoolEntries()
{
    if (!Schema::hasTable('pool_members')) {
        return 0;
    }

    return (int) PoolMember::count();
}

function totalPoolQualified()
{
    if (!Schema::hasTable('pool_members')) {
        return 0;
    }

    return (int) PoolMember::where('status', 'Qualified')->count();
}

function totalPoolRebirths()
{
    if (!Schema::hasTable('pool_members') || !Schema::hasColumn('pool_members', 'is_rebirth')) {
        return 0;
    }

    return (int) PoolMember::where('pool_code', 'V1')->where('is_rebirth', true)->count();
}

function totalPoolRetopups()
{
    if (!Schema::hasTable('pool_members') || !Schema::hasColumn('pool_members', 'retopup_triggered')) {
        return 0;
    }

    return (int) PoolMember::where('pool_code', 'V4')->where('retopup_triggered', true)->count();
}
function totalLevelInc()
{
    $var = LevelIncome::where('status', 'Paid')->sum('amount');
    return $var;
}

function totalStakingInc()
{
    $var = StakingIncome::where('status', 'Paid')->sum('amount');
    return $var;
}


function totalRewardInc()
{
    $var = RewardIncome::where('status', 'Paid')->sum('amount');
    return $var;
}


function totalDirectInc()
{
    $var = DirectIncome::where('status', 'Paid')->sum('amount');
    return $var;
}


function totalgrossAmount()
{
    $count = WithdrawalRequest::where('status', 'Approved')->sum('gross_amount');
    return $count;
}

function totalnetAmount()
{
    $count = WithdrawalRequest::where('status', 'Approved')->sum('net_amount');
    return $count;
}

function totaldeductions()
{
    $count = WithdrawalRequest::where('status', 'Approved')->sum('service_charge');
    return $count;
}

function totalFundImported()
{
    $count = ImportFund::where('status', 'Approved')->sum('amount');
    return $count;
}

function todaysFundImported()
{
    $count = ImportFund::where('status', 'Approved')->whereDate('created_at', date('Y-m-d'))->sum('amount');
    return $count;
}

// function todayInc()
// {
//     $total = todayLevelInc() + todayDailyLevelInc() + todayStackingInc() + todayClubInc();
//     return $total;
// }

function todayStackingInc()
{
    $var = StakingIncome::where('status', 'Paid')->whereDate('created_at', date('Y-m-d'))->sum('amount');
    return $var;
}



