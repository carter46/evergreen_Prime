<?php
require_once __DIR__ . '/../../includes/auth-check.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/plan-types.php';
require_once __DIR__ . '/../../includes/usd-wallet.php';
$currentPage = 'dashboard';
$siteName = get_site_name();
$userBalance = 0;
$userBalanceUpdatedAt = null;
$totalProfit = 0;
$activeCapital = 0;
$dailyEarning = 0;
$referralBonus = 0;
$referralBonusLast24h = 0;
$activeInvestments = [];
$recentTransactions = [];
$chartData = [];
$period = $_GET['period'] ?? '1M';
$plansByTypeForTrades = [];
$activePlanTypesForTrades = [];
$defaultTradeTab = 'crypto';
$showTradeTabs = false;
$planTypes = get_plan_types();
$days = match($period) {
    '1D' => 1,
    '1W' => 7,
    '1M' => 30,
    '1Y' => 365,
    default => 30
};
try {
    $pdo = require __DIR__ . '/../../includes/db.php';
    $userId = $_SESSION['user_id'];
    $userBalance = get_user_spendable_usd_balance($pdo, (int) $userId);
    try {
        $bc = $pdo->query("SHOW COLUMNS FROM users LIKE 'last_balance_usd_updated_at'");
        if ($bc && $bc->rowCount() > 0) {
            $s = $pdo->prepare('SELECT last_balance_usd_updated_at FROM users WHERE id = ?');
            $s->execute([(int) $userId]);
            $userBalanceUpdatedAt = $s->fetchColumn() ?: null;
        }
    } catch (Throwable $e) {}

    ensure_plan_schema($pdo);
    $stmtPlans = $pdo->query('SELECT name, plan_type FROM plans WHERE enabled = 1 ORDER BY sort_order, id');
    while ($row = $stmtPlans->fetch(PDO::FETCH_ASSOC)) {
        $typeKey = normalize_plan_type($row['plan_type'] ?? 'crypto');
        if (!isset($plansByTypeForTrades[$typeKey])) {
            $plansByTypeForTrades[$typeKey] = [];
        }
        $plansByTypeForTrades[$typeKey][] = $row['name'];
    }
    foreach ($planTypes as $typeKey => $typeLabel) {
        if (!empty($plansByTypeForTrades[$typeKey])) {
            $activePlanTypesForTrades[$typeKey] = $typeLabel;
        }
    }
    $defaultTradeTab = array_key_first($activePlanTypesForTrades) ?: 'crypto';
    $showTradeTabs = count($activePlanTypesForTrades) > 1;

    $r = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM user_investments WHERE user_id = ? AND status = 'active'");
    $r->execute([$userId]); $activeCapital = (float)$r->fetchColumn();
    $totalProfit = get_user_realized_profit($pdo, (int) $userId);
    $stmt = $pdo->prepare('SELECT ui.id, ui.plan_id, ui.amount, ui.start_date, ui.status, ui.duration_days as investment_duration_days, p.name as plan_name, p.yield_min, p.yield_max, p.duration_days as plan_duration_days FROM user_investments ui JOIN plans p ON p.id = ui.plan_id WHERE ui.user_id = ? AND ui.status = ? ORDER BY ui.created_at DESC LIMIT 5');
    $stmt->execute([$userId, 'active']);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $activeInvestments[] = $row;
        $yieldMin = (float)($row['yield_min'] ?? 0);
        $yieldMax = (float)($row['yield_max'] ?? 0);
        $avgYield = ($yieldMin + $yieldMax) / 2;
        if ($avgYield <= 0) $avgYield = $yieldMin;
        $dailyEarning += (float)$row['amount'] * ($avgYield / 100);
    }
    $referralBonus = get_user_total_referral_bonus($pdo, (int) $userId);
    $referralBonusLast24h = get_user_total_referral_bonus($pdo, (int) $userId, null, 24);
    $txStmt = $pdo->prepare('SELECT type, amount, currency, status, created_at FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
    $txStmt->execute([$userId]);
    $recentTransactions = $txStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    // activeInvestments and dailyEarning already populated above
    // Fetch transaction data for chart based on selected period
    $stmt = $pdo->prepare("SELECT DATE(created_at) as date, type, SUM(amount) as total FROM transactions WHERE user_id = ? AND type IN ('deposit', 'withdrawal') AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY) GROUP BY DATE(created_at), type ORDER BY date ASC");
    $stmt->execute([$userId, $days]);
    $dailyData = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $date = $row['date'];
        if (!isset($dailyData[$date])) $dailyData[$date] = ['deposit' => 0, 'withdrawal' => 0];
        $dailyData[$date][$row['type']] = (float)$row['total'];
    }
    // Build cumulative chart data
    $cumulative = 0;
    foreach ($dailyData as $date => $amounts) {
        $cumulative += $amounts['deposit'] - $amounts['withdrawal'];
        $chartData[] = ['date' => $date, 'value' => $cumulative];
    }
} catch (Throwable $e) { }
$profileUser = get_current_user_data() ?? [];
$dashboardUserName = $profileUser['name'] ?? 'User';
$pageTitle = $siteName . ' | Dashboard';
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$growthPct = $userBalance > 0 ? min(99.9, ($totalProfit / max(1, $userBalance)) * 100) : 0;
$activePlanCount = count($activeInvestments);
require_once __DIR__ . '/../../includes/dashboard/user-layout-start.php';
?>
<style>
.dash-trade-tab.is-active { color: var(--brand-primary); border-bottom-color: var(--brand-primary); font-weight: 700; }
.dash-fit-amount {
  display: block;
  width: 100%;
  max-width: 100%;
  white-space: nowrap;
  overflow: hidden;
  line-height: 1.12;
  letter-spacing: -0.03em;
  font-size: 32px;
}
.dash-overview {
  gap: 12px;
}
.dash-overview-balance,
.dash-overview-stats {
  padding: 14px 16px;
}
.dash-overview-balance .dash-fit-amount {
  margin-top: 4px;
}
.dash-overview-actions {
  margin-top: 12px;
}
.dash-overview-stat-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px 14px;
  height: 100%;
}
.dash-overview-stat-value {
  display: block;
  margin-top: 2px;
  font-size: 22px;
  line-height: 1.2;
  font-weight: 700;
  letter-spacing: -0.02em;
}
.dash-overview-stat-note {
  margin-top: 2px;
  font-size: 11px;
  line-height: 1.3;
}
.dash-overview-referral-link {
  margin-top: 6px;
}
@media (min-width: 640px) {
  .dash-overview-balance,
  .dash-overview-stats {
    padding: 16px 18px;
  }
  .dash-overview-stat-value {
    font-size: 24px;
  }
}
@media (min-width: 1024px) {
  .dash-overview {
    gap: 16px;
    align-items: stretch;
  }
  .dash-overview-balance,
  .dash-overview-stats {
    padding: 18px 20px;
  }
  .dash-fit-amount {
    font-size: 36px;
  }
  .dash-overview-actions {
    margin-top: 14px;
  }
}
</style>
<?php
$chartBtnActive = 'px-3 py-1 font-label-md text-label-md bg-white shadow-sm rounded text-primary font-bold';
$chartBtnIdle = 'px-3 py-1 font-label-md text-label-md hover:bg-white/50 rounded transition-colors text-on-surface-variant';
?>
<section class="mb-xl">
<h2 class="font-hanken font-bold dash-greeting text-primary"><?php echo $greeting; ?>, <?php echo htmlspecialchars($dashboardUserName); ?>.</h2>
<p class="text-sm leading-snug sm:font-body-lg sm:text-body-lg sm:leading-normal text-on-surface-variant mt-1">Welcome back. Here is your account overview.</p>
</section>
<section class="dash-overview grid grid-cols-1 lg:grid-cols-2">
<div class="dash-card-balance-hero dash-overview-balance bento-card flex flex-col justify-between hover:active-glow transition-all rounded">
<div>
<span class="font-label-md text-label-md dash-card-label uppercase tracking-wider">Total USD Balance</span>
<h3 class="font-hanken font-extrabold dash-card-value dash-fit-amount">$<?php echo number_format((float) $userBalance, 0, '.', ','); ?></h3>
</div>
<div class="dash-overview-actions flex gap-xs">
<button type="button" id="deposit-btn-dash" class="flex-1 dash-btn-solid text-[12px] font-bold py-2 rounded-lg transition-transform active:scale-95">Deposit</button>
<a href="/dashboard/user/transactions" class="flex-1 dash-btn-outline border text-[12px] font-bold py-2 rounded-lg transition-colors text-center">Transactions</a>
</div>
</div>
<div class="dash-card-light-green dash-card-capital dash-overview-stats bento-card hover:active-glow transition-all rounded">
<div class="dash-overview-stat-grid">
<div>
<span class="font-label-md text-label-md text-on-surface-variant">Total Profit</span>
<p class="font-hanken dash-overview-stat-value <?php echo $totalProfit > 0 ? 'text-on-surface' : 'opacity-40'; ?>">+$<?php echo format_usd_amount($totalProfit); ?></p>
<p class="dash-overview-stat-note text-on-surface-variant">Settled plans only<?php if ($growthPct > 0): ?> · +<?php echo number_format($growthPct, 1); ?>%<?php endif; ?></p>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface-variant">Active Capital</span>
<p class="font-hanken dash-overview-stat-value <?php echo $activeCapital > 0 ? 'text-on-surface' : 'opacity-40'; ?>">$<?php echo format_usd_amount($activeCapital); ?></p>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface-variant">Daily Earning</span>
<p class="font-hanken dash-overview-stat-value <?php echo $dailyEarning > 0 ? 'text-on-surface' : 'opacity-40'; ?>">$<?php echo format_usd_amount($dailyEarning); ?></p>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface-variant">Referral Bonus</span>
<p class="font-hanken dash-overview-stat-value text-on-surface">$<?php echo format_usd_amount($referralBonus); ?></p>
<p class="dash-overview-stat-note text-on-surface-variant">Last 24h: +$<?php echo format_usd_amount($referralBonusLast24h); ?></p>
<a class="dash-overview-referral-link inline-flex items-center gap-1 font-label-md text-fidelity-green font-bold hover:underline" href="/dashboard/user/referrals">
View referrals
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
<div class="lg:col-span-2 space-y-md">
<div class="bg-surface-container-lowest border border-surface-gray p-md relative overflow-hidden h-[450px] flex flex-col rounded">
<div class="flex justify-between items-center mb-lg relative z-10 flex-wrap gap-3">
<div>
<h4 class="font-hanken font-bold text-headline-md text-on-surface">Wallet activity</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Cumulative deposits minus withdrawals for the selected period</p>
</div>
<div class="flex bg-surface-container rounded-lg p-1 gap-1">
<button type="button" data-period="1D" class="chart-filter-btn <?php echo $period === '1D' ? $chartBtnActive : $chartBtnIdle; ?>">1D</button>
<button type="button" data-period="1W" class="chart-filter-btn <?php echo $period === '1W' ? $chartBtnActive : $chartBtnIdle; ?>">1W</button>
<button type="button" data-period="1M" class="chart-filter-btn <?php echo $period === '1M' ? $chartBtnActive : $chartBtnIdle; ?>">1M</button>
<button type="button" data-period="1Y" class="chart-filter-btn <?php echo $period === '1Y' ? $chartBtnActive : $chartBtnIdle; ?>">1Y</button>
</div>
</div>
<div class="flex-1 relative flex flex-col min-h-0" id="performance-chart-wrapper">
<div class="flex-1 relative min-h-0" id="performance-chart">
<?php
$dates = [];
if (!empty($chartData)) {
    $maxVal = max(array_column($chartData, 'value'));
    $minVal = min(array_column($chartData, 'value'));
    $range = $maxVal - $minVal;
    if ($range == 0) $range = 1;
    $points = [];
    $count = count($chartData);
    foreach ($chartData as $i => $point) {
        $x = $count > 1 ? ($i / ($count - 1)) * 100 : 50;
        $y = 100 - (($point['value'] - $minVal) / $range) * 80;
        $points[] = $x . ',' . $y;
        if ($i === 0 || $i === floor($count / 4) || $i === floor($count / 2) || $i === floor($count * 3 / 4) || $i === $count - 1) {
            $dates[] = date('M j', strtotime($point['date']));
        }
    }
    $pathD = 'M' . implode(' L', $points);
    $areaD = $pathD . ' L' . ($count > 1 ? 100 : 50) . ',100 L0,100 Z';
?>
<div class="absolute inset-0 trading-graph-bg rounded-lg"></div>
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
<defs>
<linearGradient id="chartGradient" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" style="stop-color:var(--brand-button);stop-opacity:0.2"></stop>
<stop offset="100%" style="stop-color:var(--brand-button);stop-opacity:0"></stop>
</linearGradient>
</defs>
<path d="<?php echo htmlspecialchars($areaD); ?>" fill="url(#chartGradient)"></path>
<path d="<?php echo htmlspecialchars($pathD); ?>" fill="none" stroke="var(--brand-button)" stroke-width="2"></path>
</svg>
<?php } else { ?>
<div class="absolute inset-0 flex items-center justify-center text-on-surface-variant text-sm">No data available</div>
<?php } ?>
</div>
<div class="flex justify-between mt-2 text-[10px] text-on-surface-variant font-bold uppercase tracking-widest px-1" id="chart-dates">
<?php if (!empty($chartData) && isset($dates)) { foreach ($dates as $d): ?><span><?php echo htmlspecialchars($d); ?></span><?php endforeach; } ?>
</div>
</div>
<div class="absolute inset-0 opacity-5 pointer-events-none rounded" style="background-image: radial-gradient(var(--brand-primary) 1px, transparent 1px); background-size: 20px 20px;"></div>
</div>
<div class="grid grid-cols-2 gap-md">
<div class="dash-card-light-green border border-surface-gray p-sm rounded-lg dash-insight-tile">
<div class="w-12 h-12 bg-white rounded flex items-center justify-center shadow-sm shrink-0">
<span class="material-symbols-outlined text-fidelity-green">query_stats</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface-variant">Active plans</p>
<p class="font-hanken font-bold text-body-lg text-on-surface"><?php echo (int) $activePlanCount; ?></p>
</div>
</div>
<div class="dash-card-light-green border border-surface-gray p-sm rounded-lg dash-insight-tile">
<div class="w-12 h-12 bg-white rounded flex items-center justify-center shadow-sm shrink-0">
<span class="material-symbols-outlined text-institutional-blue">security</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface-variant">Identity verification</p>
<p class="font-hanken font-bold text-body-lg text-on-surface"><?php
    $kycStatus = $profileUser['kyc_status'] ?? 'none';
    if ($kycStatus === 'verified') echo 'KYC verified';
    elseif ($kycStatus === 'pending') echo 'KYC pending';
    elseif ($kycStatus === 'rejected') echo 'KYC rejected';
    else echo 'KYC not started';
