/* Akili: small helpers that make the pages feel like an app. No build step needed. */

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => console.error('Service worker registration failed:', error));
    });
}

/* ---------- Install the app ---------- */
let installPrompt;
const installPanels = document.querySelectorAll('[data-install-panel]');
const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
const isInstalled = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

if (!isInstalled) {
    installPanels.forEach((panel) => {
        panel.hidden = false;
        panel.querySelector('.install-button').hidden = isIos;
        panel.querySelector('[data-ios-install-help]').hidden = !isIos;
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
});

window.addEventListener('appinstalled', () => installPanels.forEach((panel) => { panel.hidden = true; }));

document.querySelectorAll('.install-button').forEach((button) => button.addEventListener('click', async () => {
    if (!installPrompt) {
        button.closest('[data-install-panel]')?.querySelector('[data-browser-install-help]')?.removeAttribute('hidden');
        return;
    }
    const prompt = installPrompt;
    installPrompt = null;
    prompt.prompt();
    await prompt.userChoice;
}));

/* ---------- Confirm before deleting ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

/* ---------- Toast fades away ---------- */
document.querySelectorAll('.toast').forEach((toast) => {
    setTimeout(() => toast.classList.add('toast-hide'), 4000);
    toast.addEventListener('click', () => toast.classList.add('toast-hide'));
});

/* ---------- Akili: class picker, topic lists, the game and live games ---------- */
const akiliToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const akiliPost = (url, data) => fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': akiliToken }, body: JSON.stringify(data ?? {}) });
const akiliShapes = ['▲', '◆', '●', '■'];
const akiliEscape = (text) => String(text ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

document.querySelectorAll('[data-curriculum]').forEach((curriculum) => {
    const level = curriculum.form.querySelector('[data-level]');
    const filter = () => {
        level.querySelectorAll('optgroup').forEach((group) => { group.hidden = group.dataset.for !== curriculum.value; group.disabled = group.hidden; });
        if (level.selectedOptions[0]?.parentElement.hidden) {
            level.value = level.querySelector(`optgroup[data-for="${curriculum.value}"] option`)?.value ?? '';
        }
    };
    curriculum.addEventListener('change', filter);
    filter();
});

document.querySelectorAll('[data-topic-list]').forEach((list) => {
    const subject = list.form.querySelector('[data-topic-subject]');
    const band = list.form.querySelector('[data-topic-band]');
    const filter = () => {
        list.querySelectorAll('option[data-subject]').forEach((option) => {
            option.hidden = option.dataset.subject !== subject.value || (band && option.dataset.band && option.dataset.band !== band.value);
        });
        if (list.selectedOptions[0]?.hidden) list.value = '';
    };
    subject.addEventListener('change', filter);
    band?.addEventListener('change', filter);
    filter();
});

/* The game: the page shows one question at a time and the server marks each answer. */
const game = document.getElementById('game');
if (game) {
    const questions = JSON.parse(game.querySelector('[data-questions]').textContent);
    const blitz = game.dataset.mode === 'blitz';
    const seconds = Number(game.dataset.seconds);
    const el = (name) => game.querySelector(`[data-${name}]`);
    let index = Number(game.dataset.start);
    let busy = false;
    let deadline = 0;
    let tick = null;
    const finish = async () => {
        clearInterval(tick);
        await akiliPost(game.dataset.finishUrl);
        window.location = game.dataset.resultUrl;
    };
    const timer = () => {
        const left = Math.max(0, deadline - Date.now());
        el('timer').style.width = `${(left / ((blitz ? seconds : seconds) * 1000)) * 100}%`;
        el('timer').parentElement.classList.toggle('hurry', left < (blitz ? 10000 : 5000));
        el('count').textContent = blitz ? `⏱️ ${Math.ceil(left / 1000)} s · ${index}` : `${index + 1} / ${questions.length} · ${Math.ceil(left / 1000)} s`;
        if (left === 0 && !busy) {
            blitz ? finish() : answer(null);
        }
    };
    const show = () => {
        if (index >= questions.length) return finish();
        const question = questions[index];
        el('topic').textContent = question.topic;
        el('text').textContent = question.text;
        el('feedback').hidden = true;
        el('options').innerHTML = question.options.map((option, i) => `<button type="button" class="ak-option ak-option-${i}" data-choice="${i}"><b>${akiliShapes[i]}</b><span>${akiliEscape(option)}</span></button>`).join('');
        if (!blitz) {
            deadline = Date.now() + seconds * 1000;
        }
        busy = false;
        timer();
    };
    const answer = async (choice) => {
        if (busy) return;
        busy = true;
        game.querySelectorAll('.ak-option').forEach((button) => { button.disabled = true; });
        const response = await akiliPost(game.dataset.answerUrl, { index, choice });
        if (response.status === 409) {
            const state = await response.json();
            return state.over ? finish() : window.location.reload();
        }
        const result = await response.json();
        el('score-text').textContent = result.score;
        game.querySelectorAll('.ak-option').forEach((button) => {
            const i = Number(button.dataset.choice);
            button.classList.toggle('is-right', i === result.answer);
            button.classList.toggle('is-wrong', i === choice && !result.correct);
        });
        index++;
        if (blitz) {
            game.classList.add(result.correct ? 'flash-right' : 'flash-wrong');
            setTimeout(() => { game.classList.remove('flash-right', 'flash-wrong'); result.over ? finish() : show(); }, 350);

            return;
        }
        clearInterval(tick);
        el('feedback').hidden = false;
        el('feedback').className = `ak-feedback ${result.correct ? 'is-right' : 'is-wrong'}`;
        el('feedback-title').textContent = choice === null ? game.dataset.late : (result.correct ? `${game.dataset.right} +${result.points}` : game.dataset.wrong);
        el('feedback-text').textContent = result.explanation ?? '';
        el('next').onclick = () => { if (result.over) return finish(); tick = setInterval(timer, 200); show(); };
    };
    el('options').addEventListener('click', (event) => {
        const button = event.target.closest('[data-choice]');
        if (button) answer(Number(button.dataset.choice));
    });
    document.addEventListener('keydown', (event) => {
        const i = ['1', '2', '3', '4'].indexOf(event.key);
        if (i >= 0 && !busy) answer(i);
    });
    if (blitz) {
        deadline = Date.now() + Number(game.dataset.remaining);
    }
    tick = setInterval(timer, 200);
    show();
}

/* Live games: every screen asks the server for the state; the host moves the game on. */
const live = document.getElementById('live');
if (live) {
    const host = live.dataset.role === 'host';
    const t = (name) => live.dataset[`t${name[0].toUpperCase()}${name.slice(1)}`] ?? '';
    const stage = live.querySelector('[data-stage]');
    let shown = '';
    let state = null;
    let endsAt = 0;
    const options = (question, answer, counts, clickable) => `<div class="ak-options ak-live-options">${question.options.map((option, i) => `
        <button type="button" class="ak-option ak-option-${i} ${answer === null ? '' : (i === answer ? 'is-right' : 'is-dim')}" data-choice="${i}" ${clickable ? '' : 'disabled'}>
            <b>${akiliShapes[i]}</b><span>${akiliEscape(option)}</span>${counts ? `<em>${counts[i]}</em>` : ''}</button>`).join('')}</div>`;
    const board = (players, size) => `<ol class="ak-live-board">${players.slice(0, size).map((p, i) => `<li><span>${['🥇', '🥈', '🥉'][i] ?? i + 1}</span><strong>${akiliEscape(p.nickname)}</strong><em>${p.score}</em></li>`).join('')}</ol>`;
    const render = () => {
        const s = state;
        const key = [s.status, s.current, s.me?.answered, host ? s.playerCount : '', s.status === 'finished' ? s.players.length : ''].join('|');
        live.querySelectorAll('[data-progress]').forEach((p) => { p.textContent = s.status === 'lobby' ? `${s.playerCount} ${t('players')}` : `${Math.min(s.current + 1, s.total)} / ${s.total}`; });
        if (host) {
            const button = live.querySelector('[data-next-button]');
            button.hidden = s.status === 'finished';
            button.textContent = { lobby: t('start'), question: t('reveal'), reveal: s.current + 1 < s.total ? t('next') : t('end') }[s.status] ?? '';
            button.disabled = s.status === 'lobby' && s.playerCount === 0;
            live.querySelector('[data-players]').innerHTML = s.status === 'lobby' ? s.players.map((p) => `<li>${akiliEscape(p.nickname)}</li>`).join('') : '';
        } else {
            live.querySelector('[data-me]').textContent = s.me ? `${s.me.nickname} · ${t('place')} ${s.me.rank}` : '';
            live.querySelector('[data-my-score]').textContent = s.me?.score ?? 0;
        }
        if (key === shown) return;
        shown = key;
        if (s.status === 'lobby') {
            stage.innerHTML = host ? `<div class="ak-live-wait"><b>${s.playerCount}</b><span>${t('players')}</span></div>` : `<div class="ak-live-wait"><b>🙌</b><span>${t('wait')}</span></div>`;
        } else if (s.status === 'question') {
            if (host || !s.me?.answered) {
                stage.innerHTML = `<div class="ak-timer"><span data-live-timer></span></div><h1 class="ak-question">${akiliEscape(s.question.text)}</h1>${options(s.question, null, null, !host)}${host ? `<p class="ak-live-count"><b data-answered>${s.answered}</b> ${t('answered')}</p>` : ''}`;
            } else {
                stage.innerHTML = `<div class="ak-live-wait"><b>⏳</b><span>${t('sent')}</span></div>`;
            }
        } else if (s.status === 'reveal') {
            const mine = s.me ? `<div class="ak-live-result ${s.me.correct ? 'is-right' : 'is-wrong'}"><b>${s.me.correct ? '✅' : '❌'}</b><strong>${s.me.answered ? (s.me.correct ? t('right') : t('wrong')) : t('none')}</strong><span>+${s.me.points} ${t('points')}</span></div>` : '';
            stage.innerHTML = host
                ? `<h1 class="ak-question">${akiliEscape(s.question.text)}</h1>${options(s.question, s.answer, s.counts, false)}${s.explanation ? `<p class="ak-live-why">💡 ${akiliEscape(s.explanation)}</p>` : ''}${board(s.players, 5)}`
                : mine;
        } else if (s.status === 'finished') {
            const top = s.players.slice(0, 3);
            stage.innerHTML = `<h1 class="ak-live-over">🏆 ${t('over')}</h1>
                <div class="ak-podium">${[1, 0, 2].map((i) => top[i] ? `<div class="ak-podium-${i + 1}"><strong>${akiliEscape(top[i].nickname)}</strong><span>${top[i].score}</span><b>${i + 1}</b></div>` : '').join('')}</div>
                ${s.me ? `<p class="ak-live-mine">${t('place')} ${s.me.rank} · ${s.me.score} ${t('points')}</p>` : board(s.players, 50)}`;
        }
    };
    const poll = async () => {
        try {
            const response = await fetch(live.dataset.stateUrl, { headers: { Accept: 'application/json' } });
            if (response.ok) {
                state = await response.json();
                endsAt = Date.now() + state.remaining;
                render();
            }
        } catch (error) { /* the network came back later */ }
        if (!state || state.status !== 'finished') setTimeout(poll, host ? 1000 : 1500);
    };
    setInterval(() => {
        const bar = live.querySelector('[data-live-timer]');
        if (bar && state) bar.style.width = `${(Math.max(0, endsAt - Date.now()) / (state.seconds * 1000)) * 100}%`;
        const answered = live.querySelector('[data-answered]');
        if (answered && state) answered.textContent = state.answered;
    }, 200);
    stage.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-choice]');
        if (!button || host || !state || state.status !== 'question') return;
        stage.querySelectorAll('[data-choice]').forEach((b) => { b.disabled = true; });
        button.classList.add('is-picked');
        await akiliPost(live.dataset.answerUrl, { question: state.current, choice: Number(button.dataset.choice) });
        state.me.answered = true;
        render();
    });
    live.querySelector('[data-next-button]')?.addEventListener('click', async (event) => {
        event.target.disabled = true;
        await akiliPost(live.dataset.nextUrl);
        poll();
    });
    poll();
}
