<section class="workspace-assistant" data-workspace-assistant aria-label="Ask Deyvoras assistant">
    <button class="assistant-launcher" type="button" data-assistant-toggle aria-expanded="false" aria-controls="assistant-panel"><span aria-hidden="true">✳</span> Ask Deyvoras</button>
    <div class="assistant-panel" id="assistant-panel" data-assistant-panel hidden>
        <header class="assistant-header"><div><span class="eyebrow">WORKSPACE ASSISTANT</span><h2>Ask Deyvoras</h2></div><div class="assistant-header-actions"><button type="button" data-assistant-clear>Clear</button><button type="button" data-assistant-close aria-label="Close assistant">×</button></div></header>
        <p class="assistant-privacy">Read-only answers use matching contract details, saved summaries, clauses, and obligations. Your question and those matching details are sent to Groq. Deyvoras does not save this chat. Check important information against the signed agreement.</p>
        <div class="assistant-messages" data-assistant-messages aria-live="polite" aria-relevant="additions text"><div class="assistant-message assistant-message-answer">Ask about a contract, review, obligation, renewal, or notice date. I’ll link to the workspace records I use.</div></div>
        <div class="assistant-prompts" data-assistant-prompts>
            <button type="button" data-assistant-prompt="Which obligations are overdue?">Overdue obligations</button>
            <button type="button" data-assistant-prompt="What renewals need attention this month?">Renewals this month</button>
            <button type="button" data-assistant-prompt="Show me contracts awaiting review.">Awaiting review</button>
        </div>
        <form class="assistant-form" data-assistant-form>
            <label class="sr-only" for="assistant-question">Ask about your workspace</label>
            <textarea id="assistant-question" name="message" rows="2" maxlength="2000" placeholder="Ask about your workspace…" required></textarea>
            <button class="button" type="submit" data-assistant-send>Send <span aria-hidden="true">↑</span></button>
        </form>
        <div class="assistant-status" data-assistant-status role="status"></div>
    </div>
</section>
