import { knowledge, knowledgeDutch, knowledgeTypoWords } from './help-fish-knowledge.js';

const answers = [
    {
        link: 'register',
        keywords: ['register', 'registration', 'sign up', 'signup', 'create an account', 'create account', 'make an account', 'new account', 'registeren', 'registreren', 'aanmaken', 'account aanmaken', 'account maken', 'nieuwe account', 'nieuw account', 'hoe maak ik een account', 'account aan', 'maak een account', 'registreer', 'registreer ik', 'sing up', 'create my account'],
        text: '1. If you are on Log in, choose Create one. Or open Create account directly below.\n2. Enter your name and email and choose Create account.\n3. On Check your email, enter the six-digit code and choose Log in. Use the code within 10 minutes; no password is needed.',
        textNl: "1. Sta je op Log in? Klik op Create one, of open hieronder meteen Create account.\n2. Vul je naam en e-mailadres in en klik op Create account.\n3. Vul op Check your email de zescijferige code in en klik op Log in. De code is 10 minuten geldig; je hebt geen wachtwoord nodig.",
    },
    {
        link: 'donation',
        keywords: ['how can i pay', 'how do i pay', 'payment methods', 'can i pay with', 'ideal', 'paypal', 'apple pay', 'credit card', 'hoe kan ik betalen', 'hoe betaal ik', 'betaalmethodes', 'betalingsmethoden', 'betaalwijze', 'betalen met'],
        text: '1. Go to the Store and choose a sea animal or your own amount.\n2. At checkout choose iDEAL, PayPal, Apple Pay or card. This is a demo; no real charge is made.',
        textNl: "1. Ga naar de Store en kies een dier of je eigen bedrag.\n2. Kies bij het afrekenen iDEAL, PayPal, Apple Pay of kaart. In deze demo wordt niets echt afgeschreven.",
    },
    {
        link: 'projects',
        keywords: ['where does my money go', 'where does my donation go', 'what does my donation pay for', 'donation impact', 'waar gaat mijn geld heen', 'waar gaat mijn donatie heen', 'waar gaat mijn donatie naartoe', 'wat gebeurt er met mijn donatie', 'schoonmaakprojecten', 'cleanup projects'],
        text: 'Your donation supports removing plastic from oceans and rivers. Open Projects to see examples of the cleanup work. The digital animal is a thank-you, not a real animal purchase.',
        textNl: "Je donatie ondersteunt het opruimen van plastic uit oceanen en rivieren. Bekijk bij Projects voorbeelden van het schoonmaakwerk. Het digitale dier is een bedankje, geen echt dier.",
    },
    {
        link: 'profile-settings',
        keywords: ['delete my account', 'delete account', 'remove my account', 'account verwijderen', 'verwijder mijn account', 'mijn account wissen', 'account wissen', 'hoe verwijder ik mijn account'],
        text: 'Log in and open Edit profile. At the bottom, choose Delete account only if you really want to remove your account and its aquarium. Gary cannot do that for you.',
        textNl: "Log in en open Edit profile. Kies onderaan Delete account alleen als je je account én aquarium echt wilt verwijderen. Gary kan dit niet namens je doen.",
    },
    {
        link: 'decor',
        keywords: ['tank decorations', 'buy decorations', 'decorate my tank', 'decorate aquarium', 'place decorations', 'decoration', 'decorations', 'what can i do with aquarium coins', 'what can i do with reef points', 'reef points', 'wat kan ik met munten', 'wat kan ik met rifpunten', 'rifpunten', 'waarvoor zijn munten', 'waar kan ik munten aan uitgeven', 'aquarium versieren', 'aquarium inrichten', 'decoratie kopen', 'decoratie plaatsen', 'decoraties', 'decoratie'],
        text: 'Use Reef Points to buy a decoration in Store → Tank decorations. Then open Egg & decor → My decorations in your aquarium, pick a spot and choose Save spot. You can also save 500 Reef Points for a helper.',
        textNl: "Koop decoratie met Rifpunten via Store → Tank decorations. Open daarna in je aquarium Egg & decor → My decorations, kies een plek en klik op Save spot. Je kunt ook 500 Rifpunten sparen voor een helper.",
    },
    {
        link: 'contact',
        keywords: ['bon kwijt', 'kwijtgeraakte bon', 'receipt again', 'download again', 'lost receipt', 'oude bon', 'vorige donatie bon', 'bon opnieuw', 'bon nog een keer', 'kwijt bon'],
        text: 'Already closed the thank-you page? Donation history shows your past donations, but there is no PDF button there yet. Use Contact support to ask for a copy.',
        textNl: "Bedankpagina al gesloten? Onder Donation history zie je eerdere donaties, maar daar staat nog geen pdf-knop. Vraag via Contact support om een kopie.",
    },
    {
        link: 'history',
        keywords: ['donation history', 'donatiegeschiedenis', 'vorige donaties', 'past donations', 'previous donations', 'oude donaties', 'mijn donaties', 'my donations'],
        text: '1. Log in using the email you donated with.\n2. Open Donation history to see the date and amount of each donation.\nNeed a PDF for an older donation? Contact support.',
        textNl: "1. Log in met het e-mailadres waarmee je hebt gedoneerd.\n2. Open Donation history. Daar zie je het bedrag en de datum van elke donatie.\nEen pdf nodig van een oudere donatie? Vraag het aan de helpdesk.",
    },
    {
        link: 'receipt',
        keywords: ['bon', 'bonnetje', 'factuur', 'invoice', 'receipt', 'tax receipt', 'donatiebewijs', 'bewijs van donatie'],
        text: '1. After completing your donation, stay on the thank-you page.\n2. Click Download to save the receipt as a PDF.\nAlready closed that page? There is no PDF button in Donation history yet. Contact support for a copy.',
        textNl: "1. Blijf na het doneren op de bedankpagina.\n2. Klik op Download om je donatiebewijs als pdf op te slaan.\nPagina al gesloten? In Donation history staat nog geen pdf-knop. Vraag via Contact support om een kopie.",
    },
    {
        link: 'login',
        tour: 'resend',
        keywords: ['geen code', 'code niet ontvangen', 'code komt niet', 'no code', 'no email', 'didn t get a code', 'didnt get a code', 'haven t received my code', 'did not receive my code', 'code niet gekregen', 'ik krijg geen code', 'geen mail', 'code werkt niet', 'invalid code', 'expired code', 'code verlopen', 'code ontvangen', 'code not working'],
        text: '1. On Check your email, check that the address is right and look in your spam folder. In the demo, the code is shown in a Demo box on that page.\n2. Click No code? Send a new one. Use the newest six-digit code within 10 minutes.',
        textNl: "1. Controleer op Check your email of je e-mailadres klopt en kijk in je spammap. In de demo staat de code op die pagina in het vak Demo.\n2. Klik op No code? Send a new one en gebruik de nieuwste zescijferige code binnen 10 minuten.",
    },
    {
        link: 'login',
        keywords: ['login', 'log in', 'sign in', 'logging in', 'signing in', 'log into', 'inloggen', 'in te loggen', 'log ik in', 'aanmelden', 'code', 'inlogcode', 'otp', 'wachtwoord', 'password'],
        text: '1. Open Log in, enter your email and click Send me a code. There is no password.\n2. On Check your email, enter the six-digit code and click Log in. The code expires after 10 minutes.',
        textNl: "1. Open Log in, vul je e-mailadres in en klik op Send me a code. Je hebt geen wachtwoord nodig.\n2. Vul op Check your email de zescijferige code in en klik op Log in. De code is 10 minuten geldig.",
    },
    {
        link: 'contact',
        keywords: ['helpdesk', 'contact', 'support', 'medewerker', 'pauzeren', 'opzeggen', 'cancel', 'pause', 'refund', 'terugbetaling', 'stopzetten', 'recurring donation', 'vaste donatie', 'monthly donation', 'maandelijkse donatie', 'subscription', 'abonnement'],
        text: 'Open Contact support. Explain what you would like to change, for example pausing or cancelling a recurring donation. This chat cannot change a donation or access your account.',
        textNl: "Open Contact support en leg uit wat je wilt aanpassen, bijvoorbeeld een vaste donatie pauzeren of opzeggen. Gary kan je account niet inzien of aanpassen.",
    },
    {
        link: 'aquarium',
        keywords: ['voer', 'feed', 'eten', 'food', 'munt', 'munten', 'coins', 'coin', 'schelp', 'zeeglas', 'parel', 'shell', 'sea glass', 'pearl', 'drop', 'drops', 'afval', 'plastic', 'fles', 'flesje', 'litter', 'bottle', 'opruimen', 'clean up', 'voeren', 'voedsel'],
        text: "1. Open your aquarium and choose Collect today's food.\n2. Tap the water or choose Drop food. Catch shells (1), sea glass (10) or pearls (50) before they sink. Tap litter that drifts by to clean it up (5).\n3. Your Reef Points are saved. Spend them on decorations in the Store or save 500 for a helper.",
        textNl: "1. Open je aquarium en klik op Collect today's food.\n2. Tik op het water of kies Drop food. Vang schelpen (1), zeeglas (10) en parels (50) op voordat ze zinken. Tik op afval dat langs drijft om het op te ruimen (5).\n3. Je Rifpunten blijven bewaard. Koop decoratie in de Store of spaar 500 Rifpunten voor een helper.",
    },
    {
        link: 'aquarium',
        tour: 'egg',
        keywords: ['egg', 'ei', 'uitbroeden', 'hatch', 'gokken', 'gambling', 'ei openen', 'open egg'],
        text: '1. Click the egg in your aquarium to buy the next piece for 100 Reef Points. The next milestone is shown under the egg.\n2. After five pieces (500 Reef Points), the visible helper hatches: The helper stays a mystery until then. No donation or random draw is involved.',
        textNl: "1. Klik op het ei in je aquarium om een stukje voor 100 Rifpunten te kopen. Bij het ei staat de volgende drempel.\n2. Na vijf stukjes (500 Rifpunten) komt de getoonde helper eruit: het blijft een verrassing tot het ei uitkomt. Je hoeft niet te doneren.",
    },
    {
        link: 'aquarium',
        keywords: ['aquarium', 'visje', 'vis', 'diertje', 'animal', 'fish', 'kwal', 'jellyfish', 'mijn dier', 'my animal'],
        text: 'Log in with the email you used for your donation, then open My aquarium. Your adopted animals are digital and appear there, not in the shop.',
        textNl: "Log in met het e-mailadres waarmee je hebt gedoneerd en open je aquarium via je profiel. Daar zwemmen je geadopteerde dieren.",
    },
    {
        link: 'shop',
        keywords: ['adopt', 'adopteer', 'adopteren', 'dierenwinkel', 'shop', 'store', 'winkel'],
        text: '1. Open the shop and pick a sea animal.\n2. Open its adoption form and follow the steps to donate. After checkout, the thank-you page has your receipt.',
        textNl: "1. Open de winkel en kies een zeedier.\n2. Open het adoptieformulier en volg de stappen om te doneren. Na afloop staat je donatiebewijs op de bedankpagina.",
    },
    {
        link: 'donation',
        keywords: ['doneren', 'doneer', 'hoe doneer ik', 'donate', 'donating', 'donation', 'donatie', 'betalen', 'betaling', 'payment', 'gast', 'guest', 'zonder account', 'without account', 'zonder diertje', 'without adopting', 'bijdrage geven', 'een bijdrage geven'],
        text: '1. Open the Store. Choose a sea animal, or select Donate to choose your own amount.\n2. Follow the checkout steps. You can donate without an account.',
        textNl: "1. Open de Store. Kies een zeedier of kies Donate om zelf een bedrag in te vullen.\n2. Volg de betaalstappen. Je hebt geen account nodig.",
    },
    {
        link: 'profile',
        keywords: ['profile', 'my profile', 'edit profile', 'profile settings', 'profile picture', 'change email', 'change my email', 'change my name', 'profiel', 'mijn profiel', 'profiel aanpassen', 'profielfoto', 'naam veranderen', 'naam wijzigen', 'e mail wijzigen', 'email aanpassen', 'naam of email', 'name or email', 'change my email address', 'change my name or email'],
        text: '1. If you are not signed in, open Log in and use the code from your email.\n2. Select Profile in the menu. It shows your details and aquarium.\n3. To edit your details, choose Edit profile (the pencil) in the aquarium menu at the bottom left.',
        textNl: '1. Nog niet ingelogd? Open Log in en gebruik de code uit je e-mail.\n2. Ga in het menu naar Profile. Daar vind je je gegevens en je aquarium.\n3. Kies Edit profile (het potlood) in het aquariummenu linksonder om je gegevens aan te passen.',
    },
];

