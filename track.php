<?php
// track.php: Track Repair Status (ticket code only, so nobody can look up someone else's phone number)
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Track Repair';
$activeNav = 'track';
$cur = '₱';

$trackingCode = strtoupper(trim((string) ($_GET['code'] ?? $_GET['search'] ?? '')));
$repair = null;
$error  = null;
$lookedUp = false; // FIX: always defined, so the template can tell "DB error" from "not found"

if ($trackingCode !== '') {
    $sql = 'SELECT r.*, s.service_name, s.base_price%s FROM repair_requests r
            LEFT JOIN services s ON r.service_id = s.service_id%s WHERE r.request_code = ? LIMIT 1';
    // Try with technician names first; fall back if the technicians table isn't set up yet.
    foreach ([[', t.full_name AS tech_name', ' LEFT JOIN technicians t ON r.technician_id = t.technician_id'], ['', '']] as [$cols, $join]) {
        try {
            $st = $pdo->prepare(sprintf($sql, $cols, $join));
            $st->execute([$trackingCode]);
            $repair = $st->fetch() ?: null;
            $lookedUp = true;
            break;
        } catch (PDOException $ex) {
            error_log('track.php lookup failed: ' . $ex->getMessage());
        }
    }
    if (!$lookedUp) {
        $error = 'An error occurred while looking up your repair. Please try again later.';
    } elseif (!$repair) {
        $error = 'No repair found for ticket: ' . $trackingCode;
    }
}

// FIX: the template uses $tracked, but the lookup stored the row in $repair
$tracked = $repair;

$stepOf     = ['Pending' => 1, 'In Progress' => 2, 'Ready for pickup' => 3, 'Completed' => 4];
$stepLabels = ['Received', 'In progress', 'Ready for pickup', 'Completed'];
$messages = [
    'Pending'          => 'We have your device. A technician will start on it soon.',
    'In Progress'      => 'Your technician is working on your device. Check back here for the latest status.',
    'Ready for pickup' => 'Your device is ready. Visit us during opening hours to collect it.',
    'Completed'        => 'This repair is complete. Thank you for choosing us.',
    'Cancelled'        => 'This repair was cancelled. Contact us if you have questions.',
];
$badges = [
    'Completed'        => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-900',
    'In Progress'      => 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border-blue-200 dark:border-blue-900',
    'Ready for pickup' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-900',
    'Cancelled'        => 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700',
];
$badgeDefault = 'bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 border-purple-200 dark:border-purple-900';

// FIX: $shop and the class strings below were only defined in index.php, so they were empty here
$shop = [
    'name'       => defined('SHOP_NAME') ? SHOP_NAME : 'Downtown Service Center',
    'address'    => defined('SHOP_ADDRESS') ? SHOP_ADDRESS : '214 Market Street, San Francisco, CA 94105',
    'area'       => defined('SHOP_AREA') ? SHOP_AREA : 'View on map',
    'phone'      => defined('SHOP_PHONE') ? SHOP_PHONE : '(415) 555-0120',
    'email'      => defined('SHOP_EMAIL') ? SHOP_EMAIL : 'hello@fixflow.com',
    'hours'      => (defined('SHOP_HOURS') && is_array(SHOP_HOURS)) ? SHOP_HOURS : ['Monday–Friday · 9 AM–6 PM', 'Saturday · 10 AM–4 PM'],
    'turnaround' => defined('SHOP_TURNAROUND') ? SHOP_TURNAROUND : '2–3 business days',
];

// Shared class strings (same as index.php)
$card  = 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800';
$field = 'w-full px-4 py-3 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm transition-colors';
$chip  = 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/40 flex items-center justify-center';
$well  = 'bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800';

