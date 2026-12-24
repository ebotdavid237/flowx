(function () {
    const storageKey = 'flowx-theme';
    const buttonId = 'flowx-theme-toggle';

    const style = document.createElement('style');
    style.textContent = `
        html[data-theme="dark"] body {
            background: linear-gradient(180deg, #020817 0%, #111827 100%) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] nav {
            background: rgba(15, 23, 42, 0.94) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        }
        html[data-theme="dark"] h1,
        html[data-theme="dark"] h2,
        html[data-theme="dark"] h3,
        html[data-theme="dark"] p,
        html[data-theme="dark"] label,
        html[data-theme="dark"] .logo,
        html[data-theme="dark"] .nav-link,
        html[data-theme="dark"] .panel,
        html[data-theme="dark"] .summary-card,
        html[data-theme="dark"] .quick-link {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .panel,
        html[data-theme="dark"] .summary-card,
        html[data-theme="dark"] .quick-link,
        html[data-theme="dark"] .btn-secondary {
            background: #111827 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] .page,
        html[data-theme="dark"] .container,
        html[data-theme="dark"] .transfer-card,
        html[data-theme="dark"] .support-box,
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .bundle-card,
        html[data-theme="dark"] .success-card,
        html[data-theme="dark"] .dashboard-header,
        html[data-theme="dark"] .panel:not(.balance-panel) {
            background: #111827 !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] .summary-card,
        html[data-theme="dark"] .transaction-item,
        html[data-theme="dark"] .quick-link,
        html[data-theme="dark"] .history-item,
        html[data-theme="dark"] .details,
        html[data-theme="dark"] .status-card {
            background: #0b1220 !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] .greeting p,
        html[data-theme="dark"] .summary-card .small,
        html[data-theme="dark"] .transaction-meta span,
        html[data-theme="dark"] .quick-link span,
        html[data-theme="dark"] .subtitle,
        html[data-theme="dark"] .field-hint,
        html[data-theme="dark"] .content small,
        html[data-theme="dark"] .content p {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .balance-panel,
        html[data-theme="dark"] .balance-panel * {
            color: #ffffff !important;
        }
        html[data-theme="dark"] input:not([type="checkbox"]):not([type="radio"]),
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea {
            background: #0b1220 !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
        }
        html[data-theme="dark"] footer {
            background: #0b1220 !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #errorModal > div,
        html[data-theme="dark"] #purchaseModal > div {
            background: #111827 !important;
            color: #e2e8f0 !important;
        }
        button:not(.flowx-theme-toggle):not(.flowx-back-button),
        .btn, .btn-primary, .btn-secondary, .home-link, nav a,
        .submit-btn, .buy-btn, .home-btn, .submit-button {
            appearance: none;
            border-radius: 14px !important;
            min-height: 46px;
            padding: 12px 18px;
            font: 700 0.9rem Poppins, sans-serif;
            letter-spacing: 0.01em;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }
        button:not(.flowx-theme-toggle):not(.flowx-back-button):hover,
        .btn:hover, .btn-primary:hover, .btn-secondary:hover, .home-link:hover,
        nav a:hover, .submit-btn:hover, .buy-btn:hover, .home-btn:hover, .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.18);
        }
        input:not([type="checkbox"]):not([type="radio"]), select, textarea {
            appearance: none;
            width: 100%;
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 14px !important;
            background: #ffffff;
            color: #0f172a;
            padding: 12px 14px;
            font: 500 0.95rem Poppins, sans-serif;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        input:not([type="checkbox"]):not([type="radio"]):focus, select:focus, textarea:focus {
            outline: none;
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.14) !important;
        }
        html[data-theme="dark"] input:not([type="checkbox"]):not([type="radio"]),
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea {
            background: #0b1220 !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.35) !important;
        }
        html[data-theme="dark"] input:not([type="checkbox"]):not([type="radio"]):focus,
        html[data-theme="dark"] select:focus,
        html[data-theme="dark"] textarea:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.18) !important;
        }
        .page, .transfer-card, .support-box, .card, .bundle-card,
        .success-card, .hero-card, .service-card, .feature, .panel, .dashboard-header {
            border: 1px solid rgba(148, 163, 184, 0.2);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
        }
        html[data-theme="dark"] .page, html[data-theme="dark"] .transfer-card,
        html[data-theme="dark"] .support-box, html[data-theme="dark"] .card,
        html[data-theme="dark"] .bundle-card, html[data-theme="dark"] .success-card,
        html[data-theme="dark"] .hero-card, html[data-theme="dark"] .service-card,
        html[data-theme="dark"] .feature, html[data-theme="dark"] .panel,
        html[data-theme="dark"] .dashboard-header {
            border-color: rgba(148, 163, 184, 0.22) !important;
            box-shadow: 0 18px 38px rgba(2, 6, 23, 0.42) !important;
        }
        .flowx-theme-toggle {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 9999;
            border: 0;
            border-radius: 999px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            cursor: pointer;
            font: 600 14px Poppins, sans-serif;
            box-shadow: 0 12px 28px rgba(14, 165, 233, 0.35);
        }
        .flowx-back-button {
            position: fixed;
            left: 24px;
            bottom: 24px;
            z-index: 9999;
            border: 1px solid rgba(125, 211, 252, 0.35);
            border-radius: 999px;
            padding: 12px 16px;
            background: #111827;
            color: #e2e8f0;
            cursor: pointer;
            font: 600 14px Poppins, sans-serif;
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.45);
        }
        .flowx-theme-toggle,
        .flowx-back-button {
            max-width: calc(50vw - 24px);
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
        @media (max-width: 600px) {
            .flowx-theme-toggle { right: 16px; bottom: 16px; padding: 10px 12px; font-size: 12px; }
            .flowx-back-button { left: 16px; bottom: 16px; padding: 10px 12px; font-size: 12px; }
        }
    `;
    document.head.appendChild(style);

    function applyTheme(theme) {
        const dark = theme === 'dark';
        document.documentElement.dataset.theme = theme;
        const button = document.getElementById(buttonId);
        if (button) {
            button.textContent = dark ? 'Light mode' : 'Dark mode';
            button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
        }
    }

    const savedTheme = localStorage.getItem(storageKey);
    const initialTheme = savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    const button = document.createElement('button');
    button.id = buttonId;
    button.type = 'button';
    button.className = 'flowx-theme-toggle';
    button.addEventListener('click', function () {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem(storageKey, nextTheme);
        applyTheme(nextTheme);
    });
    document.body.appendChild(button);
    const backButton = document.createElement('button');
    backButton.id = 'flowx-back-button';
    backButton.type = 'button';
    backButton.className = 'flowx-back-button';
    backButton.textContent = '\u2190 Back';
    backButton.setAttribute('aria-label', 'Go back to the previous page');
    backButton.addEventListener('click', function () {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = 'main.html';
        }
    });
    document.body.appendChild(backButton);
    applyTheme(initialTheme);
})();