?></p>
</div>
</div>
</div>
</div>
<div class="space-y-lg">
<div class="bg-surface-container-lowest border border-surface-gray p-md rounded">
<div class="flex justify-between items-center mb-md">
<h4 class="font-hanken font-bold text-body-lg text-on-surface">Recent activity</h4>
</div>
<div class="space-y-sm" id="recent-activity-panel">
<?php
$txTypeLabels = ['referral_bonus' => 'Referral bonus', 'deposit_bonus' => 'Deposit bonus', 'profit_adjustment' => 'Profit adjustment', 'referral_bonus_adjustment' => 'Referral bonus adjustment'];
foreach ($recentTransactions as $tx):
    $txAmt = (float) ($tx['amount'] ?? 0);
    if ($tx['type'] === 'profit_adjustment' || $tx['type'] === 'referral_bonus_adjustment') {
        $isIncoming = $txAmt >= 0;
    } else {
        $isIncoming = in_array($tx['type'], ['deposit', 'payout', 'referral_bonus', 'deposit_bonus'], true);
    }
    $displayAmt = in_array($tx['type'], ['profit_adjustment', 'referral_bonus_adjustment'], true) ? abs($txAmt) : $txAmt;
    $typeLabel = $txTypeLabels[$tx['type']] ?? ucfirst(str_replace('_', ' ', (string) $tx['type']));
