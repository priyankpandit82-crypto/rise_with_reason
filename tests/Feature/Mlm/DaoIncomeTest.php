<?php

namespace Tests\Feature\Mlm;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DaoController;
use App\Http\Controllers\MemberDetailController;
use App\Models\DaoIncome;
use App\Models\PackageDetail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DaoIncomeTest extends MlmTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('dash_messages')) {
            Schema::create('dash_messages', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('rank')->default(1);
                $table->string('title')->nullable();
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('member_details', function (Blueprint $table) {
            if (!Schema::hasColumn('member_details', 'masterid')) {
                $table->string('masterid')->nullable();
            }
        });

        if (!Schema::hasTable('reward_incomes')) {
            Schema::create('reward_incomes', function (Blueprint $table) {
                $table->increments('id');
                $table->string('memberid', 30);
                $table->string('rank', 100)->default('Basic');
                $table->string('reward', 255)->nullable();
                $table->decimal('amount', 10, 2)->default(0);
                $table->decimal('team_biz', 18, 2)->default(0);
                $table->string('type', 50)->default('Reward');
                $table->string('status', 50)->default('Paid');
                $table->tinyInteger('reward_status')->default(0);
                $table->timestamps();
            });
        }
    }

    public function test_dao_income_helpers_pages_and_dashboards_render_dao_incomes_data(): void
    {
        $member = $this->makeMember([
            'memberid' => 'DAOMEM01',
            'status' => 'Active',
        ]);
        $other = $this->makeMember([
            'memberid' => 'DAOMEM02',
            'status' => 'Active',
        ]);

        $paid = new DaoIncome();
        $paid->memberid = $member->memberid;
        $paid->monthly_cto = 500.00;
        $paid->members = 4;
        $paid->total_amount = 25.00;
        $paid->amount = 12.50;
        $paid->dao_rank = 'Member';
        $paid->status = 'Paid';
        $paid->save();

        $paidOther = new DaoIncome();
        $paidOther->memberid = $other->memberid;
        $paidOther->monthly_cto = 500.00;
        $paidOther->members = 4;
        $paidOther->total_amount = 25.00;
        $paidOther->amount = 7.50;
        $paidOther->dao_rank = 'Founder';
        $paidOther->status = 'Paid';
        $paidOther->save();

        $unpaid = new DaoIncome();
        $unpaid->memberid = $member->memberid;
        $unpaid->monthly_cto = 100.00;
        $unpaid->members = 2;
        $unpaid->total_amount = 5.00;
        $unpaid->amount = 99.00;
        $unpaid->dao_rank = 'Member';
        $unpaid->status = 'Pending';
        $unpaid->save();

        $this->assertEquals(12.50, totalDaoIncome($member->memberid));
        $this->assertEquals(12.50, totalIncome($member->memberid));
        $this->assertEquals(20.00, totalDaoInc());
        $this->assertEquals(20.00, totalInc());

        // Member DAO Income page (/member/dao/dao-income -> DaoController::daoIncome)
        session(['MEMBER_ID' => $member->memberid]);
        $memberPageHtml = (new DaoController())->daoIncome()->render();
        $this->assertStringContainsString('DAO Income', $memberPageHtml);
        $this->assertStringContainsString('DAO Rank', $memberPageHtml);
        $this->assertStringContainsString('Monthly CTO', $memberPageHtml);
        $this->assertStringContainsString('Members', $memberPageHtml);
        $this->assertStringContainsString('Total Amount', $memberPageHtml);
        $this->assertStringContainsString('DAOMEM01', $memberPageHtml);
        $this->assertStringContainsString('500.00', $memberPageHtml);
        $this->assertStringContainsString('25.00', $memberPageHtml);
        $this->assertStringContainsString('12.50', $memberPageHtml);
        $this->assertStringNotContainsString('Staking Income', $memberPageHtml);
        $this->assertStringNotContainsString('Total Investment', $memberPageHtml);
        $this->assertStringNotContainsString('DAOMEM02', $memberPageHtml);

        // Admin DAO Income page (/admin/incomes/dao-incomes -> AdminController::daoIncomes)
        $adminPageHtml = (new AdminController())->daoIncomes(Request::create('/admin/incomes/dao-incomes', 'GET'))->render();
        $this->assertStringContainsString('DAO Income', $adminPageHtml);
        $this->assertStringContainsString('DAO Rank', $adminPageHtml);
        $this->assertStringContainsString('Monthly CTO', $adminPageHtml);
        $this->assertStringContainsString('Total Amount', $adminPageHtml);
        $this->assertStringContainsString('DAOMEM01', $adminPageHtml);
        $this->assertStringContainsString('DAOMEM02', $adminPageHtml);
        $this->assertStringContainsString('Founder', $adminPageHtml);

        // Member Dashboard & Admin Dashboard cards show DAO Income sum and sidebar links
        $memberDashHtml = (new MemberDetailController())->dashboard(Request::create('/member/dashboard', 'GET'))->render();
        $this->assertStringContainsString('DAO Income', $memberDashHtml);
        $this->assertStringContainsString('$ 12.50', $memberDashHtml);
        $this->assertStringContainsString('/member/dao/dao-income', $memberDashHtml);

        $adminDashHtml = (new AdminController())->dashboard()->render();
        $this->assertStringContainsString('DAO Income', $adminDashHtml);
        $this->assertStringContainsString('$20.00', $adminDashHtml);
        $this->assertStringContainsString('admin/incomes/dao-incomes', $adminDashHtml);
        $this->assertStringContainsString('DAO Section', $adminDashHtml);
        $this->assertStringContainsString('admin/dao/dao-activation', $adminDashHtml);
    }

    public function test_admin_dao_activation_lists_only_dao_packages_and_sidebar_separates_dao_section(): void
    {
        $daoMember = $this->makeMember([
            'memberid' => 'DAOACT01',
            'name' => 'DAO Activator',
            'status' => 'Active',
        ]);
        $normalMember = $this->makeMember([
            'memberid' => 'NRMACT01',
            'name' => 'Normal Activator',
            'status' => 'Active',
        ]);

        $daoPkg = new PackageDetail();
        $daoPkg->txn_date = now();
        $daoPkg->order_id = 'DAO000001';
        $daoPkg->memberid = $daoMember->memberid;
        $daoPkg->package = 'DAO';
        $daoPkg->package_type = 'DAO';
        $daoPkg->package_value = 1250;
        $daoPkg->payment_mode = 'Fund Wallet';
        $daoPkg->status = 'Active';
        $daoPkg->save();

        $normalPkg = new PackageDetail();
        $normalPkg->txn_date = now();
        $normalPkg->order_id = 'NRM000001';
        $normalPkg->memberid = $normalMember->memberid;
        $normalPkg->package = '100';
        $normalPkg->package_type = 'Normal';
        $normalPkg->package_value = 100;
        $normalPkg->payment_mode = 'Fund Wallet';
        $normalPkg->status = 'Active';
        $normalPkg->save();

        $html = (new AdminController())->daoActivation(Request::create('/admin/dao/dao-activation', 'GET'))->render();
        $this->assertStringContainsString('DAO Activation Details', $html);
        $this->assertStringContainsString('DAOACT01', $html);
        $this->assertStringContainsString('DAO Activator', $html);
        $this->assertStringContainsString('1,250.00', $html);
        $this->assertStringNotContainsString('NRMACT01', $html);

        $sidebar = view('admin.include.sidebar')->render();
        $daoSectionPos = strpos($sidebar, 'DAO Section');
        $incomeSectionPos = strpos($sidebar, 'Income Section');
        $this->assertNotFalse($daoSectionPos);
        $this->assertNotFalse($incomeSectionPos);

        $daoSectionSlice = substr($sidebar, $daoSectionPos, $incomeSectionPos - $daoSectionPos);
        $incomeSectionSlice = substr($sidebar, $incomeSectionPos);
        $this->assertStringContainsString('admin/dao/dao-members', $daoSectionSlice);
        $this->assertStringContainsString('admin/dao/dao-activation', $daoSectionSlice);
        $this->assertStringContainsString('admin/incomes/dao-incomes', $daoSectionSlice);
        $this->assertStringNotContainsString('admin/incomes/dao-incomes', $incomeSectionSlice);

        // Admin DAO Members lists strictly members where dao_status == 1
        $daoMember->dao_status = 1;
        $daoMember->dao_package = 1250;
        $daoMember->dao_self_biz = 1250;
        $daoMember->dao_team_biz = 2500;
        $daoMember->save();

        $normalMember->dao_status = 0;
        $normalMember->save();

        $membersHtml = (new AdminController())->daoMembers(Request::create('/admin/dao/dao-members', 'GET'))->render();
        $this->assertStringContainsString('DAO Members', $membersHtml);
        $this->assertStringContainsString('DAOACT01', $membersHtml);
        $this->assertStringContainsString('DAO Activator', $membersHtml);
        $this->assertStringContainsString('2,500.00', $membersHtml);
        $this->assertStringNotContainsString('NRMACT01', $membersHtml);
    }
}
