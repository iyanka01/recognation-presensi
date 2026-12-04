const clock = document.getElementById('live-clock-guru');
const date = document.getElementById('live-date-guru');
if (clock) {
    const formatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23',
    });
    const calendar = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
    });
    const calendarKey = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta', year: 'numeric', month: '2-digit', day: '2-digit',
    });
    const update = () => {
        const now = new Date();
        const waktu = formatter.formatToParts(now)
            .filter(part => ['hour', 'minute', 'second'].includes(part.type))
            .map(part => part.value).join(':');
        clock.textContent = waktu;
        if (date) {
            const parts = Object.fromEntries(calendarKey.formatToParts(now).map(({ type, value }) => [type, value]));
            const dateKey = [parts.year, parts.month, parts.day].join('-');
            if (date.dateTime !== dateKey) {
                date.dateTime = dateKey;
                date.textContent = calendar.format(now);
            }
        }
    };
    update();
    setInterval(update, 1000);
}