?>
<div class="flex items-center justify-between p-sm border-b border-surface-gray/50">
<div class="min-w-0">
<p class="font-label-md text-[12px] font-bold text-on-surface truncate"><?php echo htmlspecialchars($typeLabel); ?></p>
<span class="text-[10px] text-on-surface-variant uppercase tracking-tight"><?php echo htmlspecialchars($tx['status']); ?> · <?php echo date('M j, H:i', strtotime($tx['created_at'])); ?></span>
</div>
<p class="font-hanken font-bold text-body-md shrink-0 <?php echo $isIncoming ? 'text-fidelity-green' : 'text-error'; ?>"><?php echo $isIncoming ? '+' : '-'; ?>$<?php echo format_usd_amount($displayAmt); ?></p>
</div>
<?php endforeach; ?>
<?php if (empty($recentTransactions)): ?>
<p class="text-sm text-on-surface-variant py-4 text-center">No transactions yet.</p>
<?php endif; ?>
</div>
<a href="/dashboard/user/transactions" class="block w-full mt-md text-center font-label-md text-on-surface-variant hover:text-primary transition-colors py-2 border border-dashed border-surface-gray rounded">
View transactions
</a>
</div>
<div class="bg-surface-container-lowest border border-surface-gray p-md min-h-[250px] flex flex-col rounded">
<h4 class="font-hanken font-bold text-body-lg text-on-surface mb-md">My Active Plans</h4>
<?php if (empty($activeInvestments)): ?>
<div class="flex-1 flex flex-col items-center justify-center text-center p-md">
<div class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center mb-md">
<span class="material-symbols-outlined text-on-surface-variant opacity-40 text-4xl">inventory_2</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">No active investments yet. Browse plans to get started.</p>
</div>
<a href="/dashboard/user/investment-plans" class="w-full mt-md bg-fidelity-green text-white font-bold py-sm rounded-lg shadow-md hover:translate-y-[-2px] transition-all duration-200 text-center block">
Subscribe to New Investment Plan
</a>
<?php else: ?>
<div class="flex-1 space-y-3 overflow-y-auto dash-scrollbar">
<?php foreach ($activeInvestments as $inv):
    $startDate = new DateTime($inv['start_date']);
    $now = new DateTime();
    $daysElapsed = $now->diff($startDate)->days;
    $durationDays = (int)($inv['investment_duration_days'] ?? $inv['plan_duration_days'] ?? 30);
    $progress = min(100, ($daysElapsed / max(1, $durationDays)) * 100);
    $avgYield = (($inv['yield_min'] ?? 0) + ($inv['yield_max'] ?? 0)) / 2;
