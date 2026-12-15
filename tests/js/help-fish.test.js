import assert from 'node:assert/strict';
import test from 'node:test';
import { answerHelpQuestion } from '../../resources/js/help-fish-answers.js';

test('understands the core Dutch and English help questions', () => {
    assert.equal(answerHelpQuestion('Waar is mijn fáctuur?').link, 'receipt');
    assert.equal(answerHelpQuestion('I need my receipt after payment').link, 'receipt');
    assert.equal(answerHelpQuestion('Ik heb geen code ontvangen').link, 'login');
    assert.equal(answerHelpQuestion('What do I feed my animal?').link, 'aquarium');
    assert.equal(answerHelpQuestion('Hoe werkt het ei?').link, 'aquarium');
    assert.equal(answerHelpQuestion('Kan ik als gast doneren?').link, 'donation');
    assert.equal(answerHelpQuestion('I want to pause my monthly contribution').link, 'contact');
});

test('unknown words do not trigger substring matches and fall back to support', () => {
    const answer = answerHelpQuestion('geheim reisadvies');
    assert.equal(answer.link, 'contact');
    assert.match(answer.text, /have an answer/);
});

test('gives concrete next steps and distinguishes related questions', () => {
    assert.match(answerHelpQuestion('Waar is mijn bon?').text, /Klik op Download/);
    assert.equal(answerHelpQuestion('Ik wil mijn bon opnieuw downloaden').link, 'contact');
    assert.equal(answerHelpQuestion('Waar zie ik mijn vorige donaties?').link, 'history');
    assert.match(answerHelpQuestion('Ik heb geen code ontvangen').text, /Send a new one/);
    assert.match(answerHelpQuestion('Hoe kan ik mijn vis voeren?').text, /kies Drop food/);
    assert.match(answerHelpQuestion('Hoe kan ik het aquarium ei openen?').text, /500 Rifpunten/);
    assert.equal(answerHelpQuestion('Hoe moet ik mijn donatie pauzeren?').link, 'contact');
    assert.equal(answerHelpQuestion('Kan ik zonder account doneren?').link, 'donation');
});

test('greets back without a support link and still answers a question after a greeting', () => {
    for (const question of ['hey', 'Hi there']) {
        assert.deepEqual(answerHelpQuestion(question), { link: null, lang: 'en', text: 'Hi! How can I help?' });
    }
    assert.equal(answerHelpQuestion('Hey, waar is mijn bon?').link, 'receipt');
});

