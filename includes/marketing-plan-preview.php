<?php
/**
 * Public investment-plan preview used on the homepage and investing page.
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/plan-types.php';
require_once __DIR__ . '/plan-media.php';

function load_enabled_investment_plans(): array {
    $plans = [];
    try {
        $pdo = require __DIR__ . '/db.php';
        ensure_plan_schema($pdo);
        ensure_plan_media_files();
        $stmt = $pdo->query('SELECT id, name, slug, plan_type, description, logo_url, investment_risk, min_deposit, max_deposit, yield_min, yield_max, duration_days, min_duration_days, max_duration_days, min_duration_months, max_duration_months, withdrawal_days, liquidation_cost FROM plans WHERE enabled = 1 ORDER BY sort_order, id');
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $plans[] = [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'slug' => $row['slug'],
                'plan_type' => normalize_plan_type($row['plan_type'] ?? 'crypto'),
                'description' => $row['description'] ?? '',
                'logo_url' => $row['logo_url'] ?? null,
                'investment_risk' => normalize_investment_risk($row['investment_risk'] ?? 'mid'),
                'min_deposit' => (float) $row['min_deposit'],
                'max_deposit' => $row['max_deposit'] !== null ? (float) $row['max_deposit'] : null,
                'yield_min' => (float) $row['yield_min'],
                'yield_max' => (float) $row['yield_max'],
                'duration_days' => (int) $row['duration_days'],
                'min_duration_days' => isset($row['min_duration_days']) && $row['min_duration_days'] !== null ? (int) $row['min_duration_days'] : (isset($row['min_duration_months']) && $row['min_duration_months'] !== null ? (int) $row['min_duration_months'] * 30 : (int) $row['duration_days']),
                'liquidation_cost' => isset($row['liquidation_cost']) ? (float) $row['liquidation_cost'] : 0.0,
            ];
        }
    } catch (Throwable $e) {
        return [];
    }
    return $plans;
}

function public_plan_preview(array $plans, int $limit = 3): array {
    return array_slice($plans, 0, max(0, $limit));
}

function public_plans_view_all_url(): string {
    if (!empty($_SESSION['user_id'])) {
        return '/dashboard/user/investment-plans';
    }
    return '/login?redirect=' . rawurlencode('/dashboard/user/investment-plans');
}

function public_plan_invest_url(): string {
    return !empty($_SESSION['user_id']) ? '/dashboard/user/investment-plans' : '/register';
}

function marketing_plan_risk_badge(?string $risk): array {
    $key = normalize_investment_risk($risk);
    $label = get_investment_risk_options()[$key];
    $classes = [
        'high' => 'bg-red-100 text-red-700',
        'mid' => 'bg-fidelity-green/10 text-fidelity-green',
        'low' => 'bg-institutional-blue/10 text-institutional-blue',
    ];
    return ['label' => $label, 'class' => $classes[$key]];
}

function render_public_plan_cards(array $plans): void {
    $investUrl = public_plan_invest_url();
    echo '<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-lg">';
    foreach ($plans as $plan) {
        $planDays = plan_duration_days($plan);
        $riskBadge = marketing_plan_risk_badge($plan['investment_risk'] ?? 'mid');
        $dailyRoi = format_plan_daily_roi($plan);
        $expectedReturn = format_plan_expected_return($plan, $planDays);
        echo '<div class="investing-plan-card card-shadow rounded-xl bg-white p-md md:p-lg flex flex-col h-full hover-lift">';
        echo '<div class="flex items-start gap-3 mb-md">';
        echo plan_logo_markup($plan['logo_url'] ?? null, $plan['name'], 'w-10 h-10 shrink-0', 'text-sm');
        echo '<div class="flex-1 min-w-0">';
        echo '<h3 class="text-base font-semibold text-on-surface leading-snug">' . htmlspecialchars($plan['name']) . '</h3>';
        echo '<span class="' . htmlspecialchars($riskBadge['class']) . ' inline-block mt-1.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">' . htmlspecialchars($riskBadge['label']) . '</span>';
        if (!empty($plan['description'])) {
            echo '<p class="text-body-sm text-on-surface-variant mt-2 leading-relaxed">' . htmlspecialchars($plan['description']) . '</p>';
        }
        echo '</div></div>';
        echo '<div class="space-y-md mb-lg flex-grow"><div class="grid grid-cols-2 gap-md">';
        echo '<div><p class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Daily ROI</p>';
        echo '<p class="text-base font-bold text-fidelity-green mt-1">' . htmlspecialchars($dailyRoi) . '</p></div>';
        echo '<div><p class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Expected Return</p>';
        echo '<p class="text-base font-bold text-fidelity-green mt-1">' . htmlspecialchars($expectedReturn) . '</p></div>';
        echo '<div><p class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Min. Investment</p>';
        echo '<p class="text-base font-bold text-on-surface mt-1">' . htmlspecialchars(format_plan_investment_amount($plan['min_deposit'] ?? 0)) . '</p></div>';
        echo '<div><p class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Max. Investment</p>';
        echo '<p class="text-base font-bold text-on-surface mt-1">' . htmlspecialchars(format_plan_investment_amount($plan['max_deposit'] ?? null, true)) . '</p></div>';
        echo '</div>';
        echo '<div class="flex justify-between items-center text-body-sm border-t border-surface-gray pt-sm">';
        echo '<span class="text-on-surface-variant">Duration</span>';
        echo '<span class="text-on-surface font-semibold">' . (int) $planDays . ' Days</span></div>';
        if (!empty($plan['liquidation_cost']) && (float) $plan['liquidation_cost'] > 0) {
            echo '<div class="flex justify-between items-center text-body-sm">';
            echo '<span class="text-on-surface-variant">Early Exit Fee</span>';
            echo '<span class="text-amber-600 font-semibold">USD ' . format_usd_amount($plan['liquidation_cost']) . '</span></div>';
        }
        echo '</div>';
        echo '<a href="' . htmlspecialchars($investUrl) . '" class="investing-plan-cta w-full bg-fidelity-green hover:opacity-90 text-white font-label-md text-center py-sm rounded-lg transition-all flex items-center justify-center gap-xs">';
        echo '<span>Invest Now</span><span class="material-symbols-outlined text-[18px]">trending_up</span></a>';
        echo '</div>';
    }
    echo '</div>';
}

function render_public_plans_view_all(): void {
    echo '<div class="mt-lg text-center">';
    echo '<a href="' . htmlspecialchars(public_plans_view_all_url()) . '" class="inline-flex items-center justify-center border-2 border-fidelityDark text-fidelityDark px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition-colors">View all</a>';
    echo '</div>';
}
