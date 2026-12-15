const key = 'donocean:gary-tour';
const copy = {
    egg: ['Klik dit ei voor het volgende stukje van 100 Rifpunten.', 'Click this egg for the next piece of 100 Reef Points.'],
    menu: ['Open het menu linksboven.', 'Open the menu at the top left.'],
    store: ['Ga naar de Store. Daar maak je je keuze.', 'Open the Store to make your choice.'],
    'custom-donation': ['Kies Donate om zelf een bedrag in te vullen. Liever een dier? Kies een dierenkaart.', 'Choose Donate to enter your own amount, or pick an animal card.'],
    adoption: ['Kies hier het dier dat je wilt adopteren.', 'Choose an animal to adopt here.'],
    amount: ['Vul hier zelf je bedrag in. Jij beslist of je verdergaat.', 'Enter your amount here. You decide whether to continue.'],
    login: ['Klik op Log in.', 'Choose Log in.'],
    register: ['Kies Create one om een account te maken.', 'Choose Create one to make your account.'],
    'register-name': ['Vul hier je naam en e-mailadres in. Klik daarna op Create account.', 'Enter your name and email here, then choose Create account.'],
    email: ['Vul hier je e-mailadres in en klik daarna op Send me a code.', 'Enter your email here, then choose Send me a code.'],
    code: ['Vul hierboven zelf je zescijferige code in en klik dan op Log in.', 'Enter your six-digit code above, then choose Log in.'],
    resend: ['Geen code? Kies hier Send a new one.', 'No code yet? Choose Send a new one here.'],
    logout: ['Klik hier op Log out om uit te loggen.', 'Choose Log out here to sign out.'],
    profile: ['Open je profiel.', 'Open your profile.'],
    'tank-controls': ['Open eerst het menu linksonder in het water.', 'Open the menu at the bottom left of the water first.'],
    'aquarium-account': ['Kijk onderin het aquariummenu.', 'Look at the bottom of the aquarium menu.'],
    'edit-profile': ['Klik op Edit profile (het potlood) om je gegevens te wijzigen.', 'Choose Edit profile (the pencil) to edit your details.'],
    'donation-history': ['Klik op See my donations voor je overzicht.', 'Choose See my donations to see your donation history.'],
    download: ['Klik op Download om je bon als pdf op te slaan.', 'Choose Download to save your receipt as a PDF.'],
    'decor-title': ['Dit is de decoratiehoek. Kies een item dat je met je Rifpunten kunt kopen.', 'This is the decoration section. Choose an item you can buy with Reef Points.'],
};

// Bij deze stappen staat Gary liever onder de knop, zodat hij niet over het invulveld valt.
const tipBelow = new Set(['code']);

const guides = new Set(['donation', 'shop', 'decor', 'login', 'resend', 'register', 'logout', 'profile', 'history', 'receipt', 'egg']);

