<?php
/**
 * Investment plan types and display helpers.
 */

require_once __DIR__ . '/plan-media.php';

function get_plan_types(): array
{
    return [
        'crypto' => 'Crypto',
        'stocks' => 'Stocks',
        'equities' => 'Equities',
        'shares' => 'Shares',
        'real_estate' => 'Real Estate',
        'commodities' => 'Commodities',
    ];
}

function normalize_plan_type(?string $type): string
{
    $types = get_plan_types();
    $key = strtolower(trim((string) $type));
    return isset($types[$key]) ? $key : 'crypto';
}

function plan_type_label(?string $type): string
{
    $types = get_plan_types();
    $key = normalize_plan_type($type);
    return $types[$key];
}

function plan_display_initial(string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return '?';
    }
    if (preg_match('/\(([^)]+)\)/', $name, $m)) {
        $inner = trim($m[1]);
        if ($inner !== '') {
            return strtoupper(substr($inner, 0, 1));
        }
    }
    return strtoupper(substr($name, 0, 1));
}

function plan_logo_markup(?string $logoUrl, string $name, string $sizeClass = 'w-10 h-10', string $textClass = 'text-sm'): string
{
    require_once __DIR__ . '/plan-media.php';
    $logoUrl = resolve_plan_logo_url($logoUrl);
    $initial = htmlspecialchars(plan_display_initial($name), ENT_QUOTES, 'UTF-8');
    if (!empty($logoUrl)) {
        return '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ' logo" class="' . htmlspecialchars($sizeClass, ENT_QUOTES, 'UTF-8') . ' rounded-full object-cover shrink-0 bg-surface-container"/>';
    }
    return '<div class="' . htmlspecialchars($sizeClass, ENT_QUOTES, 'UTF-8') . ' rounded-full bg-surface-container flex items-center justify-center text-primary-container font-bold shrink-0 ' . htmlspecialchars($textClass, ENT_QUOTES, 'UTF-8') . '">' . $initial . '</div>';
}

function ensure_plan_schema(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $columns = [
        'plan_type' => "ALTER TABLE plans ADD COLUMN plan_type VARCHAR(32) NOT NULL DEFAULT 'crypto' AFTER slug",
        'logo_url' => 'ALTER TABLE plans ADD COLUMN logo_url VARCHAR(255) NULL AFTER icon',
        'investment_risk' => "ALTER TABLE plans ADD COLUMN investment_risk VARCHAR(16) NOT NULL DEFAULT 'mid' AFTER logo_url",
        'liquidation_cost' => 'ALTER TABLE plans ADD COLUMN liquidation_cost DECIMAL(18,2) NOT NULL DEFAULT 0.00 AFTER withdrawal_days',
    ];

    foreach ($columns as $column => $ddl) {
        try {
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
            );
            $stmt->execute(['plans', $column]);
            if ((int) $stmt->fetchColumn() === 0) {
                $pdo->exec($ddl);
            }
        } catch (Throwable $e) {
            // Ignore if INFORMATION_SCHEMA is restricted; API save may still fail with a clear error.
        }
    }
}

function format_plan_period_return(float $dailyYieldPercent, int $durationDays): string
{
    if ($durationDays < 1) {
        $durationDays = 1;
    }
    $totalPercent = $dailyYieldPercent * $durationDays;
    return number_format($totalPercent, 2) . '%';
}

/** @return array{0: float, 1: float} */
function plan_daily_roi_bounds(array $plan): array
{
    $min = (float) ($plan['yield_min'] ?? 0);
    $max = isset($plan['yield_max']) && $plan['yield_max'] !== null && $plan['yield_max'] !== ''
        ? (float) $plan['yield_max']
        : $min;
    if ($max < $min) {
        return [$max, $min];
    }
    return [$min, $max];
}

function format_plan_daily_roi(array $plan): string
{
    [$min, $max] = plan_daily_roi_bounds($plan);
    if (($max - $min) > 0.0001) {
        return number_format($min, 2) . '% – ' . number_format($max, 2) . '%';
    }
    return number_format($min, 2) . '%';
}

function format_plan_expected_return(array $plan, int $durationDays): string
{
    [$min, $max] = plan_daily_roi_bounds($plan);
    if ($durationDays < 1) {
        $durationDays = 1;
    }
    if (($max - $min) > 0.0001) {
        return number_format($min * $durationDays, 2) . '% – ' . number_format($max * $durationDays, 2) . '%';
    }
    return format_plan_period_return($min, $durationDays);
}

function format_plan_investment_amount($amount, bool $allowOpenEnded = false): string
{
    if (!function_exists('format_usd_amount')) {
        require_once __DIR__ . '/helpers.php';
    }
    if ($amount === null || $amount === '' || (float) $amount <= 0) {
        return $allowOpenEnded ? 'No maximum' : 'USD 0';
    }
    return 'USD ' . format_usd_amount($amount);
}

function get_investment_risk_options(): array
{
    return [
        'high' => 'High Risk',
        'mid' => 'Mid Risk',
        'low' => 'Low Risk',
    ];
}

function normalize_investment_risk(?string $risk): string
{
    $options = get_investment_risk_options();
    $key = strtolower(trim((string) $risk));
    if ($key === 'medium' || $key === 'med') {
        $key = 'mid';
    }
    return isset($options[$key]) ? $key : 'mid';
}

/** @return array{label: string, class: string} */
function plan_investment_risk_badge(?string $risk): array
{
    $key = normalize_investment_risk($risk);
    $label = get_investment_risk_options()[$key];
    $classes = [
        'high' => 'bg-critical text-white',
        'mid' => 'bg-primary-container text-on-primary',
        'low' => 'bg-success text-white',
    ];
    return ['label' => $label, 'class' => $classes[$key]];
}

function plan_duration_days(array $plan): int
{
    if (isset($plan['min_duration_days']) && $plan['min_duration_days'] !== null) {
        return max(1, (int) $plan['min_duration_days']);
    }
    if (isset($plan['duration_days'])) {
        return max(1, (int) $plan['duration_days']);
    }
    return 1;
}