// Extra kennis over Donocean staat in help-fish-knowledge.js.
answers.push(...knowledge);

const fallback = {
    link: 'contact',
    text: "I don't have an answer for that yet. Try asking about a login code, a receipt or the aquarium. For anything else, use Contact support.",
    textNl: "Daar weet ik het antwoord nog niet op. Je kunt me vragen naar je inlogcode, je donatiebewijs of je aquarium. Voor iets anders kun je de helpdesk gebruiken.",
};

const spellingAliases = new Map([
    ['donat', 'donate'], ['loggin', 'login'], ['inloggn', 'inloggen'],
    ['uitlogen', 'uitloggen'], ['recepit', 'receipt'], ['aquaruim', 'aquarium'],
    ['acount', 'account'], ['accout', 'account'], ['registeer', 'registreer'], ['regristreren', 'registreren'],
]);
const typoWords = [
    'inloggen', 'uitloggen', 'inlogcode', 'login', 'logout', 'receipt', 'bonnetje', 'factuur',
    'doneren', 'donatie', 'donate', 'aquarium', 'aquariumdieren', 'voeren', 'feeding', 'adopteren',
    'profiel', 'profile', 'wachtwoord', 'password', 'support', 'helpdesk',
    'account', 'create', 'registreren', 'registreer', 'doneer',
];
typoWords.push(...knowledgeTypoWords);
const knownWords = new Set(answers.flatMap(answer => answer.keywords.flatMap(keyword => keyword.split(' '))));

