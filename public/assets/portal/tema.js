(() => {
    const kunciTema = 'mayantara.portal.tema';
    const root = document.documentElement;
    const temaSistem = window.matchMedia('(prefers-color-scheme: dark)');
    let pilihanTema;

    try {
        pilihanTema = localStorage.getItem(kunciTema);
    } catch {
        // Tema masih bisa diganti saat penyimpanan browser dibatasi.
    }

    const setGelap = (gelap) => {
        root.classList.toggle('dark', gelap);
        document.querySelectorAll('[data-portal-tema]').forEach((tombol) => {
            tombol.setAttribute('aria-pressed', String(gelap));
        });
    };

    setGelap(pilihanTema ? pilihanTema === 'dark' : temaSistem.matches);
    temaSistem.addEventListener('change', ({ matches }) => {
        if (!pilihanTema) setGelap(matches);
    });

    document.addEventListener('DOMContentLoaded', () => {
        setGelap(root.classList.contains('dark'));
        document.querySelectorAll('[data-portal-tema]').forEach((tombol) => {
            tombol.hidden = false;
            tombol.addEventListener('click', () => {
                const gelap = !root.classList.contains('dark');
                pilihanTema = gelap ? 'dark' : 'light';
                setGelap(gelap);
                try {
                    localStorage.setItem(kunciTema, pilihanTema);
                } catch {
                    // Pilihan tetap berlaku untuk halaman yang sedang terbuka.
                }
            });
        });
    });
})();
