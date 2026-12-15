<?php

namespace App\Http\Controllers;

use App\Models\DaoIncome;
use App\Models\MemberDetail;
use App\Models\PackageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DaoController extends Controller
{
    public function daoActivation()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();
        $result['isDaoActive'] = ((int) ($result['data']->dao_status ?? 0) === 1);
        return view('member.dao.dao-activation', $result);
    }

    public function daoDetails()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();
        $result['sdata'] = PackageDetail::where('memberid', $result['data']['memberid'])
            ->where('package_type', 'DAO Activation')
            ->orderby('created_at', 'desc')
            ->get();
        return view('member.dao.dao-details')->with($result);
    }

    public function daoIncome()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();
        $result['sData'] = DaoIncome::where('memberid', $memberid)->orderby('created_at', 'desc')->get();
        return view('member.dao.dao-incomes')->with($result);
    }

    public function stakingIncomes()
    {
        return $this->daoIncome();
    }

    public function daoBinaryIncomes()
    {
        $memberid = session('MEMBER_ID');
        $result['data'] = MemberDetail::where('memberid', $memberid)->first();
        $result['binaryData'] = Schema::hasTable('dao_binary_incomes')
            ? DB::table('dao_binary_incomes')
                ->where('memberid', $memberid)
                ->orderByDesc(Schema::hasColumn('dao_binary_incomes', 'closing_date') ? 'closing_date' : 'created_at')
                ->get()
            : collect();
        return view('member.dao.dao-binary-incomes')->with($result);
    }

    // public function createStaking(Request $request, PackageService $packageService)
    // {
    //     $request->validate([
    //         'memberid' => 'required',
    //         'stak_package' => 'required|numeric',
    //         'txn_password' => 'required'
    //     ]);

    //     $memberid = session('MEMBER_ID');
    //     $amount = (float) $request->post('stak_package');
    //     $member = MemberDetail::where('memberid', $memberid)->first();

    //     if (!Hash::check($request->post('txn_password'), $member->txn_password)) {
    //         session()->flash('failedMsg', 'Entered Transaction Password do not match');
    //         return redirect()->back();
    //     }

    //     try {
    //         if ((float) $member->package > 0) {
    //             $packageService->upgradePackage($memberid, $amount);
    //         } else {
    //             $packageService->activatePackage($memberid, $amount);
    //         }
    //     } catch (\Throwable $e) {
    //         session()->flash('failedMsg', $e->getMessage());
    //         return redirect()->back();
    //     }

    //     session()->flash('successMsg', 'Investment has been created successfully.');
    //     return redirect()->back();
    // }

    public function createDao(Request $request)
    {
        $request->validate([
            'memberid' => 'required',
            'amount' => 'required|numeric',
            'txn_password' => 'required',
        ]);

        $memberid = session('MEMBER_ID');
        $amount = 1250;
        $txnPass = $request->post('txn_password');
        $packageName = 'DAO';

        if ((float) $request->post('amount') !== (float) $amount) {
            session()->flash('failedMsg', 'Invalid DAO activation amount. Fixed DAO amount is $1,250.');
            return redirect()->back()->withInput();
        }

        $member = MemberDetail::where('memberid', $memberid)->first();
        if (!$member) {
            session()->flash('failedMsg', 'Member not found.');
            return redirect()->back();
        }

        if ($member->status !== 'Active') {
            session()->flash('failedMsg', 'Your account is not active. Please activate your account first.');
            return redirect()->back();
        }

        if (!Hash::check($txnPass, $member->txn_password)) {
            session()->flash('failedMsg', 'Entered transaction password does not match.');
            return redirect()->back();
        }

        $result = DB::transaction(function () use ($memberid, $amount, $packageName) {
            $memUpdate = MemberDetail::where('memberid', $memberid)->lockForUpdate()->first();

            if (!$memUpdate || $memUpdate->status !== 'Active') {
                return ['ok' => false, 'message' => 'Your account is not active. Please activate your account first.'];
            }

            // DAO activation runs strictly on member_details.dao_status
            if ((int) ($memUpdate->dao_status ?? 0) === 1) {
                return ['ok' => false, 'message' => 'Your DAO package is already activated.'];
            }

            $p2p_wallet = (float) $memUpdate->p2p_wallet;
            if ($amount > $p2p_wallet) {
                return ['ok' => false, 'message' => 'DAO amount must not be greater than fund wallet.'];
            }

            $sponsorid = $memUpdate->sponsorid;
            $placementid = $memUpdate->placementid;
            $position = $memUpdate->position;

            $pkg = new PackageDetail();
            $pkg->memberid = $memberid;
            $pkg->masterid = $memberid;
            $pkg->package = $amount;
            $pkg->package_type = 'DAO Activation';
            $pkg->package_value = (int) $amount;
            $pkg->status = 'Active';
            $pkg->save();

            $memUpdate->dao_status = 1;
            $memUpdate->dao_package = $amount;
            $memUpdate->dao_self_biz += $amount;
            $memUpdate->dao_team_biz += $amount;
            $memUpdate->p2p_wallet = $p2p_wallet - $amount;
            $memUpdate->save();

            dao_team_biz_update($sponsorid, $amount);
            binary_biz_update($memberid, $placementid, $position, $amount);

            walletTransfer(
                $memberid,
                $amount,
                'credit',
                $p2p_wallet,
                'DAO Activation',
                'Member ' . $memberid . ' DAO Activation ' . $amount . ' $ deducted from Fund wallet',
                'DAO-' . $pkg->id
            );

            return ['ok' => true];
        });

        if (!$result['ok']) {
            session()->flash('failedMsg', $result['message']);
            return redirect()->back()->withInput();
        }

        session()->flash('successMsg', 'Your DAO activation ($1,250) has been completed successfully.');
        return redirect()->back();
    }

    public function createDaoTopup(Request $request,  $packageService)
    {
        $request->validate([
            'dao_package' => 'required|numeric',
            'txn_password' => 'required'
        ]);

        $memberid = session('MEMBER_ID');
        $amount = (float) $request->post('dao_package');
        $member = MemberDetail::where('memberid', $memberid)->first();

        if (!Hash::check($request->post('txn_password'), $member->txn_password)) {
            session()->flash('failedMsg', 'Entered Transaction Password do not match');
            return redirect()->back();
        }

        try {
            $packageService->upgradePackage($memberid, $amount);
        } catch (\Throwable $e) {
            session()->flash('failedMsg', $e->getMessage());
            return redirect()->back();
        }

        session()->flash('successMsg', 'Package has been upgraded successfully.');
        return redirect()->back();
    }

    // public function breakAmount($id)
    // {
    //     $qry = DaoDetail::find($id);
    //     $memberid = $qry->memberid;
    //     if ($qry->status != 'Active') {
    //         session()->flash('failedMsg', 'This Investment is already Deactive');
    //         return redirect()->back();
    //     }
    //     $date = $qry->invest_date;
    //     $startdate = date('Y-m-d', strtotime($date . '+6 Months'));
    //     $invest_amount = $qry->invest_amount;
    //     if (date('Y-m-d') >= $startdate) {
    //         $service = $invest_amount * 10 / 100;
    //         $rate = 10;
    //     } else {
    //         $service = $invest_amount * 15 / 100;
    //         $rate = 15;
    //     }
    //     $net_amount = $invest_amount - $service;
    //     $qry->break_amount = $net_amount;
    //     $qry->rate = $rate;
    //     $qry->break_date = date('Y-m-d');
    //     $qry->deduction = $service;
    //     $qry->status = "Deactive";
    //     $qry->save();

    //     $member = MemberDetail::where('memberid', $memberid)->first();
    //     $principal = $member->principal_wallet;
    //     $member->principal_wallet += $net_amount;
    //     $member->save();

    //     walletTransfer($memberid, $net_amount, 'debit', $principal, 'principal withdrawal', 'principal withdrawal Amount Added into principal wallet.');

    //     session()->flash('successMsg', 'Investment has been Break successfully.');
    //     return redirect()->back();
    // }

    public function claimROI(Request $request)
    {
        $request->validate([
            'memberid' => 'required'
        ]);

        $memberid = $request->post('memberid');
        $member = MemberDetail::where('memberid', $memberid)->first();
        if (!$member) {
            session()->flash('failedMsg', 'Member not found.');
            return redirect()->back();
        }

        if ($member->status != 'Active') {
            session()->flash('failedMsg', 'Please activate your account first');
            return redirect()->back();
        }


        $check = DaoIncome::where('memberid', $memberid)->whereDate('created_at', date('Y-m-d'))->first();
        if (!isset($check)) {
            session()->flash('failedMsg', 'Your trade is deactive.');
            return redirect()->back();
        }

        if (isset($check) && $check->status == 'Paid') {
            session()->flash('failedMsg', 'Trade already placed. Try again tomorrow.');
            return redirect()->back();
        }

        $totalROI = $check->amount;
        $wallet = $member->wallet;
        $member->wallet += $totalROI;
        $member->save();

        DaoIncome::where([['memberid', $memberid], ['status', 'Unclaimed']])->whereDate('created_at', date('Y-m-d'))->update(['status' => 'Paid']);
        walletTransfer($memberid, $totalROI, 'debit', $wallet, 'Daily Profit', 'Daily Profit amount has been added to your P2P wallet.');

        session()->flash('successMsg', 'Trade placed successfully');
        return redirect()->back();
    }
}