?>
<div class="p-sm rounded border border-surface-gray hover:border-fidelity-green/30 transition-all">
<p class="font-bold text-on-surface text-sm truncate"><?php echo htmlspecialchars($inv['plan_name']); ?></p>
<p class="text-xs text-on-surface-variant mb-2">$<?php echo format_usd_amount($inv['amount']); ?> &middot; +<?php echo number_format($avgYield, 1); ?>% daily ROI</p>
<div class="w-full bg-surface-container-high h-1 rounded-full overflow-hidden">
<div class="bg-fidelity-green h-full rounded-full" style="width:<?php echo min(100, $progress); ?>%"></div>
</div>
</div>
<?php endforeach; ?>
</div>
<a href="/dashboard/user/investment-plans" class="w-full mt-md bg-fidelity-green text-white font-bold py-sm rounded-lg text-center block hover:opacity-90 transition-opacity text-sm">
Subscribe to New Investment Plan
</a>
<?php endif; ?>
</div>
</div>
</div>
<?php require_once __DIR__ . '/../../includes/dashboard/user-layout-end.php'; ?>
<?php require_once __DIR__ . '/../../includes/app-script.php'; ?>
<script>window.BLOOMBIT_API_BASE = '';</script>
<script src="/js/crypto-config.js"></script>
<script src="/js/crypto-prices.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function fitDashAmounts() {
        document.querySelectorAll('.dash-fit-amount').forEach(function (el) {
            var max = window.matchMedia('(min-width: 1024px)').matches ? 36 : 32;
            var min = 16;
            el.style.fontSize = max + 'px';
            var size = max;
            while (el.scrollWidth > el.clientWidth + 0.5 && size > min) {
                size -= 0.5;
                el.style.fontSize = size + 'px';
            }
        });
    }
    fitDashAmounts();
    window.addEventListener('resize', fitDashAmounts);
    if (window.ResizeObserver) {
        document.querySelectorAll('.dash-card-balance-hero').forEach(function (card) {
            new ResizeObserver(fitDashAmounts).observe(card);
        });
    }

    if (window.BloombitCryptoPrices) {
        window.BloombitCryptoPrices.init(['bitcoin'], {
            refreshInterval: 300000
        });
    }
    
    // Chart filter buttons - AJAX
    var chartContainer = document.getElementById('performance-chart');
    var chartDates = document.getElementById('chart-dates');
    var currentPeriod = '<?php echo htmlspecialchars($period); ?>';
    
    function updateChart(data) {
        if (!chartContainer) return;
        if (!data || data.length === 0) {
            chartContainer.innerHTML = '<div class="absolute inset-0 flex items-center justify-center text-on-surface-variant text-sm">No data available</div>';
            if (chartDates) chartDates.innerHTML = '';
            return;
        }
        var maxVal = Math.max.apply(null, data.map(function(d){ return d.value; }));
        var minVal = Math.min.apply(null, data.map(function(d){ return d.value; }));
        var range = maxVal - minVal;
        if (range === 0) range = 1;
        var count = data.length;
        var points = [];
        var dates = [];
        data.forEach(function(point, i) {
            var x = count > 1 ? (i / (count - 1)) * 100 : 50;
            var y = 100 - ((point.value - minVal) / range) * 80;
            points.push(x + ',' + y);
            if (i === 0 || i === Math.floor(count / 4) || i === Math.floor(count / 2) || i === Math.floor(count * 3 / 4) || i === count - 1) {
                dates.push(new Date(point.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
            }
        });
        var pathD = 'M' + points.join(' L');
        var areaD = pathD + ' L' + (count > 1 ? 100 : 50) + ',100 L0,100 Z';
        chartContainer.innerHTML = '<div class="absolute inset-0 trading-graph-bg rounded-lg"></div><svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100"><defs><linearGradient id="chartGradient" x1="0%" x2="0%" y1="0%" y2="100%"><stop offset="0%" style="stop-color:var(--brand-button);stop-opacity:0.2"></stop><stop offset="100%" style="stop-color:var(--brand-button);stop-opacity:0"></stop></linearGradient></defs><path d="' + areaD + '" fill="url(#chartGradient)"></path><path d="' + pathD + '" fill="none" stroke="var(--brand-button)" stroke-width="2"></path></svg>';
        if (chartDates) chartDates.innerHTML = dates.map(function(d){ return '<span>' + d + '</span>'; }).join('');
    }
    
    var chartActive = ['bg-white', 'text-primary', 'font-bold', 'shadow-sm'];
    var chartIdle = ['text-on-surface-variant'];
    function setChartBtnActive(btn) {
        document.querySelectorAll('.chart-filter-btn').forEach(function (b) {
            b.classList.remove('bg-white', 'text-primary', 'font-bold', 'shadow-sm', 'text-on-surface-variant', 'hover:bg-white/50');
            b.classList.add('text-on-surface-variant', 'hover:bg-white/50');
        });
        btn.classList.remove('text-on-surface-variant', 'hover:bg-white/50');
        chartActive.forEach(function (c) { btn.classList.add(c); });
    }
    
    document.querySelectorAll('.chart-filter-btn').forEach(function(btn) {
        var p = btn.getAttribute('data-period');
        if (p === currentPeriod) setChartBtnActive(btn);
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            setChartBtnActive(this);
            var period = this.getAttribute('data-period');
            fetch('/api/user/chart-data.php?period=' + period, { credentials: 'same-origin' }).then(function(r){ return r.json(); }).then(function(res){
                if (res.success && res.data) updateChart(res.data);
            }).catch(function(){ if (chartContainer) chartContainer.innerHTML = '<div class="absolute inset-0 flex items-center justify-center text-on-surface-variant text-sm">Failed to load chart</div>'; });
        });
    });
    
    // Deposit button - redirect to wallet
    var depositBtnDash = document.getElementById('deposit-btn-dash');
    if (depositBtnDash) {
        depositBtnDash.addEventListener('click', function() {
            window.location.href = '/dashboard/user/wallet?action=deposit';
        });
    }
});
</script>
</body></html>