test('replies in Dutch or English per message and keeps the button labels recognizable', () => {
    assert.equal(answerHelpQuestion('Hoi!').text, 'Hoi! Hoe kan ik helpen?');
    assert.equal(answerHelpQuestion('Hello!').text, 'Hi! How can I help?');
    assert.match(answerHelpQuestion('Waar is mijn bon?').text, /Klik op Download/);
    assert.match(answerHelpQuestion('Where is my receipt?').text, /Click Download/);
    assert.match(answerHelpQuestion('Hoe werkt mijn printer?').text, /Daar weet ik/);
    assert.match(answerHelpQuestion('How does my printer work?').text, /I don't have an answer/);
});

test('recognizes short Dutch prompts containing English button names', () => {
    assert.equal(answerHelpQuestion('help met login').lang, 'nl');
    assert.match(answerHelpQuestion('help met login').text, /vul je e-mailadres in/);
    assert.equal(answerHelpQuestion('help with login').lang, 'en');
    assert.equal(answerHelpQuestion('inloggen lukt niet').lang, 'nl');
});

test('general help offers examples and keeps the previous language when ambiguous', () => {
    assert.equal(answerHelpQuestion('help', 'nl').link, null);
    assert.match(answerHelpQuestion('help', 'nl').text, /Waar heb je hulp bij/);
    assert.match(answerHelpQuestion('help').text, /What do you need help with/);
    assert.equal(answerHelpQuestion('hulp', 'en').lang, 'nl');
    assert.equal(answerHelpQuestion('help with login', 'nl').lang, 'en');
});

test('opens the profile for a short request without stealing more specific topics', () => {
    assert.equal(answerHelpQuestion('profile').link, 'profile');
    assert.match(answerHelpQuestion('profile').text, /Edit profile/);
    assert.equal(answerHelpQuestion('profielfoto aanpassen').lang, 'nl');
    assert.match(answerHelpQuestion('mijn profiel').text, /Edit profile/);
    assert.equal(answerHelpQuestion('where is my receipt in my profile').link, 'receipt');
});

test('routes donations to the store and explains logout on desktop and mobile', () => {
    assert.match(answerHelpQuestion('Where can I donate?').text, /Open the Store/);
    assert.match(answerHelpQuestion('Hoe kan ik doneren?').text, /Open de Store/);
    assert.match(answerHelpQuestion('How do I log out?').text, /top right/);
    assert.match(answerHelpQuestion('Hoe kan ik uitloggen?').text, /op het menu/);
});

test('understands small typos without inventing an answer', () => {
    assert.match(answerHelpQuestion('Hoe kan ik uitlogen?').text, /Log out/);
    assert.match(answerHelpQuestion('Can I donat?').text, /Store/);
    assert.equal(answerHelpQuestion('Where is my recepit?').link, 'receipt');
    assert.equal(answerHelpQuestion('Hoe werkt mijn aquaruim?').link, 'aquarium');
    assert.equal(answerHelpQuestion('penguin sandwich').link, 'contact');
});

test('says hello when the only message is Roel', () => {
    assert.deepEqual(answerHelpQuestion(' Roel '), { link: null, lang: 'nl', text: 'Hoi Roel :)' });
});


test('asks what help is needed after a greeting and a general request', () => {
    const nl = answerHelpQuestion('hallo ik heb hulp nodig');
    assert.match(nl.text, /Waar heb je hulp bij/);
    assert.equal(nl.link, null);
    assert.match(answerHelpQuestion('Hello Gary, I need some help').text, /What do you need help with/);
    assert.equal(answerHelpQuestion('Hallo, waar is mijn bon?').link, 'receipt');
});


test('understands real login questions in English and Dutch', () => {
    const en = answerHelpQuestion('i need help logging in');
    assert.equal(en.link, 'login');
    assert.equal(en.lang, 'en');
    const nl = answerHelpQuestion('ik heb hulp nodig om in te loggen');
    assert.equal(nl.link, 'login');
    assert.equal(nl.lang, 'nl');
});

test('answers everyday FAQs in Dutch and English with the right next step', () => {
    const examples = [
        ['hoe doneer ik?', 'nl', 'donation', /Open de Store/],
        ['How do I donate?', 'en', 'donation', /Open the Store/],
        ['hoe log ik in?', 'nl', 'login', /zescijferige code/],
        ['How do I log in?', 'en', 'login', /six-digit code/],
        ['hoe log ik uit', 'nl', null, /rechtsboven op Log out/],
        ['How do I log out?', 'en', null, /top right/],
        ['Ik heb mijn code niet gekregen', 'nl', 'login', /Send a new one/],
        ["I didn't get a code", 'en', 'login', /Send a new one/],
        ['Kan ik doneren zonder account?', 'nl', 'donation', /geen account/],
        ['Can I donate without an account?', 'en', 'donation', /without an account/],
        ['Hoe kan ik betalen?', 'nl', 'donation', /iDEAL/],
        ['How can I pay?', 'en', 'donation', /iDEAL/],
        ['Waar gaat mijn donatie heen?', 'nl', 'projects', /opruimen van plastic/],
        ['Where does my money go?', 'en', 'projects', /removing plastic/],
        ['Hoe download ik mijn donatiebewijs?', 'nl', 'receipt', /bedankpagina/],
        ['Where can I find my receipt?', 'en', 'receipt', /Download/],
        ['Waar vind ik mijn oude donaties?', 'nl', 'history', /Donation history/],
        ['Where can I see my past donations?', 'en', 'history', /Donation history/],
        ['Hoe wijzig ik mijn naam of email?', 'nl', 'profile', /Edit profile/],
        ['How do I change my name or email?', 'en', 'profile', /Edit profile/],
        ['Hoe verwijder ik mijn account?', 'nl', 'profile-settings', /Delete account/],
        ['How do I delete my account?', 'en', 'profile-settings', /Delete account/],
        ['Hoe voer ik mijn vis?', 'nl', 'aquarium', /Drop food/],
        ['How do I feed my fish?', 'en', 'aquarium', /Drop food/],
        ['Wat kan ik met munten?', 'nl', 'decor', /Save spot/],
        ['What can I do with aquarium coins?', 'en', 'decor', /Save spot/],
        ['Hoe open ik het ei?', 'nl', 'aquarium', /500 Rifpunten/],
        ['How do I hatch the egg?', 'en', 'aquarium', /500 Reef Points/],
    ];

    for (const [question, language, link, message] of examples) {
        const answer = answerHelpQuestion(question);
        assert.equal(answer.lang, language, question);
        assert.equal(answer.link, link, question);
        assert.match(answer.text, message, question);
    }
});

test('explains creating an account in both languages and keeps login and donating separate', () => {
    for (const [question, lang] of [
        ['hoe maak ik een account aan?', 'nl'],
        ['Ik wil mij registreren', 'nl'],
        ['How do I create an account?', 'en'],
        ['I want to sign up', 'en'],
    ]) {
        const answer = answerHelpQuestion(question);
        assert.equal(answer.link, 'register', question);
        assert.equal(answer.lang, lang, question);
        assert.match(answer.text, /Create account/);
        assert.match(answer.text, /Check your email/);
    }
    assert.equal(answerHelpQuestion('Hoe log ik in?').link, 'login');
    assert.equal(answerHelpQuestion('Hoe doneer ik?').link, 'donation');
    assert.equal(answerHelpQuestion('Kan ik doneren zonder account?').link, 'donation');
});

test('understands small typos in account, login and donation questions', () => {
    for (const [question, link] of [
        ['hoe maak ik een acount aan', 'register'],
        ['hoe registreer ik', 'register'],
        ['how do i creat an acount', 'register'],
        ['how to sing up', 'register'],
        ['how do i loggin', 'login'],
        ['hoe doneeer ik', 'donation'],
        ['kan ik doneren zonder acount', 'donation'],
    ]) {
        assert.equal(answerHelpQuestion(question).link, link, question);
    }
});