export function createGaryTour(widget) {
    const page = widget.dataset.garyPage;
    const signedIn = widget.dataset.garyAuth === 'yes';
    const available = (kind) => guides.has(kind) && !(kind === 'receipt' && page !== 'payment.success')
        && !(kind === 'logout' && !signedIn)
        && !(['login', 'resend', 'register'].includes(kind) && signedIn)
        && !(kind === 'profile' && page === 'profile.edit')
        && !(kind === 'history' && page === 'donations.index');

    const tip = document.createElement('aside');
    tip.className = 'gary-guide';
    tip.hidden = true;
    tip.setAttribute('aria-label', 'Gary');
    tip.innerHTML = '<div class="gary-guide-content"><img alt="" width="34" height="34"><div><strong>Gary</strong><p aria-live="polite"></p></div><button type="button"></button></div><span class="gary-guide-arrow" aria-hidden="true"></span>';
    tip.querySelector('img').src = widget.dataset.garyImage;
    const tipText = tip.querySelector('p');
    const stopButton = tip.querySelector('button');
    document.body.append(tip);

    let state = null;
    let target = null;
    let frame = 0;
    let previousStep = '';
    try {
        const saved = JSON.parse(sessionStorage.getItem(key) ?? 'null');
        if (saved && guides.has(saved.kind)) state = { kind: saved.kind, lang: saved.lang === 'nl' ? 'nl' : 'en' };
    } catch { /* The guide can still run on the current page. */ }

    function save() {
        try {
            if (state) sessionStorage.setItem(key, JSON.stringify(state));
            else sessionStorage.removeItem(key);
        } catch { /* Storage is optional. */ }
    }

    function find(name) {
        const candidates = name === 'decor-title'
            ? document.querySelectorAll('#tank-decor h2')
            : document.querySelectorAll('[data-gary-target="' + name + '"]');
        return [...candidates].find(node => node.getClientRects().length && !node.closest('[hidden]'));
    }

    function stop(restore = false) {
        const oldTarget = target;
        if (target) target.removeAttribute('data-gary-highlight');
        target = null;
        state = null;
        previousStep = '';
        tip.hidden = true;
        save();
        if (restore) oldTarget?.focus({ preventScroll: true });
    }

    function next() {
        switch (state.kind) {
            case 'donation':
                return page === 'payment' ? 'amount' : page === 'shop' ? 'custom-donation' : 'store';
            case 'shop':
                if (page === 'adopt' || page === 'payment') return null;
                return page === 'shop' ? 'adoption' : 'store';
            case 'decor':
                return page === 'shop' ? 'decor-title' : 'store';
            case 'login':
            case 'resend':
                if (signedIn) return null;
                if (page === 'login.code') return state.kind === 'resend' ? 'resend' : 'code';
                return page === 'login' ? 'email' : 'login';
            case 'register':
                if (signedIn) return null;
                if (page === 'login.code') return 'code';
                if (page === 'register') return 'register-name';
                return page === 'login' ? 'register' : 'login';
            case 'logout':
                return signedIn ? 'logout' : null;
            case 'profile':
            case 'history':
                if (page === 'profile.edit' || page === 'donations.index') return null;
                if (!signedIn) return page === 'login.code' ? 'code' : page === 'login' ? 'email' : 'login';
                return page === 'dashboard' ? state.kind === 'profile' ? 'edit-profile' : 'donation-history' : 'profile';
            case 'egg':
                if (!signedIn) return page === 'login.code' ? 'code' : page === 'login' ? 'email' : 'login';
                return page === 'dashboard' ? 'egg' : 'profile';
            case 'receipt':
                return page === 'payment.success' ? 'download' : null;
            default:
                return null;
        }
    }

    function position() {
        if (!target || !state) return;
        const rect = target.getBoundingClientRect();
        const width = document.documentElement.clientWidth;
        const height = Math.min(window.innerHeight, window.visualViewport?.height ?? window.innerHeight);
        if (rect.bottom < 0 || rect.top > height) { tip.hidden = true; return; }
        tip.hidden = false;
        const w = tip.offsetWidth;
        const h = tip.offsetHeight;
        const center = rect.left + rect.width / 2;
        const x = Math.max(8, Math.min(width - w - 8, center - w / 2));
        const roomBelow = height - rect.bottom >= h + 16;
        const above = tipBelow.has(previousStep) && roomBelow ? false : rect.top >= h + 18 || !roomBelow;
        const y = Math.max(8, Math.min(height - h - 8, above ? rect.top - h - 12 : rect.bottom + 12));
        tip.style.left = x + 'px';
        tip.style.top = y + 'px';
        tip.style.setProperty('--gary-arrow-x', Math.max(14, Math.min(w - 14, center - x)) + 'px');
        tip.dataset.garyPlacement = above ? 'above' : 'below';
    }

    function render() {
        frame = 0;
        if (!state) return;
        let step = next();
        if (!step) { stop(); return; }
        let match = find(step);
        if (!match && ['edit-profile', 'donation-history'].includes(step)) {
            step = 'aquarium-account';
            match = find(step);
        }
        if (!match && ['egg', 'aquarium-account'].includes(step)) {
            step = 'tank-controls';
            match = find(step);
        }
        if (!match && ['store', 'login', 'logout', 'profile'].includes(step)) {
            step = 'menu';
            match = find(step);
        }
        if (!match) { stop(); return; }
        if (target !== match) {
            if (target) target.removeAttribute('data-gary-highlight');
            target = match;
            target.setAttribute('data-gary-highlight', step);
            const rect = target.getBoundingClientRect();
            if (rect.top < 0 || rect.bottom > window.innerHeight) target.scrollIntoView({ block: 'center', behavior: 'instant' });
        }
        if (previousStep !== step) {
            previousStep = step;
            tipText.textContent = copy[step][state.lang === 'nl' ? 0 : 1];
            stopButton.textContent = state.lang === 'nl' ? 'Stop' : 'Stop';
            stopButton.setAttribute('aria-label', state.lang === 'nl' ? 'Stop rondleiding' : 'Stop guide');
        }
        position();
    }

    function schedule() {
        if (state && !frame) frame = requestAnimationFrame(render);
    }

    function start(kind, lang) {
        if (!available(kind)) return false;
        state = { kind, lang };
        save();
        widget.open = false;
        render();
        return true;
    }

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    window.visualViewport?.addEventListener('resize', schedule);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && state) stop(true);
    });
    document.addEventListener('click', event => {
        if (target?.contains(event.target) && previousStep === 'download') stop(false);
        else schedule();
    });
    for (const id of ['nav-menu', 'aquarium-controls']) {
        const panel = document.getElementById(id);
        if (panel) new MutationObserver(schedule).observe(panel, { attributes: true });
    }
    stopButton.addEventListener('click', () => stop(true));
    if (state) schedule();

    return { start, available };
}