require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    <!-- Page Header -->
    <div class="text-center mb-8 sm:mb-10 space-y-3">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Track Your Device Repair</h1>
        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm max-w-lg mx-auto leading-relaxed">
            Enter the ticket number from your repair receipt to check the status of your repair.
        </p>
    </div>

    <!-- Search Box Card -->
    <section id="track" class="scroll-mt-24">

        <div class="w-full max-w-2xl mx-auto <?= $card ?> rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col justify-between">
            <div class="space-y-6">
                <div class="w-12 h-12 rounded-2xl <?= $chip ?> shadow-sm"><?= icon('smartphone', 'w-6 h-6') ?></div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Track your repair</h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Enter the ticket number from your repair receipt.</p>
                </div>

                <!-- FIX: was action="index.php#track"; the lookup lives in track.php -->
                <form action="track.php#track" method="get" data-validate>
                    <label for="search" class="sr-only">Ticket number</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 dark:text-slate-500 pointer-events-none"><?= icon('search', 'w-5 h-5') ?></span>
                        <input type="text" id="search" name="search" required maxlength="30" value="<?= e($trackingCode) ?>" placeholder="e.g. SFX-2641"
                               class="<?= $field ?> pl-11 pr-36 py-3.5">
                        <button type="submit" class="absolute right-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-xs transition inline-flex items-center gap-1.5 shadow-sm">
                            Track repair <?= icon('arrow-right', 'w-4 h-4') ?>
                        </button>
                    </div>
                </form>

                <p class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400"><?= icon('help-circle', 'w-4 h-4') ?> Your ticket number starts with SFX and is on your receipt.</p>

                <?php if ($trackingCode !== ''): ?>
                <div id="result" role="status" class="<?= $card ?> rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                <?php if (!$lookedUp): ?>
                    <!-- FIX: show the DB error instead of a misleading "not found" -->
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50 flex items-center justify-center"><?= icon('help-circle', 'w-5 h-5') ?></span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Something went wrong</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400"><?= e((string) $error) ?></p>
                        </div>
                    </div>
                <?php elseif (!$tracked): ?>
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50 flex items-center justify-center"><?= icon('search', 'w-5 h-5') ?></span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">We couldn’t find “<?= e($trackingCode) ?>”</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Check the ticket number on your receipt, or call us on <?= e($shop['phone']) ?>.</p>
                        </div>
                    </div>
                <?php else:
                    $status = (string)$tracked['status'];
                    $step   = $stepOf[$status] ?? 0;
                    $shown  = $status === 'Pending' ? 'Received' : $status;
                    $cost   = $tracked['estimated_cost'] ?? $tracked['base_price'] ?? null;
                    $tech   = trim((string)($tracked['tech_name'] ?? ''));
                    $date   = !empty($tracked['created_at']) ? date('M j, Y', strtotime((string)$tracked['created_at'])) : '';
                ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Request code</span>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white"><?= e($tracked['request_code']) ?></h3>
                        </div>
                        <span class="inline-flex items-center self-start px-3 py-1.5 rounded-full text-xs font-semibold border <?= $badges[$status] ?? $badgeDefault ?>"><?= e($shown) ?></span>
                    </div>

                    <div>
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white"><?= e(trim($tracked['device_brand'] . ' ' . $tracked['device_model'])) ?></h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"><?= e($tracked['service_name'] ?: $tracked['issue']) ?></p>
                    </div>

                    <?php if ($status !== 'Cancelled'): ?>
                    <div class="py-2"><?= progress_stepper($step, $stepLabels) ?></div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="<?= $well ?> p-4 rounded-2xl">
                            <span class="text-xs text-slate-400 dark:text-slate-500 block mb-1">Estimated repair cost</span>
                            <span class="text-xl font-bold text-slate-900 dark:text-white"><?= $cost !== null && (float)$cost > 0 ? $cur . number_format((float)$cost, 2) : 'To be confirmed' ?></span>
                        </div>
                        <div class="<?= $well ?> p-4 rounded-2xl">
                            <span class="text-xs text-slate-400 dark:text-slate-500 block mb-1">Estimated turnaround</span>
                            <span class="text-xl font-bold text-slate-900 dark:text-white"><?= e($shop['turnaround']) ?></span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between gap-2 pt-4 text-xs text-slate-500 dark:text-slate-400 border-t border-slate-100 dark:border-slate-800">
                        <div>Received: <strong class="text-slate-800 dark:text-slate-200"><?= e($date) ?></strong></div>
                        <div>Your technician: <strong class="text-slate-800 dark:text-slate-200"><?= $tech !== '' ? e($tech) : 'Not assigned yet' ?></strong></div>
                    </div>

                    <div class="bg-blue-50/60 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/40 rounded-2xl p-4 flex items-center gap-3 text-xs text-blue-700 dark:text-blue-300">
                        <span class="shrink-0"><?= icon('help-circle', 'w-4 h-4') ?></span><span><?= e($messages[$status] ?? 'Check back here for the latest status.') ?></span>
                    </div>
                <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-100 dark:border-slate-800/80 flex items-center gap-4 rounded-2xl <?= $well ?> p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full <?= $chip ?>"><?= icon('shield-check', 'w-5 h-5') ?></span>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Good hands. Clear updates.</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Your repair status, estimated cost, and pickup information appear right here.</p>
                </div>
            </div>
        </div>
    </section><!-- FIX: was never closed -->
</div><!-- FIX: closes the max-w-3xl wrapper -->

<?php
require_once __DIR__ . '/includes/footer.php';
?>