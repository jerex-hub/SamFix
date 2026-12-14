</main>

    <!-- Footer: three steps + bottom bar -->
    <footer class="mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">

            <!-- Divider + steps -->
            <div class="border-t border-slate-200 dark:border-slate-800 pt-12 sm:pt-16 text-center">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-3">Simple from start to finish</p>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white mb-10 sm:mb-12">Back to connected, in three steps.</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-8">
                    <?php foreach ([
                        [1, 'smartphone',   'Drop it off',        'Bring in your device. We’ll take care of the diagnosis and give you a unique ticket.'],
                        [2, 'wrench',       'Stay in the loop',   'Check your repair status and estimated cost online, anytime you need an update.'],
                        [3, 'check-circle', 'Pick up & power on', 'Once your device is ready, stop by your service center and get back to your day.'],
                    ] as [$n, $ic, $title, $text]): ?>
                    <div class="flex flex-col items-center">
                        <div class="relative mb-5">
                            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700/70 text-slate-600 dark:text-slate-300">
                                <?= icon($ic, 'w-6 h-6') ?>
                            </span>
                            <span class="absolute -top-1.5 -right-1.5 grid h-5 w-5 place-items-center rounded-full bg-blue-600 text-white text-[10px] font-semibold ring-2 ring-[#F8FAFC] dark:ring-slate-950"><?= $n ?></span>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-2"><?= e($title) ?></h3>
                        <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400 max-w-xs"><?= e($text) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="mt-12 sm:mt-16 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-400 dark:text-slate-500">
                <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Built for better repairs.</p>
                <div class="flex items-center gap-4">
                    <a href="/admin/login.php" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Admin</a>
                    <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Your device is in good hands</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Shared Help Modal -->
    <div id="helpModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="helpTitle">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative space-y-6">
            <button type="button" id="closeHelpModal" aria-label="Close" class="absolute top-5 right-6 text-2xl leading-none text-slate-400 hover:text-slate-600 dark:hover:text-white">&times;</button>
            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/40 flex items-center justify-center">
                <?= icon('help-circle', 'w-5 h-5') ?>
            </div>
            <div>
                <h3 id="helpTitle" class="text-xl font-bold text-slate-900 dark:text-white">Here when you need us.</h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Find quick answers or reach our service center.</p>
            </div>
            <div class="space-y-3 border-t border-slate-100 dark:border-slate-800 pt-4 text-xs sm:text-sm">
                <div><strong class="block text-slate-900 dark:text-white mb-1">How do I track a repair?</strong><p class="text-slate-600 dark:text-slate-400">Enter the ticket number from your receipt in “Track your repair”.</p></div>
                <div class="border-t border-slate-100 dark:border-slate-800 pt-3"><strong class="block text-slate-900 dark:text-white mb-1">How long will it take?</strong><p class="text-slate-600 dark:text-slate-400">Most repairs take <?= e(defined('SHOP_TURNAROUND') ? SHOP_TURNAROUND : '2–3 business days') ?>. Your technician confirms after inspecting the device.</p></div>
                <div class="border-t border-slate-100 dark:border-slate-800 pt-3"><strong class="block text-slate-900 dark:text-white mb-1">Need a hand?</strong><p class="text-slate-600 dark:text-slate-400">Contact <?= e(defined('SHOP_EMAIL') ? SHOP_EMAIL : 'hello@fixflow.com') ?> or <?= e(defined('SHOP_PHONE') ? SHOP_PHONE : '09123456789') ?>.<br><?= e((defined('SHOP_HOURS') && is_array(SHOP_HOURS)) ? (SHOP_HOURS[0] ?? '') : 'Monday–Friday · 9 AM–6 PM') ?></p></div>
            </div>
            <button type="button" id="gotItBtn" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">Got it &#10003;</button>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('helpModal');
        if (!modal) return;
        const show = on => { modal.classList.toggle('hidden', !on); modal.classList.toggle('flex', on); };
        ['helpSupportBtn', 'mobileHelpBtn', 'openHelpCard'].forEach(id => {
            const b = document.getElementById(id);
            if (b) b.addEventListener('click', e => { e.preventDefault(); show(true); });
        });
        ['closeHelpModal', 'gotItBtn'].forEach(id => {
            const b = document.getElementById(id);
            if (b) b.addEventListener('click', () => show(false));
        });
        modal.addEventListener('click', e => { if (e.target === modal) show(false); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') show(false); });
    });
    </script>
</body>
</html>