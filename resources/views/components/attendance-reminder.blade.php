<div id="pkl-reminder-banner" class="hidden mb-4 rounded-xl border border-amber-400/40 bg-amber-500/10 px-4 py-3 text-amber-100">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p id="pkl-reminder-title" class="text-sm font-semibold text-amber-300"></p>
            <p id="pkl-reminder-message" class="mt-0.5 text-xs text-amber-100/90"></p>
        </div>
        <button
            type="button"
            onclick="document.getElementById('pkl-reminder-banner').classList.add('hidden')"
            class="text-xs text-amber-200/70 hover:text-white"
        >
            Tutup
        </button>
    </div>
</div>

<script>
(function () {
    const reminderUrl = @json(route('pkl.reminder.status'));

    function triggerBrowserNotification(title, body, tag) {
        if (!('Notification' in window)) return;

        const showNotif = () => {
            new Notification(title, {
                body: body,
                tag: tag,
            });
        };

        if (Notification.permission === 'granted') {
            showNotif();
        } else if (Notification.permission === 'default') {
            Notification.requestPermission().then((permission) => {
                if (permission === 'granted') {
                    showNotif();
                }
            });
        }
    }

    async function checkAttendanceReminder() {
        try {
            const response = await fetch(reminderUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) return;

            const data = await response.json();
            const banner = document.getElementById('pkl-reminder-banner');
            const titleEl = document.getElementById('pkl-reminder-title');
            const msgEl = document.getElementById('pkl-reminder-message');

            if (!data.should_remind || !banner) return;

            const title = data.title || 'Pengingat Absensi PKL';
            const message = data.message || '';

            titleEl.textContent = title;
            msgEl.textContent = message;
            banner.classList.remove('hidden');

            const todayKey = new Date().toISOString().slice(0, 10);
            const notifTag = `pkl-reminder-${todayKey}-${data.type || 'general'}`;
            triggerBrowserNotification(title, message, notifTag);
        } catch (error) {
            // Abaikan error sesaat
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        checkAttendanceReminder();
        setInterval(checkAttendanceReminder, 5 * 60 * 1000);
    });
})();
</script>