<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $config->get('ui.title') ?? config('app.name') . ' - API Docs' }}</title>
    <style>
        .header-controls-group {
            position: fixed;
            top: 10px;
            right: 12px;
            z-index: 99999;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 4px 10px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 11px;
            font-weight: 600;
            border-radius: 14px;
            cursor: pointer;
            border: 1px solid rgba(125, 125, 125, 0.25);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            color: #1a1a1a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease-in-out;
            user-select: none;
        }
        [data-theme="dark"] .action-btn {
            background: rgba(30, 30, 35, 0.88);
            color: #f0f0f0;
            border-color: rgba(255, 255, 255, 0.18);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }
        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.16);
        }

        /* SVG Theme Toggle Button in Sidebar Header */
        .sidebar-theme-svg-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            margin-left: auto;
            margin-right: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: inherit;
            opacity: 0.85;
            transition: opacity 0.2s, transform 0.2s;
            padding: 6px;
            border-radius: 50%;
            vertical-align: middle;
        }
        .sidebar-theme-svg-btn:hover {
            opacity: 1;
            transform: scale(1.15);
            background: rgba(125, 125, 125, 0.15);
        }

        /* Modal Overlay & Card */
        .scramble-modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 100000;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .scramble-modal-overlay.active {
            display: flex;
        }
        .scramble-modal-card {
            width: 90%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1a1a1a;
            border: 1px solid rgba(0,0,0,0.1);
        }
        [data-theme="dark"] .scramble-modal-card {
            background: #1e1e24;
            color: #f0f0f0;
            border-color: rgba(255,255,255,0.15);
        }
        .scramble-modal-title {
            margin: 0 0 16px 0;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .scramble-modal-close {
            background: none; border: none; font-size: 20px; cursor: pointer; color: inherit; opacity: 0.7;
        }
        .scramble-modal-close:hover { opacity: 1; }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            font-size: 13px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #fafafa;
            color: inherit;
            box-sizing: border-box;
        }
        [data-theme="dark"] .form-group input {
            background: #2a2a32;
            border-color: #444;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-primary {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary:hover { background: #2563eb; }

        /* Target strictly ONLY powered-by links without affecting sidebar */
        a[href*="scalar.com"] {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
    </style>
</head>
<body>

<div class="header-controls-group">
    <button id="open-credentials-modal" class="action-btn" title="Set Request Credentials & User-Agent">
        <span>API Credentials</span>
    </button>
</div>

<!-- Modal Dialog -->
<div id="credentials-modal" class="scramble-modal-overlay">
    <div class="scramble-modal-card">
        <div class="scramble-modal-title">
            <span>Request Configuration</span>
            <button id="close-credentials-modal" class="scramble-modal-close">&times;</button>
        </div>
        <div class="form-group">
            <label for="scramble-token-input">Bearer Auth Token</label>
            <input type="text" id="scramble-token-input" placeholder="e.g. 1|laravel_sanctum_token or JWT...">
        </div>
        <div class="form-group">
            <label for="scramble-ua-input">Custom User-Agent</label>
            <input type="text" id="scramble-ua-input" placeholder="e.g. TravelyApp/1.0.0 (iOS)">
        </div>
        <div class="modal-actions">
            <button id="save-credentials" class="btn-primary">Save Headers</button>
        </div>
    </div>
</div>

<div id="app"></div>
<script src="{{ $config->renderer()->get('cdn', 'https://cdn.jsdelivr.net/npm/@scalar/api-reference') }}"></script>

<script>
    const STORAGE_KEY = 'scramble_theme';
    const appTitle = @json($config->get('ui.title') ?? config('app.name'));
    const getStoredTheme = () => localStorage.getItem(STORAGE_KEY) || "{{ $config->renderer()->get('theme', 'dark') }}";

    const CSRF_TOKEN_COOKIE_KEY = "XSRF-TOKEN";
    const CSRF_TOKEN_HEADER_KEY = "X-XSRF-TOKEN";
    const getCookieValue = (key) => {
        const cookie = document.cookie.split(';').find((c) => c.trim().startsWith(key));
        return cookie?.split("=")[1];
    };

    const initialTheme = getStoredTheme();
    document.documentElement.setAttribute('data-theme', initialTheme === 'dark' ? 'dark' : 'light');

    const sunSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`;
    const moonSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;

    function updateAllSvgIcons() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        document.querySelectorAll('.sidebar-theme-svg-btn').forEach(btn => {
            btn.innerHTML = isDark ? sunSvg : moonSvg;
        });
    }

    function injectTitleSvgIcon() {
        const nodes = Array.from(document.querySelectorAll('*'));
        for (const node of nodes) {
            if (node.children.length === 0 && node.textContent.trim() === appTitle) {
                const container = node.parentElement;
                if (container && !container.querySelector('.sidebar-theme-svg-btn')) {
                    container.style.display = 'flex';
                    container.style.alignItems = 'center';
                    container.style.justifyContent = 'space-between';
                    container.style.width = '100%';
                    container.style.boxSizing = 'border-box';
                    container.style.paddingRight = '16px';

                    const btn = document.createElement('button');
                    btn.className = 'sidebar-theme-svg-btn';
                    btn.title = 'Toggle Dark/Light Theme';
                    btn.setAttribute('aria-label', 'Toggle Theme');
                    btn.innerHTML = document.documentElement.getAttribute('data-theme') === 'dark' ? sunSvg : moonSvg;

                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const current = document.documentElement.getAttribute('data-theme');
                        const nextTheme = current === 'dark' ? 'light' : 'dark';
                        localStorage.setItem(STORAGE_KEY, nextTheme);
                        document.documentElement.setAttribute('data-theme', nextTheme);
                        updateAllSvgIcons();
                        if (apiRef && typeof apiRef.setDarkMode === 'function') {
                            apiRef.setDarkMode(nextTheme === 'dark');
                        } else {
                            window.location.reload();
                        }
                    });

                    container.appendChild(btn);
                }
            }
        }
    }

    function injectUserAgentInputInTryIt() {
        const nodes = Array.from(document.querySelectorAll('button, div, span'));
        for (const node of nodes) {
            if ((node.textContent.trim() === 'Send API Request' || node.textContent.trim() === 'Send Request' || node.textContent.trim() === 'Test Request') && node.children.length === 0) {
                const container = node.closest('div');
                if (container && !container.querySelector('.tryit-headers-wrapper')) {
                    container.style.display = 'flex';
                    container.style.flexDirection = 'column';
                    container.style.alignItems = 'flex-end';
                    container.style.width = '100%';
                    container.style.gap = '8px';

                    const wrapper = document.createElement('div');
                    wrapper.className = 'tryit-headers-wrapper';
                    wrapper.style.cssText = 'width: 100%; font-family: system-ui, sans-serif; display: flex; flex-direction: column; gap: 8px; margin-bottom: 4px;';
                    wrapper.innerHTML = `
                        <div>
                            <label style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; margin-bottom: 4px; display: block;">User-Agent</label>
                            <input type="text" class="tryit-ua-input" placeholder="e.g. TravelyApp/1.0.0 (iOS)" style="width: 100%; padding: 8px 12px; border-radius: 6px; font-size: 12px; border: 1px solid rgba(125, 125, 125, 0.3); background: rgba(0,0,0,0.06); color: inherit; box-sizing: border-box; font-family: inherit;" />
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; margin-bottom: 4px; display: block;">Authorization Token</label>
                            <input type="text" class="tryit-token-input" placeholder="e.g. 1|laravel_sanctum_token or JWT..." style="width: 100%; padding: 8px 12px; border-radius: 6px; font-size: 12px; border: 1px solid rgba(125, 125, 125, 0.3); background: rgba(0,0,0,0.06); color: inherit; box-sizing: border-box; font-family: inherit;" />
                        </div>
                    `;

                    const uaInput = wrapper.querySelector('.tryit-ua-input');
                    uaInput.value = localStorage.getItem('scramble_user_agent') || '';
                    uaInput.addEventListener('input', (e) => {
                        localStorage.setItem('scramble_user_agent', e.target.value.trim());
                    });

                    const tokenInput = wrapper.querySelector('.tryit-token-input');
                    tokenInput.value = localStorage.getItem('scramble_auth_token') || '';
                    tokenInput.addEventListener('input', (e) => {
                        localStorage.setItem('scramble_auth_token', e.target.value.trim());
                    });

                    container.insertBefore(wrapper, node);

                    node.style.width = 'auto';
                    node.style.alignSelf = 'flex-end';
                    node.style.padding = '8px 16px';
                    node.style.fontSize = '12px';
                    node.style.fontWeight = '600';
                    node.style.borderRadius = '6px';
                }
            }
        }
    }

    setInterval(() => {
        injectTitleSvgIcon();
        injectUserAgentInputInTryIt();
    }, 400);

    const apiRef = Scalar.createApiReference('#app', {
        content: @json($spec),
        darkMode: initialTheme === 'dark',
        hidePoweredBy: true,
        ...@json($config->renderer()->all(except: ['cdn', 'credentials'])),
        onBeforeRequest: ({ requestBuilder }) => {
            const csrf = getCookieValue(CSRF_TOKEN_COOKIE_KEY);
            if (csrf) {
                requestBuilder.headers.set(CSRF_TOKEN_HEADER_KEY, decodeURIComponent(csrf));
            }
            const authToken = localStorage.getItem('scramble_auth_token');
            if (authToken && authToken.trim() !== '') {
                const formattedToken = authToken.trim().toLowerCase().startsWith('bearer ')
                    ? authToken.trim()
                    : `Bearer ${authToken.trim()}`;
                requestBuilder.headers.set('Authorization', formattedToken);
            }
            const userAgent = localStorage.getItem('scramble_user_agent');
            if (userAgent && userAgent.trim() !== '') {
                requestBuilder.headers.set('X-User-Agent', userAgent.trim());
                try {
                    requestBuilder.headers.set('User-Agent', userAgent.trim());
                } catch (e) {}
            }
        },
        customFetch: (input, init) => {
            return window.fetch(input, { ...init, credentials: @json($config->renderer()->get('credentials', 'include')) })
        }
    });

    // Modal Control
    const modal = document.getElementById('credentials-modal');
    const openBtn = document.getElementById('open-credentials-modal');
    const closeBtn = document.getElementById('close-credentials-modal');
    const saveBtn = document.getElementById('save-credentials');
    const tokenInput = document.getElementById('scramble-token-input');
    const userAgentInput = document.getElementById('scramble-ua-input');

    openBtn?.addEventListener('click', () => {
        tokenInput.value = localStorage.getItem('scramble_auth_token') || '';
        userAgentInput.value = localStorage.getItem('scramble_user_agent') || '';
        modal.classList.add('active');
    });

    closeBtn?.addEventListener('click', () => modal.classList.remove('active'));

    saveBtn?.addEventListener('click', () => {
        localStorage.setItem('scramble_auth_token', tokenInput.value.trim());
        localStorage.setItem('scramble_user_agent', userAgentInput.value.trim());
        modal.classList.remove('active');
    });
</script>
</body>
</html>
