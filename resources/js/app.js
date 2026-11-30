const closeMenus = () => {
    document.querySelectorAll('.site-nav.is-open, .workspace-sidebar.is-open').forEach((menu) => menu.classList.remove('is-open'));
    document.body.classList.remove('menu-open');
    document.querySelectorAll('.menu-toggle[aria-expanded="true"]').forEach((button) => {
        button.setAttribute('aria-expanded', 'false');
        if (button.hasAttribute('aria-controls') && button.getAttribute('aria-controls') === 'site-nav') {
            button.setAttribute('aria-label', 'Open navigation');
        }
    });
};

document.querySelectorAll('.menu-toggle[aria-controls="site-nav"]').forEach((button) => {
    button.addEventListener('click', () => {
        const menu = document.getElementById(button.getAttribute('aria-controls'));
        const isOpen = menu.classList.toggle('is-open');
        button.setAttribute('aria-expanded', String(isOpen));
        button.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        document.body.classList.toggle('menu-open', isOpen);
    });
});

const cookiePanel = document.querySelector('[data-cookie-consent]');
if (cookiePanel) {
    const preferenceKey = 'deyvoras-cookie-choice-v1';
    const choiceButtons = cookiePanel.querySelectorAll('[data-cookie-choice]');
    const settingsButtons = document.querySelectorAll('[data-cookie-settings]');
    const showCookiePanel = () => {
        cookiePanel.hidden = false;
        cookiePanel.querySelector('[data-cookie-choice="essential"]')?.focus();
    };

    try {
        if (!window.localStorage.getItem(preferenceKey)) cookiePanel.hidden = false;
    } catch {
        cookiePanel.hidden = false;
    }

    choiceButtons.forEach((button) => button.addEventListener('click', () => {
        try {
            window.localStorage.setItem(preferenceKey, button.dataset.cookieChoice);
        } catch {
            // Keep the choice for this page view when browser storage is unavailable.
        }
        cookiePanel.hidden = true;
    }));

    settingsButtons.forEach((button) => button.addEventListener('click', showCookiePanel));
}

document.querySelectorAll('#site-nav a').forEach((link) => {
    link.addEventListener('click', closeMenus);
});