function oneEditAway(left, right) {
    if (Math.abs(left.length - right.length) > 1) return false;
    let i = 0;
    while (i < left.length && i < right.length && left[i] === right[i]) i++;
    if (left.length === right.length) {
        return left.slice(i + 1) === right.slice(i + 1)
            || (left[i] === right[i + 1] && left[i + 1] === right[i] && left.slice(i + 2) === right.slice(i + 2));
    }
    const [longer, shorter] = left.length > right.length ? [left, right] : [right, left];
    return longer.slice(i + 1) === shorter.slice(i);
}

function fixHelpTypos(words) {
    return words.split(' ').map(word => {
        if (word.length < 4 || knownWords.has(word) || typoWords.includes(word)) return word;
        if (spellingAliases.has(word)) return spellingAliases.get(word);
        const matches = typoWords.filter(keyword => oneEditAway(word, keyword));
        return matches.length === 1 ? matches[0] : word;
    }).join(' ');
}

export function answerHelpQuestion(question, previousLang = 'en') {
    const normalized = question.toLowerCase().normalize('NFD')
        .replace(/\p{M}/gu, '')
        .replace(/[^a-z0-9]+/g, ' ')
        .trim();
    if (normalized === 'roel') return { link: null, lang: 'nl', text: 'Hoi Roel :)' };
    const words = fixHelpTypos(normalized);
    const helpRequest = words.replace(/^(?:hoi|hallo|hi|hey|hello)(?: gary)? /, '');
    if (/^(help(?: me)?|please help(?: me)?|hulp|help mij|kun je me helpen|can you help(?: me)?|ik heb (?:even )?hulp nodig|ik (?:wil|zoek) hulp|i (?:need|would like) (?:some )?help)$/.test(helpRequest)) {
        const helpLang = helpRequest === 'help' ? previousLang : /^(hulp|help mij|kun je|ik )/.test(helpRequest) ? 'nl' : 'en';
        return {
            link: null,
            lang: helpLang,
            text: helpLang === 'nl'
                ? 'Waar heb je hulp bij? Probeer: "Ik krijg geen inlogcode", "Waar is mijn bon?" of "Hoe voer ik mijn vis?"'
                : 'What do you need help with? Try "I did not get my login code", "Where is my receipt?" or "How do I feed my fish?"',
        };
    }

    if (/\b(log\s*out|logout|sign\s*out|signout|uitloggen|uitlog|log uit|log ik uit|afmelden)\b/.test(words)) {
        const lang = /\b(uitloggen|uitlog|log uit|log ik uit|afmelden|hoe|waar)\b/.test(words) ? 'nl' : 'en';
        return {
            lang,
            tour: 'logout',
            text: lang === 'nl'
                ? "Op desktop: klik rechtsboven op Log out.\nOp mobiel: tik linksboven op het menu en kies Log out.\nZie je alleen Log in? Dan ben je al uitgelogd."
                : "On desktop: click Log out at the top right.\nOn mobile: open the menu at the top left and choose Log out.\nIf you only see Log in, you are already logged out.",
            link: null,
        };
    }

    const dutch = /\b(hoi|hallo|he|goeiemorgen|goedemorgen|goedemiddag|goedenavond|waar|hoe|profiel|profielfoto|wijzigen|help met|hulp bij|hulp met|probleem met|lukt|krijg|bekijken|vinden|welke|wat|kan ik|mag ik|moet ik|ik heb|ik wil|mijn|jouw|geen|niet|kwijt|verloren|opnieuw|bon|bonnetje|factuur|donatiebewijs|inlogcode|inloggen|registeren|registreren|registreer|aanmaken|account maken|nieuw account|nieuwe account|bijdrage geven|in te loggen|log ik in|aanmelden|wachtwoord|voer|voeren|doneer|doneren|donatie|donaties|donatiegeschiedenis|betalen|betaling|ei|uitbroeden|visje|kwal|diertje|munten|rifpunten|schelp|zeeglas|parel|afval|fles|flesje|opruimen|adopteren|winkel|medewerker|pauzeren|opzeggen|stopzetten|terugbetaling|zonder|gast|betalen|betaal|betaalmethodes|betalingsmethoden|betaalwijze|verwijderen|verwijder|wissen|versieren|inrichten|decoratie|decoraties|schoonmaakprojecten|gekregen)\b/.test(words);
    const nl = dutch || knowledgeDutch.test(words);
    const lang = nl ? 'nl' : 'en';
    const localize = (answer) => ({ ...answer, lang, text: nl ? answer.textNl : answer.text });

    if (/^(?:(?:hi|hey|hello|hoi|hallo|he|heya|yo)(?: there| gary| jellyfish| kwal)?|good (?:morning|afternoon|evening)|goeie?morgen|goedemorgen|goedemiddag|goedenavond)$/.test(words)) {
        return { link: null, lang, text: dutch ? 'Hoi! Hoe kan ik helpen?' : 'Hi! How can I help?' };
    }

    const haystack = ` ${words} `;
    if (/\b(bon|bonnetje|factuur|receipt|donatiebewijs)\b/.test(words)
        && /\b(kwijt|lost|verloren|opnieuw)\b/.test(words)) return localize(answers.find(answer => answer.keywords.includes('bon kwijt')));

    let best = fallback;
    let score = 0;
    for (const answer of answers) {
        const match = answer.keywords.reduce((strongest, keyword) => {
            if (!haystack.includes(` ${keyword} `)) return strongest;
            const weight = keyword === 'my profile' || keyword === 'mijn profiel' ? 1 : keyword.split(' ').length;
            return Math.max(strongest, weight);
        }, 0);
        if (match <= score) continue;
        best = answer;
        score = match;
    }
    return localize(best);
}
