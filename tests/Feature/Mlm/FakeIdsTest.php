<?php

namespace Tests\Feature\Mlm;

use App\Http\Controllers\TempController;
use App\Models\MemberDetail;
use App\Models\PackageDetail;
use App\Models\PoolMember;
use App\Models\UplineMember;
use Illuminate\Http\Request;

class FakeIdsTest extends MlmTestCase
{
    public function test_admin_fake_ids_page_and_sidebar_link_render_below_dashboard_messages(): void
    {
        $response = $this->withSession(['ADMIN_LOGIN' => true, 'ADMIN_ID' => 1])
            ->get('/admin/fake-ids');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('Generate Fake IDs', $html);
        $this->assertStringContainsString('name="sponsorid"', $html);
        $this->assertStringContainsString('name="position"', $html);
        $this->assertStringContainsString('name="count"', $html);
        $this->assertStringContainsString('max="500"', $html);

        $dashPos = strpos($html, 'admin/dash-messages');
        $fakePos = strpos($html, 'admin/fake-ids');
        $this->assertNotFalse($dashPos);
        $this->assertNotFalse($fakePos);
        $this->assertGreaterThan($dashPos, $fakePos);
    }

    public function test_fake_ids_validation_enforces_min_1_and_max_500_and_valid_sponsor_and_position(): void
    {
        $session = ['ADMIN_LOGIN' => true, 'ADMIN_ID' => 1];

        $this->withSession($session)
            ->from('/admin/fake-ids')
            ->post('/admin/fake-ids', ['sponsorid' => 'SPON01', 'position' => 'Left', 'count' => 0])
            ->assertSessionHasErrors('count');

        $this->withSession($session)
            ->from('/admin/fake-ids')
            ->post('/admin/fake-ids', ['sponsorid' => 'SPON01', 'position' => 'Left', 'count' => 501])
            ->assertSessionHasErrors('count');

        $this->withSession($session)
            ->from('/admin/fake-ids')
            ->post('/admin/fake-ids', ['sponsorid' => 'SPON01', 'position' => 'Center', 'count' => 5])
            ->assertSessionHasErrors('position');

        $resMissing = $this->withSession($session)
            ->from('/admin/fake-ids')
            ->post('/admin/fake-ids', ['sponsorid' => 'NOPE999', 'position' => 'Right', 'count' => 2]);

        $resMissing->assertSessionHas('failedMsg', 'Member ID not found: NOPE999');

        // JSON caller with count = 501 gets 422 JSON validation response
        $jsonOver = $this->withSession($session)
            ->postJson('/admin/fake-ids', ['sponsorid' => 'SPON01', 'position' => 'Left', 'count' => 501]);
        $jsonOver->assertStatus(422)
            ->assertJsonPath('status', false);
    }

    public function test_admin_fake_ids_generates_dynamic_ids_on_chosen_leg_and_renders_created_list(): void
    {
        $sponsor = $this->makeMember([
            'memberid' => 'FAKESP01',
            'sponsorid' => 'Root',
            'placementid' => 'Root',
            'status' => 'Active',
            'package' => 100,
        ]);

        $response = $this->withSession(['ADMIN_LOGIN' => true, 'ADMIN_ID' => 1])
            ->from('/admin/fake-ids')
            ->post('/admin/fake-ids', [
                'sponsorid' => 'FAKESP01',
                'position' => 'Right',
                'count' => 3,
            ]);

        $response->assertRedirect('/admin/fake-ids');
        $response->assertSessionHas('successMsg', '3 Fake ID(s) generated successfully under FAKESP01 (Right).');
        $createdIds = session('createdIds');
        $this->assertCount(3, $createdIds);

        $sponsor->refresh();
        $this->assertSame(3, (int) $sponsor->downline);
        $this->assertSame(3, (int) $sponsor->right_count);
        $this->assertEquals(60, (int) $sponsor->right_amount);
        $this->assertEquals(60, (int) $sponsor->team_biz);
        $this->assertSame(0, (int) $sponsor->left_count);

        foreach ($createdIds as $id) {
            $child = MemberDetail::where('memberid', $id)->first();
            $this->assertNotNull($child);
            $this->assertSame('FAKESP01', $child->sponsorid);
            $this->assertSame('Right', $child->position);
            $this->assertSame('Active', $child->status);
            $this->assertEquals(20, (int) $child->package);

            $this->assertSame(1, PackageDetail::where('memberid', $id)->count());
            $this->assertSame(1, UplineMember::where('memberid', $id)->count());
            $this->assertSame(1, PoolMember::where('memberid', $id)->where('pool_code', 'V1')->count());
        }

        // JSON caller mode still works too (boundary count = 1)
        $jsonOk = (new TempController())->fakeids(Request::create('/admin/fake-ids', 'POST', [
            'sponsorid' => 'FAKESP01',
            'position' => 'Left',
            'count' => 1,
        ], [], [], ['HTTP_ACCEPT' => 'application/json']))->getData(true);

        $this->assertTrue($jsonOk['status']);
        $this->assertSame('Left', $jsonOk['position']);
        $this->assertSame(1, $jsonOk['count']);
        $sponsor->refresh();
        $this->assertSame(1, (int) $sponsor->left_count);
    }
}
