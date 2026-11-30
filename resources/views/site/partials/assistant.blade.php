<section class="site-assistant" data-site-assistant aria-label="Deyvoras website assistant">
    <button class="assistant-launcher" type="button" data-site-assistant-toggle aria-expanded="false" aria-controls="site-assistant-panel"><span aria-hidden="true">✳</span> Ask Deyvoras</button>
    <div class="assistant-panel" id="site-assistant-panel" data-site-assistant-panel hidden>
        <header class="assistant-header"><div><span class="eyebrow">SITE GUIDE</span><h2>Ask Deyvoras</h2></div><button class="assistant-close" type="button" data-site-assistant-close aria-label="Close assistant">×</button></header>
        <p class="assistant-privacy">I answer from public information on this site. Your question is sent to Groq; Deyvoras does not store this chat, and Groq may temporarily process inputs under its data controls. Please don’t include confidential contract or account details.</p>
        <div class="assistant-messages" data-site-assistant-messages aria-live="polite" aria-relevant="additions text"><div class="assistant-message assistant-message-answer">Ask about Deyvoras, how the workspace works, or what is currently available.</div></div>
        <div class="assistant-prompts" data-site-assistant-prompts>
            <button type="button" data-site-assistant-prompt="What can Deyvoras help my team do?">What it helps with</button>
            <button type="button" data-site-assistant-prompt="Is there a free plan?">Plans and pricing</button>
            <button type="button" data-site-assistant-prompt="Does Deyvoras give legal advice or automatically read contracts?">What it does not do</button>
        </div>
        <form class="assistant-form" data-site-assistant-form>
            <label class="sr-only" for="site-assistant-question">Ask about Deyvoras</label>
            <textarea id="site-assistant-question" name="message" rows="2" maxlength="1200" placeholder="Ask about Deyvoras…" required></textarea>
            <button class="button" type="submit" data-site-assistant-send>Send <span aria-hidden="true">↑</span></button>
        </form>
        <div class="assistant-status" data-site-assistant-status role="status"></div>
    </div>
</section>
