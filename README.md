# Deyvoras

Deyvoras is a Laravel contract intelligence workspace for organizing agreements, recording key terms, and tracking reviews and obligations. The interface follows the device color preference: light devices get a white canvas with black text, and dark devices get the inverse.

## Local setup

Requires PHP 8.3+, Composer, Node.js 20.19+ (or 22.12+), and the PHP SQLite extension.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
php artisan serve
```

Create a workspace through **Create workspace**. Owners can invite teammates with single-use links that expire after seven days. Legal reviewers and contract managers can add contracts, privately upload source files, record clause details, mark clause records as checked against the source, and track obligations. Read-only members can view records. Contract records are scoped to their organization. Source documents retain version history and use Laravel's private local disk by default.

The first release stores user-reviewed contract information. It does not extract terms automatically, provide legal advice, determine legal validity, or integrate external legal systems. Entered clause details and summaries should be verified against the source agreement.

## Workspace dashboard and Groq assistant

The workspace dashboard prioritizes overdue or next-week obligations, agreements awaiting review, and renewal notice dates. It also shows obligations assigned to the signed-in user, a selectable 30/60/90-day renewal view, expiry and calculated notice dates, and recent workspace activity. Notice dates are calculated from the recorded expiry date and notice period; confirm them against the executed agreement.

The optional read-only “Ask Deyvoras” assistant is available throughout the signed-in workspace when `GROQ_ASSISTANT_ENABLED=true` and `GROQ_API_KEY` is configured. The default model is `openai/gpt-oss-20b`; set `GROQ_MODEL` to override it with another supported production model. It sends the question and matching structured records (contract details, saved summaries, clause records, and obligations) to Groq’s Chat Completions API. It does not send uploaded source files, change workspace data, or save conversation history in the application database. The UI discloses this data transfer and links answers to the records used. Groq’s inference data is not retained by default, although its documentation notes that reliability or abuse investigations can temporarily include inputs and outputs for up to 30 days; configure Zero Data Retention in Groq Data Controls if required by your policy. Do not enable the assistant until the organization has approved this processing and updated its privacy notice as needed.

The public marketing-site assistant is separate from workspace chat. Enable it with `GROQ_SITE_ASSISTANT_ENABLED=true` and `GROQ_API_KEY`; it defaults to the same configurable production model. If the site-specific flag is omitted, it follows `GROQ_ASSISTANT_ENABLED`. The public assistant can only answer from curated published product facts, sends only the current visitor question and that public context to Groq, does not access workspace records, and does not persist conversation history. It is limited to five requests per minute per visitor IP. The widget tells visitors not to share confidential contract or account details. Review the provider’s data controls and the site privacy notice before enabling either assistant.

## Product landing page

The landing page introduces Deyvoras, its agreement workflow, product features, illustrative team perspectives, current and proposed pricing, and frequently asked questions. Testimonials are clearly identified as illustrative until verified customer quotes are available. The current workspace is free; Team and Business are proposed plans.

The Team and Business links open a clearly labeled sandbox checkout. It accepts customer details and card fields, validates card number, expiry, and security code in the browser, and then shows a confirmation. Card fields have no form names, are cleared before submission, and are never sent to the server. No charge or subscription is created, and no payment processor is connected. Only use non-real card data in this flow.

The `/product` page separates features available in the current release from undated product direction and possible future NVIDIA SDK exploration. No NVIDIA SDK or model is integrated into the current application.

Google sign-in is available on the login and registration pages. Configure `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI` in the production environment or `APP_ENV_EXTRA`; register the exact callback URL (`https://your-domain/auth/google/callback`) in the Google OAuth client. The first Google sign-in creates an owner account and private workspace; a verified Google email matching an existing account signs in to that account.

The `/contact` form sends enquiries to `support@deyvoras.com` from `no-reply@deyvoras.com`, with the visitor’s address set as Reply-To. It is throttled, includes a honeypot, and uses Cloudflare Turnstile with server-side Siteverify validation when configured. Add `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY` to production environment configuration; use keys restricted to the deployed hostname. Production form submissions are blocked until both keys are set. For production email delivery, configure an SMTP mailer (`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_SCHEME`) through the production environment or `APP_ENV_EXTRA`; the local example uses Laravel’s log mailer.

Compiled Blade views under `storage/framework/views` are runtime cache files. They are ignored by Git and can be regenerated with `php artisan view:cache`.

## cPanel deployment

Deployment and rollback use the reusable Laravel workflows from [`A1-CM/.github`](https://github.com/A1-CM/.github), pinned to `v1.0.9`. Automatic deployment runs from `main` when Laravel application files change. The manual **Deploy Deyvoras to cPanel** action is also available.

Configure these GitHub Actions repository or organization variables:

- `APP_URL`: the HTTPS origin, such as `https://deyvoras.com`
- `CPANEL_HOST`, `CPANEL_USERNAME`, and `CPANEL_HOME`
- `CPANEL_DOMAIN` if document-root lookup should use a specific hosted domain
- `CPANEL_PUBLIC_DIR` if the public directory should not be selected automatically
- `PHP_VERSION` if cPanel PHP differs from 8.3
- `CPANEL_HEALTH_PATH` if the health check should use a path other than `/up`

Configure these Actions secrets:

- `CPANEL_API_TOKEN`: cPanel API token with the permissions needed by the deployer
- `MAIL_HOST`: mail server hostname used by the production Laravel app
- `APP_ENV_EXTRA`: optional newline-separated production environment entries

The caller uses `secrets: inherit`, so organization secrets must be available to this repository. The shared workflow installs dependencies, runs tests, builds Vite assets, prepares production Composer dependencies, provisions/updates the cPanel app database, deploys a release, runs migrations, and checks the configured health path. Database migrations are forward-only; back up the database before schema changes. Confirm the domain's document root in cPanel before the first live deployment.
