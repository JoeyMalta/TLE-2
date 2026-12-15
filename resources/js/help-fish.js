import { answerHelpQuestion } from './help-fish-answers.js';
import { createGaryTour } from './gary-tour.js';

const widget = document.querySelector('[data-help-fish]');

if (widget) {
    const openKey = 'donocean:help-fish-open';
    const historyKey = 'donocean:help-fish-history';
    const limit = 6;
    const tour = createGaryTour(widget);
    const history = widget.querySelector('[data-help-history]');
    const form = widget.querySelector('[data-help-form]');
    const reset = widget.querySelector('[data-help-reset]');
    const send = widget.querySelector('[data-help-send]');
    const typing = widget.querySelector('[data-help-typing]');
    const input = form.elements.question;
    const links = Object.fromEntries([...widget.querySelectorAll('[data-help-link]')].map((link) => [link.dataset.helpLink, link]));
    const more = {
        receipt: 'Receipt FAQ',
        history: 'Open Donation history',
        profile: 'Open Profile',
        login: 'Open Log in',
        aquarium: 'Open my aquarium',
        donation: 'Open the Store',
        shop: 'Open the Store',
        projects: 'Open Projects',
        register: 'Open Create account',
        'profile-settings': 'Open Edit profile',
        decor: 'Find tank decorations',
        contact: 'Contact support',
    };

    let timer = null;
    let lastLanguage = 'en';
    let lastOffer = null;

    function remember(key, value) {
        try {
            sessionStorage.setItem(key, value);
        } catch {
            // The chat still works if browser storage is blocked.
        }
    }

    function scrollToLatest() {
        history.scrollTop = history.scrollHeight;
    }

    function appendQuestion(question) {
        const row = document.createElement('div');
        row.className = 'space-y-2';
        const ownMessage = document.createElement('p');
        ownMessage.className = 'ml-5 break-words rounded-xl bg-[#003755] px-3 py-2 text-white';
        ownMessage.textContent = `You: ${question}`;
        row.append(ownMessage);
        history.insertBefore(row, typing);
        if (history.children.length > limit + 1) history.firstElementChild.remove();
        scrollToLatest();
        return row;
    }

    function appendReply(row, question) {
        const answer = answerHelpQuestion(question, lastLanguage);
        lastLanguage = answer.lang;
        const reply = document.createElement('p');
        reply.className = 'mr-5 whitespace-pre-line rounded-xl bg-slate-100 px-3 py-2';
        reply.lang = answer.lang;
        for (const [index, line] of answer.text.split('\n').entries()) {
            const step = document.createElement('span');
            step.className = index === 0 ? 'block' : 'mt-1 block';
            step.textContent = index === 0 ? `Gary: ${line}` : line;
            reply.append(step);
        }

        if (answer.link) {
            const key = links[answer.link] ? answer.link : answer.link === 'history' ? 'login' : 'contact';
            const next = document.createElement('a');
            next.className = 'mt-2 block font-semibold underline';
            next.href = links[key].href;
            next.textContent = links[key].dataset.helpLabel ?? more[key];

            reply.append(next);
        }
        const kind = answer.tour ?? answer.link;
        lastOffer = tour.available(kind) ? { kind, lang: answer.lang } : null;
        if (lastOffer) {
            const prompt = document.createElement('p');
            prompt.className = 'mt-3 font-semibold';
            prompt.textContent = answer.lang === 'nl' ? 'Zal ik je erbij helpen?' : 'Would you like me to show you?';
            const yes = document.createElement('button');
            yes.type = 'button';
            yes.className = 'mt-1 min-h-11 rounded-md border border-[#003755] bg-white px-3 text-xs font-semibold text-[#003755]';
            yes.textContent = answer.lang === 'nl' ? 'Ja, wijs het aan' : 'Yes, show me';
            yes.addEventListener('click', () => tour.start(kind, answer.lang));
            reply.append(prompt, yes);
        }

        row.append(reply);
        scrollToLatest();
    }

    function setTyping(active) {
        typing.hidden = !active;
        send.setAttribute('aria-disabled', String(active));
        scrollToLatest();
    }

    let questions = [];
    try {
        widget.open = sessionStorage.getItem(openKey) === 'true';
        const saved = JSON.parse(sessionStorage.getItem(historyKey) ?? '[]');
        if (Array.isArray(saved)) {
            questions = saved.filter((question) => typeof question === 'string').slice(-limit)
                .map((question) => question.slice(0, 200));
        }
    } catch {
        // Old or unavailable storage does not prevent the widget from opening.
    }

    questions.forEach((question) => appendReply(appendQuestion(question), question));
    form.hidden = false;
    reset.hidden = !questions.length;
    widget.addEventListener('toggle', () => remember(openKey, String(widget.open)));
    widget.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && widget.open) {
            event.preventDefault();
            widget.open = false;
            widget.querySelector('summary').focus();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const question = input.value.trim().slice(0, 200);
        if (!question || timer !== null) return;
        if (lastOffer && /^(ja|jazeker|yes|sure|ja graag|yes please|graag)[.! ]*$/i.test(question)) {
            const offer = lastOffer;
            lastOffer = null;
            input.value = '';
            tour.start(offer.kind, offer.lang);
            return;
        }

        questions = [...questions, question].slice(-limit);
        remember(historyKey, JSON.stringify(questions));
        const row = appendQuestion(question);
        reset.hidden = false;
        input.value = '';
        input.focus();
        setTyping(true);
        timer = setTimeout(() => {
            timer = null;
            setTyping(false);
            appendReply(row, question);
        }, 950);
    });

    reset.addEventListener('click', () => {
        clearTimeout(timer);
        timer = null;
        setTyping(false);
        questions = [];
        lastLanguage = 'en';
        lastOffer = null;
        remember(historyKey, '[]');
        while (history.firstElementChild !== typing) history.firstElementChild.remove();
        reset.hidden = true;
        input.focus();
    });
}
