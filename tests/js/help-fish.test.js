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
    assert.match(answerHelpQuestion('Hoe kan ik het aquarium ei openen?').text, /500 munten/);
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
    assert.match(answerHelpQuestion('profile').text, /click the pencil/);
    assert.equal(answerHelpQuestion('profielfoto aanpassen').lang, 'nl');
    assert.match(answerHelpQuestion('mijn profiel').text, /potlood/);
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
