window.IoTPraktik = (function () {
    const STORAGE_KEY = 'iotstars';

    function loadStars() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        } catch (e) {
            return {};
        }
    }

    function saveStars(data) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch (e) {}
    }

    function getStars(store, id) {
        return store[id] || [0, 0, 0];
    }

    function countStars(store, id) {
        return getStars(store, id).reduce((a, b) => a + b, 0);
    }

    function toast(text) {
        const el = document.getElementById('pr-toast');
        if (!el) return;
        el.textContent = text;
        el.classList.add('show');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => el.classList.remove('show'), 2600);
    }

    function boom() {
        ['🎉', '⭐', '🌟', '🎊', '🚀', '💡'].forEach((emoji) => {
            for (let i = 0; i < 5; i++) {
                const s = document.createElement('span');
                s.className = 'cf';
                s.textContent = emoji;
                s.style.left = Math.random() * 100 + 'vw';
                s.style.animationDelay = Math.random() * 0.6 + 's';
                document.body.appendChild(s);
                setTimeout(() => s.remove(), 3000);
            }
        });
    }

    return { loadStars, saveStars, getStars, countStars, toast, boom };
})();