document.querySelectorAll('.workspace-menu-toggle').forEach((button) => {
    button.addEventListener('click', () => {
        const sidebar = document.querySelector('.workspace-sidebar');
        const isOpen = sidebar.classList.toggle('is-open');
        button.setAttribute('aria-expanded', String(isOpen));
        document.body.classList.toggle('menu-open', isOpen);
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenus();
});

document.querySelectorAll('.copy-invite-link').forEach((button) => {
    button.addEventListener('click', async () => {
        const input = document.getElementById(button.dataset.copyTarget);
        try {
            await navigator.clipboard.writeText(input.value);
            button.textContent = 'Copied';
        } catch {
            input.select();
            document.execCommand('copy');
            button.textContent = 'Copied';
        }
    });
});

document.querySelectorAll('[data-testimonial-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-testimonial-track]');
    const slides = [...track.children];
    const dots = [...carousel.querySelectorAll('[data-testimonial-dot]')];
    const status = carousel.querySelector('[data-testimonial-status]');
    let activeIndex = 0;

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${activeIndex * 100}%)`;
        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;
            slide.setAttribute('aria-hidden', String(!isActive));
            slide.inert = !isActive;
        });
        dots.forEach((dot, dotIndex) => {
            dot.setAttribute('aria-current', String(dotIndex === activeIndex));
        });
        status.textContent = `Perspective ${activeIndex + 1} of ${slides.length}`;
    };

    carousel.querySelector('[data-testimonial-prev]')?.addEventListener('click', () => showSlide(activeIndex - 1));
    carousel.querySelector('[data-testimonial-next]')?.addEventListener('click', () => showSlide(activeIndex + 1));
    dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.testimonialDot))));
    carousel.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            showSlide(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            showSlide(activeIndex + 1);
        }
    });

    showSlide(0);
});

document.querySelectorAll('[data-billing-switch]').forEach((billingSwitch) => {
    const buttons = [...billingSwitch.querySelectorAll('[data-billing-period]')];
    const cards = billingSwitch.closest('.pricing-section')?.querySelectorAll('[data-plan-card]') ?? [];

    const setPeriod = (period) => {
        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.billingPeriod === period));
        });
        cards.forEach((card) => {
            card.querySelectorAll('[data-price-value]').forEach((element) => {
                element.textContent = element.dataset[period];
            });
            card.querySelectorAll('[data-price-period]').forEach((element) => {
                element.textContent = element.dataset[period];
            });
            card.querySelectorAll('[data-price-detail]').forEach((element) => {
                element.textContent = element.dataset[`${period}Note`] ?? element.dataset[period];
            });
            card.querySelectorAll('[data-checkout-plan]').forEach((link) => {
                const checkoutUrl = new URL(link.href, window.location.origin);
                checkoutUrl.searchParams.set('billing', period);
                link.href = checkoutUrl.toString();
            });
        });
    };

    buttons.forEach((button) => button.addEventListener('click', () => setPeriod(button.dataset.billingPeriod)));
});

document.querySelectorAll('[data-sandbox-checkout]').forEach((form) => {
    const numberInput = form.querySelector('[data-card-number]');
    const expiryInput = form.querySelector('[data-card-expiry]');
    const cvcInput = form.querySelector('[data-card-cvc]');

    const setError = (input, message) => {
        const error = form.querySelector(`[data-${input.dataset.cardError}]`);
        input.setCustomValidity(message);
        error.textContent = message;
        error.hidden = !message;
    };

    const luhnValid = (value) => {
        const digits = value.replace(/\D/g, '');
        if (digits.length < 12 || digits.length > 19) return false;
        let sum = 0;
        let doubleDigit = false;
        for (let index = digits.length - 1; index >= 0; index -= 1) {
            let digit = Number(digits[index]);
            if (doubleDigit) {
                digit *= 2;
                if (digit > 9) digit -= 9;
            }
            sum += digit;
            doubleDigit = !doubleDigit;
        }
        return sum % 10 === 0;
    };

    numberInput.dataset.cardError = 'card-number-error';
    expiryInput.dataset.cardError = 'card-expiry-error';
    cvcInput.dataset.cardError = 'card-cvc-error';

    numberInput.addEventListener('input', () => {
        const digits = numberInput.value.replace(/\D/g, '').slice(0, 19);
        numberInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
        setError(numberInput, '');
    });
    expiryInput.addEventListener('input', () => {
        const digits = expiryInput.value.replace(/\D/g, '').slice(0, 4);
        expiryInput.value = digits.length > 2 ? `${digits.slice(0, 2)} / ${digits.slice(2)}` : digits;
        setError(expiryInput, '');
    });
    cvcInput.addEventListener('input', () => {
        cvcInput.value = cvcInput.value.replace(/\D/g, '').slice(0, 4);
        setError(cvcInput, '');
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const digits = numberInput.value.replace(/\D/g, '');
        const expiry = expiryInput.value.match(/^(0[1-9]|1[0-2])\s*\/\s*(\d{2})$/);
        let valid = true;

        setError(numberInput, luhnValid(digits) ? '' : 'Enter a card number that passes the Luhn check.');
        const month = expiry ? Number(expiry[1]) : 0;
        const year = expiry ? 2000 + Number(expiry[2]) : 0;
        const today = new Date();
        const isCurrentOrFuture = expiry && (year > today.getFullYear() || (year === today.getFullYear() && month >= today.getMonth() + 1));
        setError(expiryInput, isCurrentOrFuture ? '' : 'Enter a valid, current expiry date (MM / YY).');
        setError(cvcInput, /^\d{3,4}$/.test(cvcInput.value) ? '' : 'Enter a 3 or 4 digit security code.');

        if (!luhnValid(digits) || !isCurrentOrFuture || !/^\d{3,4}$/.test(cvcInput.value)) valid = false;
        if (!form.reportValidity()) valid = false;
        if (!valid) return;

        // Card values are deliberately unnamed, never posted, and cleared before submitting.
        numberInput.value = '';
        expiryInput.value = '';
        cvcInput.value = '';
        HTMLFormElement.prototype.submit.call(form);
    });
});

document.querySelectorAll('[data-workspace-assistant]').forEach((assistant) => {
    const toggle = assistant.querySelector('[data-assistant-toggle]');
    const panel = assistant.querySelector('[data-assistant-panel]');
    const close = assistant.querySelector('[data-assistant-close]');
    const clear = assistant.querySelector('[data-assistant-clear]');
    const form = assistant.querySelector('[data-assistant-form]');
    const input = form.querySelector('[name="message"]');
    const send = assistant.querySelector('[data-assistant-send]');
    const messages = assistant.querySelector('[data-assistant-messages]');
    const status = assistant.querySelector('[data-assistant-status]');
    const prompts = assistant.querySelector('[data-assistant-prompts]');
    const conversation = [];

    const addMessage = (role, content, sources = []) => {
        const message = document.createElement('div');
        message.className = `assistant-message ${role === 'user' ? 'assistant-message-user' : 'assistant-message-answer'}`;
        message.textContent = content;

        if (sources.length) {
            const sourceList = document.createElement('div');
            sourceList.className = 'assistant-source-list';
            sources.forEach((source) => {
                const link = document.createElement('a');
                link.textContent = source.label;
                const url = new URL(source.url, window.location.origin);
                if (url.origin !== window.location.origin) return;
                link.href = url.toString();
                sourceList.append(link);
            });
            if (sourceList.childElementCount) message.append(sourceList);
        }

        messages.append(message);
        messages.scrollTop = messages.scrollHeight;
        return message;
    };

    const setOpen = (isOpen) => {
        panel.hidden = !isOpen;
        toggle.setAttribute('aria-expanded', String(isOpen));
        if (isOpen) input.focus();
    };

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    close.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) setOpen(false);
    });

    clear.addEventListener('click', () => {
        conversation.length = 0;
        messages.replaceChildren();
        addMessage('assistant', 'Ask about a contract, review, obligation, renewal, or notice date. I’ll link to the workspace records I use.');
        input.value = '';
        status.textContent = '';
        prompts.hidden = false;
    });

    prompts.querySelectorAll('[data-assistant-prompt]').forEach((button) => {
        button.addEventListener('click', () => {
            input.value = button.dataset.assistantPrompt;
            form.requestSubmit();
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const question = input.value.trim();
        if (!question || send.disabled) return;

        addMessage('user', question);
        conversation.push({ role: 'user', content: question });
        prompts.hidden = true;
        input.value = '';
        send.disabled = true;
        status.textContent = 'Checking your workspace records…';

        try {
            const response = await fetch('/workspace/assistant/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ message: question, history: conversation.slice(0, -1).slice(-8) }),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message ?? 'The assistant is temporarily unavailable.');

            addMessage('assistant', result.answer, result.sources ?? []);
            conversation.push({ role: 'assistant', content: result.answer });
            if (conversation.length > 8) conversation.splice(0, conversation.length - 8);
            status.textContent = '';
        } catch (error) {
            addMessage('assistant', error.message || 'The assistant is temporarily unavailable. Please try again shortly.');
            status.textContent = 'Your workspace records were not changed.';
        } finally {
            send.disabled = false;
            input.focus();
        }
    });
});

document.querySelectorAll('[data-site-assistant]').forEach((assistant) => {
    const toggle = assistant.querySelector('[data-site-assistant-toggle]');
    const panel = assistant.querySelector('[data-site-assistant-panel]');
    const close = assistant.querySelector('[data-site-assistant-close]');
    const form = assistant.querySelector('[data-site-assistant-form]');
    const input = form.querySelector('[name="message"]');
    const send = assistant.querySelector('[data-site-assistant-send]');
    const messages = assistant.querySelector('[data-site-assistant-messages]');
    const status = assistant.querySelector('[data-site-assistant-status]');
    const prompts = assistant.querySelector('[data-site-assistant-prompts]');

    const addMessage = (role, content) => {
        const message = document.createElement('div');
        message.className = `assistant-message ${role === 'user' ? 'assistant-message-user' : 'assistant-message-answer'}`;
        message.textContent = content;
        messages.append(message);
        messages.scrollTop = messages.scrollHeight;
    };

    const setOpen = (isOpen) => {
        panel.hidden = !isOpen;
        toggle.setAttribute('aria-expanded', String(isOpen));
        if (isOpen) input.focus();
    };

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    close.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) setOpen(false);
    });

    prompts.querySelectorAll('[data-site-assistant-prompt]').forEach((button) => {
        button.addEventListener('click', () => {
            input.value = button.dataset.siteAssistantPrompt;
            form.requestSubmit();
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const question = input.value.trim();
        if (!question || send.disabled) return;

        addMessage('user', question);
        prompts.hidden = true;
        input.value = '';
        send.disabled = true;
        status.textContent = 'Checking published Deyvoras information…';

        try {
            const response = await fetch('/assistant/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ message: question }),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message ?? 'The site assistant is temporarily unavailable.');

            addMessage('assistant', result.answer);
            status.textContent = '';
        } catch (error) {
            addMessage('assistant', error.message || 'The site assistant is temporarily unavailable. Please use the Contact page.');
            status.textContent = '';
        } finally {
            send.disabled = false;
            input.focus();
        }
    });
});
