<?php

namespace App\Console\Commands;

use App\Models\MemberDetail;
use App\Models\RewardIncome;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RewardGen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reward-gen';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate 13-rank binary matching reward income using left_amount, right_amount and capping rules.';

    /**
     * Single source of truth for the 13 reward tiers.
     *
     * Each rank requires fresh Left & Right matching business beyond prior ranks,
     * stored cumulatively against member_details.left_amount and right_amount.
     */
    public static function tiers(): array
    {
        $definitions = [
            ['level' => 1, 'name' => 'Beginner', 'matching_req' => 1000, 'reward' => 50],
            ['level' => 2, 'name' => 'Star', 'matching_req' => 2500, 'reward' => 100],
            ['level' => 3, 'name' => 'Iron', 'matching_req' => 5000, 'reward' => 200],
            ['level' => 4, 'name' => 'Bronze', 'matching_req' => 10000, 'reward' => 500],
            ['level' => 5, 'name' => 'Copper', 'matching_req' => 25000, 'reward' => 1000],
            ['level' => 6, 'name' => 'Silver', 'matching_req' => 50000, 'reward' => 2000],
            ['level' => 7, 'name' => 'Gold', 'matching_req' => 100000, 'reward' => 5000],
            ['level' => 8, 'name' => 'Platinum', 'matching_req' => 250000, 'reward' => 10000],
            ['level' => 9, 'name' => 'Titanium', 'matching_req' => 500000, 'reward' => 20000],
            ['level' => 10, 'name' => 'Diamond', 'matching_req' => 1000000, 'reward' => 50000],
            ['level' => 11, 'name' => 'Solitaire', 'matching_req' => 2500000, 'reward' => 100000],
            ['level' => 12, 'name' => 'Immortal', 'matching_req' => 5000000, 'reward' => 200000],
            ['level' => 13, 'name' => 'Emperor', 'matching_req' => 10000000, 'reward' => 300000],
        ];

        $cumulative = 0;
        foreach ($definitions as &$tier) {
            $cumulative += $tier['matching_req'];
            $tier['cumulative_req'] = $cumulative;
        }
        unset($tier);

        return $definitions;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        static::processRewards();

        return Command::SUCCESS;
    }

    /**
     * Evaluate all 13 ranks sequentially and credit capped rewards for qualifying active members.
     */
    public static function processRewards(): int
    {
        $awardedCount = 0;

        foreach (static::tiers() as $tier) {
            $awardedCount += static::processTier($tier);
        }

        return $awardedCount;
    }

    /**
     * Process a single rank tier against binary tree matching volume (left_amount & right_amount).
     */

    private static function processTier(array $tier): int
    {
        $level = (int) $tier['level'];
        $cumulativeReq = (float) $tier['cumulative_req'];
        $rewardAmount = (float) $tier['reward'];
        $awarded = 0;

        $members = MemberDetail::where('status', 'Active')
            ->where('reward_status', $level - 1)
            ->where('left_amount', '>=', $cumulativeReq)
            ->where('right_amount', '>=', $cumulativeReq)
            ->get();

        foreach ($members as $member) {

            $didAward = DB::transaction(function () use ($member, $level, $cumulativeReq, $rewardAmount, $tier): bool {

                $lockedMember = MemberDetail::whereKey($member->id)->lockForUpdate()->first();

                if (
                    !$lockedMember
                    || $lockedMember->status !== 'Active'
                    || (int) $lockedMember->reward_status !== ($level - 1)
                    || (float) $lockedMember->left_amount < $cumulativeReq
                    || (float) $lockedMember->right_amount < $cumulativeReq
                ) {
                    return false;
                }

                $memberid = $lockedMember->memberid;
                $masterid = $lockedMember->masterid;

                if (RewardIncome::where('memberid', $memberid)->where('reward_status', $level)->exists()) {
                    return false;
                }

                $capping = capping($memberid);
                $achieved = Income3xachieved($memberid);
                $balance = $capping - $achieved;
                $amount = $balance <= $rewardAmount ? $balance : $rewardAmount;

                if ($amount <= 0) {
                    return false;
                }

                // Slave ID ka reward_status update
                $lockedMember->reward_status = $level;
                $lockedMember->rank = $tier['name'];
                $lockedMember->save();

                // Reward Income entry
                $inc = new RewardIncome();
                $inc->memberid = $memberid;
                $inc->masterid = $masterid;
                $inc->rank = $tier['name'];
                $inc->amount = $amount;
                $inc->reward_status = $level;
                $inc->team_biz = min((float) $lockedMember->left_amount, (float) $lockedMember->right_amount);
                $inc->status = 'Paid';
                $inc->type = 'Reward';
                $inc->save();

                // Master ID find
                $master = MemberDetail::where('memberid', $lockedMember->masterid)
                    ->lockForUpdate()
                    ->first();

                // Master wallet mein Reward Income add
                if ($amount > 0 && $master) {

                    $walletBefore = (float) $master->wallet;
                    $master->wallet = $walletBefore + $amount;
                    $master->save();

                    walletTransfer(
                        $master->memberid,
                        $amount,
                        'credit',
                        $walletBefore,
                        'Reward Income',
                        'Reward Income has been transferred into Master wallet from Slave ID ' . $memberid
                    );
                }

                return true;
            });

            if ($didAward) {
                $awarded++;
            }
        }

        return $awarded;
    }

}
