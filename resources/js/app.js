

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import { createIcons, icons } from 'lucide';

Alpine.plugin(intersect);

window.createLucideIcons = () => {
    try { createIcons({ icons }); } catch (_) {}
};

document.addEventListener('DOMContentLoaded', () => {
    window.createLucideIcons();
});

document.addEventListener('alpine:initialized', () => {
    window.createLucideIcons();
});

/* =========================================================
   Mini localStorage persister compatible Alpine.store,
   sans plugin externe (inspiration alpinejs/persist).
   ========================================================= */
const makePersist = () => (store, key) => {
    try {
        const raw = localStorage.getItem(key);
        if (raw !== null) {
            const data = JSON.parse(raw);
            Object.keys(data).forEach((k) => { store[k] = data[k]; });
        }
    } catch (_) {}

    const target = { ...store };
    const proxy = new Proxy(target, {
        set(obj, prop, value) {
            obj[prop] = value;
            try { localStorage.setItem(key, JSON.stringify(obj)); } catch (_) {}
            return true;
        },
    });

    Object.keys(store).forEach((k) => { proxy[k] = store[k]; });
    return proxy;
};

window.Alpine = Alpine;
Alpine.plugin(() => {
    Alpine.magic('persist', () => makePersist);
});

/* =========================================================
   Store AGED : thème + préférence utilisateur
   - Priorité : localStorage 'aged-theme' > prefers-color-scheme
   - Reflecte <html class="light|dark"> + <html style="color-scheme">
   ========================================================= */
document.addEventListener('alpine:init', () => {
    const applyTheme = (mode) => {
        const root = document.documentElement;
        root.classList.remove('light', 'dark');
        root.classList.add(mode === 'dark' ? 'dark' : 'light');
    };

    const readStored = () => {
        try { return localStorage.getItem('aged-theme'); } catch (_) { return null; }
    };
    const stored = readStored();
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialTheme = stored ? stored : (prefersDark ? 'dark' : 'light');
    applyTheme(initialTheme);

    Alpine.store('agedTheme', {
        mode: initialTheme,

        init() {
            if (!window.matchMedia) return;
            const mql = window.matchMedia('(prefers-color-scheme: dark)');
            const onChange = () => {
                if (readStored()) return;
                this.mode = mql.matches ? 'dark' : 'light';
                applyTheme(this.mode);
            };
            if (mql.addEventListener) mql.addEventListener('change', onChange);
            else if (mql.addListener) mql.addListener(onChange);
        },

        toggle() {
            this.mode = this.mode === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('aged-theme', this.mode); } catch (_) {}
            applyTheme(this.mode);
        },

        set(value) {
            this.mode = value === 'dark' ? 'dark' : 'light';
            try { localStorage.setItem('aged-theme', this.mode); } catch (_) {}
            applyTheme(this.mode);
        },
    });
});

/* =========================================================
   agedCarousel / agedMobileCarousel — carousel horizontal avec autoplay
   - Autoplay fluide sur desktop et mobile
   - Défilement au curseur / drag à la souris + swipe tactile
   - Pause au survol (hover) et lors de l'interaction
   - Reprise automatique après inactivité
   - Respecte prefers-reduced-motion
   ========================================================= */
window.agedCarousel = (config = {}) => ({
    cardCount: config.cardCount || 5,
    intervalMs: config.intervalMs || 6000,
    currentIndex: 0,
    _timer: null,
    _resumeTimer: null,
    _isInteracting: false,
    _prefersReducedMotion: false,

    // Drag à la souris
    isDragging: false,
    startX: 0,
    scrollLeft: 0,

    init() {
        this._prefersReducedMotion = window.matchMedia
            ? window.matchMedia('(prefers-reduced-motion: reduce)').matches
            : false;

        if (!this._prefersReducedMotion) {
            this._startAutoplay();
        }
    },

    destroy() {
        this._stopAutoplay();
        if (this._resumeTimer) clearTimeout(this._resumeTimer);
    },

    _startAutoplay() {
        this._stopAutoplay();
        if (this._prefersReducedMotion) return;

        this._timer = setInterval(() => {
            if (this._isInteracting || this.isDragging) return;
            const track = this.$refs.track;
            if (!track) return;

            const maxScroll = track.scrollWidth - track.clientWidth;
            if (track.scrollLeft >= maxScroll - 15) {
                this.currentIndex = 0;
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                this.currentIndex = (this.currentIndex + 1) % this.cardCount;
                this._scrollToIndex(this.currentIndex);
            }
        }, this.intervalMs);
    },

    _stopAutoplay() {
        if (this._timer) {
            clearInterval(this._timer);
            this._timer = null;
        }
    },

    _scrollToIndex(index) {
        const track = this.$refs.track;
        if (!track) return;
        const cards = track.children;
        if (!cards[index]) return;
        const cardLeft = cards[index].offsetLeft;
        const trackPadding = parseFloat(getComputedStyle(track).paddingLeft) || 0;
        track.scrollTo({ left: cardLeft - trackPadding, behavior: 'smooth' });
    },

    onScroll() {
        if (this.isDragging) return;
        const track = this.$refs.track;
        if (!track) return;
        const cards = track.children;
        const scrollLeft = track.scrollLeft;
        const trackPadding = parseFloat(getComputedStyle(track).paddingLeft) || 0;
        let closest = 0;
        let minDist = Infinity;
        for (let i = 0; i < cards.length; i++) {
            const dist = Math.abs(cards[i].offsetLeft - trackPadding - scrollLeft);
            if (dist < minDist) { minDist = dist; closest = i; }
        }
        this.currentIndex = closest;
    },

    onPointerDown(e) {
        this._isInteracting = true;
        this._stopAutoplay();
        if (this._resumeTimer) clearTimeout(this._resumeTimer);

        const track = this.$refs.track;
        if (track && e) {
            this.isDragging = true;
            this.startX = e.pageX - track.offsetLeft;
            this.scrollLeft = track.scrollLeft;
        }
    },

    onPointerMove(e) {
        if (!this.isDragging) return;
        const track = this.$refs.track;
        if (!track || !e) return;
        e.preventDefault();
        const x = e.pageX - track.offsetLeft;
        const walk = (x - this.startX) * 1.5;
        track.scrollLeft = this.scrollLeft - walk;
    },

    onPointerUp() {
        this.isDragging = false;
        this._isInteracting = false;
        if (this._resumeTimer) clearTimeout(this._resumeTimer);
        this._resumeTimer = setTimeout(() => {
            this._startAutoplay();
        }, 4000);
    },

    onMouseEnter() {
        this._isInteracting = true;
        this._stopAutoplay();
        if (this._resumeTimer) clearTimeout(this._resumeTimer);
    },

    onMouseLeave() {
        this.isDragging = false;
        this._isInteracting = false;
        if (this._resumeTimer) clearTimeout(this._resumeTimer);
        this._resumeTimer = setTimeout(() => {
            this._startAutoplay();
        }, 3000);
    },
});

window.agedMobileCarousel = window.agedCarousel;

Alpine.start();
