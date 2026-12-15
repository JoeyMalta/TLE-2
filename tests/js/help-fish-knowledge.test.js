import test from 'node:test';
import assert from 'node:assert/strict';
import { answerHelpQuestion } from '../../resources/js/help-fish-answers.js';

const ask = (question) => answerHelpQuestion(question);

test('Gary explains what Donocean is and the goal, in Dutch and English', () => {
    for (const [question, lang] of [['Wat is Donocean?', 'nl'], ['what is this website', 'en'], ['welk doel steunen jullie', 'nl'], ['why should I donate', 'en']]) {
        const answer = ask(question);
        assert.equal(answer.lang, lang, question);
        assert.match(answer.text, /1[.,]000[.,]000/, question);
        assert.match(answer.text, /test/i, question);
    }
});

test('Gary explains the bottle counter and calls €1 per bottle an example', () => {
    const answer = ask('hoeveel flessen zijn er al opgeruimd');
    assert.equal(answer.lang, 'nl');
    assert.match(answer.text, /voorbeeldcijfer/);
    assert.match(ask('how far are we with the goal').text, /example figure/);
});

test('Gary knows Reef Points, drops and litter', () => {
    assert.match(ask('wat zijn rifpunten').text, /schelp \(1\).*zeeglas \(10\).*parel \(50\)/s);
    assert.match(ask('what are reef points?').text, /never real money/);
    assert.match(ask('how do i get a pearl').text, /every five meals/);
    assert.match(ask('waarom drijft er afval in mijn aquarium').text, /90 seconden/);
    assert.match(ask('litter in my tank').text, /5 Reef Points/);
});

test('Gary knows growth stages, daily food, the egg and the Store tabs', () => {
    assert.match(ask('hoe groeit mijn dier').text, /vanaf 15 maaltijden/);
    assert.match(ask('how does my fish grow').text, /from 5 meals/);
    assert.match(ask('hoeveel voer krijg ik per dag').text, /5 brokjes/);
    const egg = ask('wat zit er in het ei?');
    assert.equal(egg.tour, 'egg');
    assert.match(egg.text, /verrassing/);
    assert.doesNotMatch(egg.text, /zeepaard|seahorse|slak|snail/i);
    assert.match(ask('what can i buy in the store').text, /two tabs/);
    assert.match(ask('welke projecten zijn er').text, /Projects/);
    assert.match(ask('is my animal real?').text, /digital/);
});

test('Gary still understands small typos in the new topics', () => {
    assert.match(ask('wat zijn rifpunte').text, /Rifpunten/);
    assert.match(ask('hoe groeie mijn dier').text, /maaltijden/);
    assert.match(ask('wat zit er in het ei helpr').text, /helper/);
    assert.equal(ask('wat is donocan').link, 'projects');
});

test('the new knowledge does not take over login, donating or receipts', () => {
    assert.equal(ask('Hoe log ik in?').link, 'login');
    assert.equal(ask('Hoe doneer ik?').link, 'donation');
    assert.equal(ask('waar is mijn bon').link, 'receipt');
    assert.equal(ask('hoe maak ik een account aan').link, 'register');
});
