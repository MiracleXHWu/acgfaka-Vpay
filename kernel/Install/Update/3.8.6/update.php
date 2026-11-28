<?php
declare(strict_types=1);

namespace Version386;

use Illuminate\Database\Capsule\Manager;


class Update
{
    public function handle(): void
    {
        //对接商品「远端发货留言同步」开关（#972）；与 kernel/Install/Install.sql、App\Util\Schema::ensureCommoditySharedLeaveMessage() 一致
        $this->addColumnIfMissing(
            'commodity',
            'shared_leave_message_sync',
            "ALTER TABLE `%s` ADD COLUMN `shared_leave_message_sync` tinyint UNSIGNED NOT NULL DEFAULT 0 COMMENT '同步远端发货留言：0=关，1=开'"
        );

        //共享店铺的成本价基准开关（#1158）；与 kernel/Install/Install.sql、App\Util\Schema::ensureSharedFactoryBase() 一致。
        //老店铺保持 0：升级不改任何价格，站长逐家打开
        $this->addColumnIfMissing(
            'shared',
            'factory_base',
            "ALTER TABLE `%s` ADD COLUMN `factory_base` tinyint UNSIGNED NOT NULL DEFAULT 0 COMMENT '成本价基准：0=按上游商品价加价，1=按账号拿货价加价'"
        );

        //分站加价规则：全店默认与分类规则（#975）；与 kernel/Install/Install.sql、App\Util\Schema::ensureSubstationPremiumRules() 一致
        $this->addColumnIfMissing(
            'business',
            'premium',
            "ALTER TABLE `%s` ADD COLUMN `premium` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '全店默认加价百分比：0=不加价'"
        );
        $this->addColumnIfMissing(
            'business',
            'premium_rounding',
            "ALTER TABLE `%s` ADD COLUMN `premium_rounding` tinyint UNSIGNED NOT NULL DEFAULT 0 COMMENT '全店默认加价取整：0=不取整，1=四舍五入到整元，2=向上取整到整元'"
        );
        $this->addColumnIfMissing(
            'user_category',
            'premium',
            "ALTER TABLE `%s` ADD COLUMN `premium` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '分类加价百分比：0=沿用全店规则'"
        );
        $this->addColumnIfMissing(
            'user_category',
            'rounding',
            "ALTER TABLE `%s` ADD COLUMN `rounding` tinyint UNSIGNED NOT NULL DEFAULT 0 COMMENT '分类加价取整：0=不取整，1=四舍五入到整元，2=向上取整到整元'"
        );

        //订单退款并入核心（#1145）；与 kernel/Install/Install.sql、App\Util\Schema::ensureOrderRefund() 一致。
        //refund_status 老站可能已由「订单退款」插件建好（同名同类型），addColumnIfMissing 会跳过
        $this->addColumnIfMissing(
            'order',
            'refund_status',
            "ALTER TABLE `%s` ADD COLUMN `refund_status` tinyint UNSIGNED NOT NULL DEFAULT 0 COMMENT '退款状态：0=未退款，1=已退款到会员余额'"
        );
        $this->addColumnIfMissing(
            'order',
            'refund_amount',
            "ALTER TABLE `%s` ADD COLUMN `refund_amount` decimal(10, 2) UNSIGNED NOT NULL DEFAULT 0.00 COMMENT '退回会员余额的金额'"
        );
        $this->addColumnIfMissing(
            'order',
            'refund_time',
            "ALTER TABLE `%s` ADD COLUMN `refund_time` datetime NULL DEFAULT NULL COMMENT '退款时间'"
        );

        //对接下单失败挂起（#1172）；与 kernel/Install/Install.sql、App\Util\Schema::ensureOrderSharedError() 一致
        $this->addColumnIfMissing(
            'order',
            'shared_error',
            "ALTER TABLE `%s` ADD COLUMN `shared_error` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '向上游下单失败的原因：非空=已付款但没取到货，等待重新向上游取货'"
        );

        //支付接口单笔限额（#1129）；与 kernel/Install/Install.sql、App\Util\Schema::ensurePayAmountLimit() 一致
        $this->addColumnIfMissing(
            'pay',
            'min_amount',
            "ALTER TABLE `%s` ADD COLUMN `min_amount` decimal(10, 2) UNSIGNED NOT NULL DEFAULT 0.00 COMMENT '单笔最低支付金额(含手续费)：0=不限'"
        );
        $this->addColumnIfMissing(
            'pay',
            'max_amount',
            "ALTER TABLE `%s` ADD COLUMN `max_amount` decimal(10, 2) UNSIGNED NOT NULL DEFAULT 0.00 COMMENT '单笔最高支付金额(含手续费)：0=不限'"
        );

        $this->importLanguagePacks();
    }

