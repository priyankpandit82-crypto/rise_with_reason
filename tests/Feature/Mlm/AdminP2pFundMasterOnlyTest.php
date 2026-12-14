<?php

namespace Tests\Feature\Mlm;

use App\Http\Controllers\AdminController;
use App\Models\ImportFund;
use App\Models\WalletTransfer;
use Illuminate\Http\Request;

class AdminP2pFundMasterOnlyTest extends MlmTestCase
{
    public function test_get_master_member_allows_master_and_rejects_slave(): void
    {
        $master = $this->makeMember([
            'memberid' => 'MAST001',
            'name' => 'Master User',
            'status' => 'Active',
            'p2p_wallet' => 150,
        ]);
        $master->member_type = 'Master';
        $master->save();

        $slave = $this->makeMember([
            'memberid' => 'SLAV001',
            'name' => 'Slave User',
            'status' => 'Active',
            'p2p_wallet' => 50,
        ]);
        $slave->member_type = 'Slave';
        $slave->save();

        $controller = new AdminController();

        $masterRes = $controller->getMasterMember(Request::create('/admin/getMasterMember', 'POST', [
            'memberid' => 'MAST001',
        ]))->getData(true);

        $this->assertSame(1, $masterRes['code']);
        $this->assertStringContainsString('Master User', $masterRes['data']);
        $this->assertStringContainsString('150.00', $masterRes['data']);

        $slaveRes = $controller->getMasterMember(Request::create('/admin/getMasterMember', 'POST', [
            'memberid' => 'SLAV001',
        ]))->getData(true);

        $this->assertSame(0, $slaveRes['code']);
        $this->assertStringContainsString('Slave ID cannot be used', $slaveRes['data']);
    }

    public function test_admin_add_and_deduct_funds_operate_strictly_on_master_p2p_wallet(): void
    {
        $master = $this->makeMember([
            'memberid' => 'MAST100',
            'status' => 'Active',
            'wallet' => 500,
            'p2p_wallet' => 100,
        ]);
        $master->member_type = 'Master';
        $master->save();

        $slave = $this->makeMember([
            'memberid' => 'SLAV100',
            'status' => 'Active',
            'wallet' => 500,
            'p2p_wallet' => 100,
        ]);
        $slave->member_type = 'Slave';
        $slave->save();

        $controller = new AdminController();

        // Add $250 to Master -> only p2p_wallet increases; main wallet stays 500
        $controller->addMemFunds(Request::create('/admin/addMemFunds', 'POST', [
            'memberid' => 'MAST100',
            'wallet_type' => 'Fund Wallet',
            'amount' => 250,
        ]));

        $master->refresh();
        $this->assertEquals(350.0, (float) $master->p2p_wallet);
        $this->assertEquals(500.0, (float) $master->wallet);
        $this->assertSame('Amount has been added successfully to P2P wallet', session('successMsg'));

        // Deduct $120 from Master -> only p2p_wallet decreases; main wallet stays 500
        $controller->deductMemFunds(Request::create('/admin/deductMemFunds', 'POST', [
            'memberid' => 'MAST100',
            'wallet_type' => 'Fund Wallet',
            'amount' => 120,
        ]));

        $master->refresh();
        $this->assertEquals(230.0, (float) $master->p2p_wallet);
        $this->assertEquals(500.0, (float) $master->wallet);
        $this->assertSame(2, ImportFund::where('memberid', 'MAST100')->where('wallet_type', 'Fund Wallet')->count());
        $this->assertSame(2, WalletTransfer::where('memberid', 'MAST100')->count());

        // Attempting to deduct more than p2p_wallet (even though main wallet has 500) must fail
        $controller->deductMemFunds(Request::create('/admin/deductMemFunds', 'POST', [
            'memberid' => 'MAST100',
            'wallet_type' => 'Fund Wallet',
            'amount' => 400,
        ]));

        $master->refresh();
        $this->assertEquals(230.0, (float) $master->p2p_wallet);
        $this->assertStringContainsString('P2P wallet balance', session('failedMsg'));

        // Slave add & deduct both rejected without modifying p2p_wallet or logs
        $controller->addMemFunds(Request::create('/admin/addMemFunds', 'POST', [
            'memberid' => 'SLAV100',
            'wallet_type' => 'Fund Wallet',
            'amount' => 50,
        ]));
        $this->assertStringContainsString('Slave IDs cannot add or deduct funds', session('failedMsg'));

        $controller->deductMemFunds(Request::create('/admin/deductMemFunds', 'POST', [
            'memberid' => 'SLAV100',
            'wallet_type' => 'Fund Wallet',
            'amount' => 50,
        ]));
        $this->assertStringContainsString('Slave IDs cannot add or deduct funds', session('failedMsg'));

        $slave->refresh();
        $this->assertEquals(100.0, (float) $slave->p2p_wallet);
        $this->assertEquals(500.0, (float) $slave->wallet);
        $this->assertSame(0, ImportFund::where('memberid', 'SLAV100')->count());
    }

    public function test_admin_add_and_deduct_reject_non_p2p_wallet_type_and_views_show_only_p2p_wallet(): void
    {
        $response = $this->withSession(['ADMIN_LOGIN' => true, 'ADMIN_ID' => 1])->post('/admin/addMemFunds', [
            'memberid' => 'ANY001',
            'wallet_type' => 'Wallet',
            'amount' => 50,
        ]);
        $response->assertSessionHasErrors('wallet_type');

        $deductResponse = $this->withSession(['ADMIN_LOGIN' => true, 'ADMIN_ID' => 1])->post('/admin/deductMemFunds', [
            'memberid' => 'ANY001',
            'wallet_type' => 'Wallet',
            'amount' => 50,
        ]);
        $deductResponse->assertSessionHasErrors('wallet_type');

        $controller = new AdminController();
        $addHtml = $controller->addFunds()->render();
        $deductHtml = $controller->deductFunds()->render();

        foreach ([$addHtml, $deductHtml] as $html) {
            $this->assertStringContainsString('value="Fund Wallet"', $html);
            $this->assertStringContainsString('P2P Wallet', $html);
            $this->assertStringContainsString('Master Memberid', $html);
            $this->assertStringContainsString('/getMasterMember', $html);
            $this->assertStringNotContainsString('value="Wallet"', $html);
        }
    }
}
