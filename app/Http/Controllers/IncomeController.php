<?php

namespace App\Http\Controllers;

use App\Models\BinaryIncome;
use App\Models\DailyIncome;
use App\Models\SingleLegIncome;
use App\Models\DirectIncome;
use App\Models\IbIncome;
use App\Models\StakingIncome;
use App\Models\SpecialTradingBonus;
use App\Models\AddonBonusIncome;
use App\Models\LevelIncome;
use App\Models\MemberDetail;
use App\Models\RewardIncome;
use App\Models\StakingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class IncomeController extends Controller
{

   public function rewardDetails()
    {
        $result['data'] = MemberDetail::where('memberid', session('MEMBER_ID'))->first();
        return view('member.income.reward-details')->with($result);
    }

    public function levelIncomes()
    {
        $result['data'] = MemberDetail::where('memberid', session('MEMBER_ID'))->first();

        $result['levelData'] = LevelIncome::where([['masterid', $result['data']['memberid']], ['status', 'Paid']])->orderby('created_at', 'desc')->get();
        return view('member.income.level-incomes')->with($result);
        
    }
        
     public function rewardIncomes()
    {
        $result['data'] = MemberDetail::where('memberid', session('MEMBER_ID'))->first();

        $result['rewardData'] = RewardIncome::where('masterid', $result['data']['memberid'])->orderby('created_at', 'desc')->get();
        return view('member.income.reward-incomes')->with($result);
    }

    // public function globalSingleLegIncomes()
    // {
    //     $memberid = session('MEMBER_ID');
    //     $result['data'] = MemberDetail::where('memberid', $memberid)->first();

    //     $result['singleLegData'] = $this->fetchMemberIncomeRows('single_leg_incomes', $memberid);
    //     return view('member.income.global-single-leg-incomes')->with($result);
    // }

     public function globalSingleLegIncomes()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();

        $result['singleLegData'] = $this->fetchMemberIncomeRows('single_leg_incomes', $memberid, 'masterid');
        return view('member.income.global-single-leg-incomes')->with($result);
    }

    public function binaryIncomes()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();

        $result['binaryData'] = $this->fetchMemberIncomeRows('binary_incomes', $memberid, 'masterid');
        return view('member.income.binary-incomes')->with($result);
    }

    public function recoveryIncomes()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();

        $result['recoveryData'] = $this->fetchMemberIncomeRows('recovery_incomes', $memberid, 'masterid');
        return view('member.income.recovery-incomes')->with($result);
    }

    private function fetchMemberIncomeRows(string $table, ?string $memberid, string $filterColumn = 'memberid')
    {
        if (empty($memberid) || !Schema::hasTable($table)) {
            return collect();
        }

        $column = Schema::hasColumn($table, $filterColumn) ? $filterColumn : 'memberid';
        $orderCol = Schema::hasColumn($table, 'closing_date') ? 'closing_date' : 'created_at';
        return DB::table($table)
            ->where($column, $memberid)
            ->orderByDesc($orderCol)
            ->get();
    }

     // public function directIncomes()
    // {
    //     $result['data'] = MemberDetail::where('memberid', session('MEMBER_ID'))->first();
    //     $result['directData'] = DirectIncome::where('memberid', $result['data']['memberid'])->orderby('created_at', 'desc')->get();
    //     return view('member.income.direct-incomes')->with($result);
    // }

    // public function monthlyRoiIncomes()
    // {
    //     $result['data'] = MemberDetail::where('memberid', session('MEMBER_ID'))->first();
    //     $result['roiData'] = StakingIncome::where('memberid', $result['data']['memberid'])->orderby('created_at', 'desc')->get();
    //     return view('member.income.monthly-roi-incomes')->with($result);
    // }

}