    /**
     * Pages read runtime/lang, built from the lang table, so a pack on disk does nothing until it is imported.
     * Reads this package because update.php runs before file/ is copied over the site.
     */
    private function importLanguagePacks(): void
    {
        try {
            if (!Manager::schema()->hasTable('lang')) {
                return;
            }
            $changed = 0;
            foreach (['zh-tw', 'en', 'ja'] as $lang) {
                $changed += $this->importLanguagePack(__DIR__ . "/file/assets/lang/{$lang}.json", $lang);
            }
            if ($changed > 0) {
                \Kernel\Util\Lang::rebuild();
            }
        } catch (\Throwable $e) {
        }
    }

    /**
     * Inserts missing rows and fills pending (0) and machine (1) rows; status 2 is the owner's wording and stays.
     * A failed batch keeps the count of earlier ones so the caller still rebuilds for them.
     */
    private function importLanguagePack(string $file, string $lang): int
    {
        $changed = 0;
        try {
            $pack = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
            if (!is_array($pack)) {
                return 0;
            }
            $now = date('Y-m-d H:i:s');
            $rows = [];
            foreach ($pack as $source => $text) {
                $source = (string)$source;
                $text = is_array($text) ? ($text['text'] ?? '') : $text;
                if ($source === '' || !is_string($text) || trim($text) === '') {
                    continue;
                }
                $hash = md5($source);
                $rows[$hash] = [
                    'hash' => $hash,
                    'source' => $source,
                    'lang' => $lang,
                    'text' => trim($text),
                    'scene' => 'tpl',
                    'status' => 2,
                    'create_time' => $now,
                    'update_time' => $now,
                ];
            }
            foreach (array_chunk($rows, 500, true) as $chunk) {
                $changed += (int)Manager::table('lang')->insertOrIgnore(array_values($chunk));
                $changed += $this->fillUnconfirmedRows($lang, $chunk, $now);
            }
        } catch (\Throwable $e) {
        }
        return $changed;
    }

    /**
     * @param array<string, array<string, mixed>> $rows keyed by hash
     */
    private function fillUnconfirmedRows(string $lang, array $rows, string $now): int
    {
        $pending = Manager::table('lang')
            ->where('lang', $lang)
            ->where('status', '<', 2)
            ->whereIn('hash', array_keys($rows))
            ->get(['id', 'hash', 'scene']);
        if ($pending->isEmpty()) {
            return 0;
        }

        //One commit per batch: committing per row is slow on a site full of machine translations
        return (int)Manager::connection()->transaction(static function () use ($pending, $rows, $now): int {
            $updated = 0;
            foreach ($pending as $row) {
                $scene = (string)$row->scene;
                $updated += (int)Manager::table('lang')
                    ->where('id', $row->id)
                    ->where('status', '<', 2)
                    ->update([
                        'text' => $rows[$row->hash]['text'],
                        'status' => 2,
                        //dyn is recycled and ext: leaves with its extension; a core string must survive both
                        'scene' => in_array($scene, ['tpl', 'js', 'api', 'meta'], true) ? $scene : 'tpl',
                        'update_time' => $now,
                    ]);
            }
            return $updated;
        });
    }

    private function addColumnIfMissing(string $table, string $column, string $ddlTemplate): void
    {
        try {
            $schema = Manager::schema();
            if (!$schema->hasTable($table) || $schema->hasColumn($table, $column)) {
                return;
            }
            $prefix = (string)Manager::connection()->getTablePrefix();
            Manager::statement(sprintf($ddlTemplate, $prefix . $table));
        } catch (\Throwable $e) {
        }
    }

}
