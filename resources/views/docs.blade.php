<!doctype html>
<html lang="en" data-theme="{{ $config->renderer()->get('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="color-scheme" content="{{ $config->renderer()->get('theme', 'light') }}">
    <title>{{ $config->get('ui.title') ?? config('app.name') . ' - API Docs' }}</title>

    <script src="https://unpkg.com/@stoplight/elements@8.4.2/web-components.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/@stoplight/elements@8.4.2/styles.min.css">

    <script>
        const originalFetch = window.fetch;

        // Intercept TryIt requests: add XSRF-TOKEN, Bearer Token, and User-Agent headers
        window.fetch = (url, options) => {
            const CSRF_TOKEN_COOKIE_KEY = "XSRF-TOKEN";
            const CSRF_TOKEN_HEADER_KEY = "X-XSRF-TOKEN";
            const getCookieValue = (key) => {
                const cookie = document.cookie.split(';').find((c) => c.trim().startsWith(key));
                return cookie?.split("=")[1];
            };

            const updateFetchHeaders = (headers, headerKey, headerValue) => {
                if (headers instanceof Headers) {
                    headers.set(headerKey, headerValue);
                } else if (Array.isArray(headers)) {
                    headers.push([headerKey, headerValue]);
                } else if (headers) {
                    headers[headerKey] = headerValue;
                }
            };

            const optionsCopy = options ? { ...options } : {};
            let headers = optionsCopy.headers;
            if (!headers) {
                headers = new Headers();
            } else if (!(headers instanceof Headers) && !Array.isArray(headers)) {
                headers = new Headers(headers);
            }

            // 1. CSRF Token
            const csrfToken = getCookieValue(CSRF_TOKEN_COOKIE_KEY);
            if (csrfToken) {
                updateFetchHeaders(headers, CSRF_TOKEN_HEADER_KEY, decodeURIComponent(csrfToken));
            }

            // 2. Custom Auth Token
            const authToken = localStorage.getItem('scramble_auth_token');
            if (authToken && authToken.trim() !== '') {
                const formattedToken = authToken.trim().toLowerCase().startsWith('bearer ')
                    ? authToken.trim()
                    : `Bearer ${authToken.trim()}`;
                updateFetchHeaders(headers, 'Authorization', formattedToken);
            }

            // 3. Custom User-Agent
            const userAgent = localStorage.getItem('scramble_user_agent') || (window.defaultUserAgent || '');
            if (userAgent && userAgent.trim() !== '') {
                updateFetchHeaders(headers, 'X-User-Agent', userAgent.trim());
                try {
                    updateFetchHeaders(headers, 'User-Agent', userAgent.trim());
                } catch (e) {}
            }

            optionsCopy.headers = headers;
            return originalFetch(url, optionsCopy);
        };
    </script>

    <style>
        html, body { margin:0; height:100%; }
        body { background-color: var(--color-canvas); }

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

        /* Target strictly ONLY the powered-by link without affecting sidebar layout */
        a[href*="stoplight.io"],
        a[href*="elements.stoplight"],
        .sl-powered-by {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        /* Stoplight code highlighting fixes */
        [data-theme="dark"] .token.property { color: rgb(128, 203, 196) !important; }
        [data-theme="dark"] .token.operator { color: rgb(255, 123, 114) !important; }
        [data-theme="dark"] .token.number { color: rgb(247, 140, 108) !important; }
        [data-theme="dark"] .token.string { color: rgb(165, 214, 255) !important; }
        [data-theme="dark"] .token.boolean { color: rgb(121, 192, 255) !important; }
        [data-theme="dark"] .token.punctuation { color: #dbdbdb !important; }
    </style>

    <script>
        (function() {
            const STORAGE_KEY = 'scramble_theme';
            const defaultTheme = "{{ $config->renderer()->get('theme', 'light') }}";
            const appName = @json($config->get('ui.title') ?? config('app.name'));
            const appTitle = appName;
            const defaultUserAgent = `${appName.replace(/\s+/g, '')} 1000 (iOS; 26.0; iPhone; iPhone17,2; US; AE5FF87C-FF6D-4EE5-B610-04CE1EA1BAF8; en; $RCAnonymousID:0c026fb744eb42c193dcd84c977dda76)`;
            window.defaultUserAgent = defaultUserAgent;

            function getStoredUserAgent() {
                return localStorage.getItem('scramble_user_agent') || defaultUserAgent;
            }

            function getStoredTheme() {
                return localStorage.getItem(STORAGE_KEY) || defaultTheme;
            }

            function applyTheme(theme) {
                let actualTheme = theme;
                if (theme === 'system') {
                    actualTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', actualTheme);
                const metaColorScheme = document.querySelector('meta[name="color-scheme"]');
                if (metaColorScheme) {
                    metaColorScheme.setAttribute('content', actualTheme);
                }
                updateAllSvgIcons();
            }

            const sunSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`;
            const moonSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;

            function updateAllSvgIcons() {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                document.querySelectorAll('.sidebar-theme-svg-btn').forEach(btn => {
                    btn.innerHTML = isDark ? sunSvg : moonSvg;
                });
            }

            function injectSidebarFooterButtons() {
                const docsEl = document.getElementById('docs');
                const root = docsEl?.shadowRoot || document;

                // 1. Inject Theme Toggle at Top Title / Sidebar Header
                const nodes = Array.from(root.querySelectorAll('*'));
                let titleCount = 0;
                for (const node of nodes) {
                    const text = node.textContent?.trim();
                    if (node.children.length === 0 && (text === appTitle || text === 'OVERVIEW' || node.classList.contains('sl-sidebar-item') || node.getAttribute('data-testid') === 'sidebar-title')) {
                        titleCount++;
                        if (titleCount === 1) {
                            const container = node.parentElement;
                            if (container && !container.querySelector('.sidebar-theme-svg-btn')) {
                                container.style.display = 'flex';
                                container.style.alignItems = 'center';
                                container.style.justifyContent = 'space-between';
                                container.style.width = '100%';
                                container.style.boxSizing = 'border-box';
                                container.style.paddingRight = '12px';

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
                                    applyTheme(nextTheme);
                                });

                                container.appendChild(btn);
                            }
                        }
                    }
                }

                // 2. Inject Logout Button at Fixed Bottom Left of Sidebar
                if (!document.getElementById('sidebar-fixed-logout-btn')) {
                    const logoutBtn = document.createElement('button');
                    logoutBtn.id = 'sidebar-fixed-logout-btn';
                    logoutBtn.style.cssText = 'position: fixed; bottom: 16px; left: 16px; z-index: 99999; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 6px 14px; font-family: system-ui, -apple-system, sans-serif; font-size: 12px; font-weight: 600; color: #ef4444; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 20px; backdrop-filter: blur(8px); cursor: pointer; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);';
                    logoutBtn.innerHTML = `
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    `;

                    logoutBtn.addEventListener('mouseenter', () => {
                        logoutBtn.style.background = 'rgba(239, 68, 68, 0.22)';
                        logoutBtn.style.transform = 'translateY(-1px)';
                    });
                    logoutBtn.addEventListener('mouseleave', () => {
                        logoutBtn.style.background = 'rgba(239, 68, 68, 0.12)';
                        logoutBtn.style.transform = 'none';
                    });

                    logoutBtn.addEventListener('click', () => {
                        localStorage.removeItem('scramble_auth_token');
                        localStorage.removeItem('scramble_user_agent');
                        window.location.reload();
                    });

                    document.body.appendChild(logoutBtn);
                }
            }

            function injectUserAgentInputInTryIt() {
                const docsEl = document.getElementById('docs');
                const root = docsEl?.shadowRoot || document;

                // Search for send request buttons and tryit container elements inside shadow root
                const allElements = Array.from(root.querySelectorAll('*'));
                for (const el of allElements) {
                    const text = el.textContent?.trim()?.toLowerCase();
                    if ((text === 'send api request' || text === 'send request' || text === 'send') && el.children.length === 0) {
                        const targetBtn = el.tagName === 'BUTTON' ? el : (el.closest('button') || el);
                        const container = targetBtn.parentElement;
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
                                    <input type="text" class="tryit-ua-input" placeholder="e.g. Travely/1.0 (iOS)" style="width: 100%; padding: 8px 12px; border-radius: 6px; font-size: 12px; border: 1px solid rgba(125, 125, 125, 0.3); background: rgba(0,0,0,0.06); color: inherit; box-sizing: border-box; font-family: inherit;" />
                                </div>
                                <div>
                                    <label style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; margin-bottom: 4px; display: block;">Authorization Token</label>
                                    <input type="text" class="tryit-token-input" placeholder="e.g. 1|laravel_sanctum_token or JWT..." style="width: 100%; padding: 8px 12px; border-radius: 6px; font-size: 12px; border: 1px solid rgba(125, 125, 125, 0.3); background: rgba(0,0,0,0.06); color: inherit; box-sizing: border-box; font-family: inherit;" />
                                </div>
                            `;

                            const uaInput = wrapper.querySelector('.tryit-ua-input');
                            uaInput.placeholder = window.defaultUserAgent || '';
                            uaInput.value = getStoredUserAgent();
                            uaInput.addEventListener('input', (e) => {
                                localStorage.setItem('scramble_user_agent', e.target.value.trim());
                            });

                            const tokenInput = wrapper.querySelector('.tryit-token-input');
                            tokenInput.value = localStorage.getItem('scramble_auth_token') || '';
                            tokenInput.addEventListener('input', (e) => {
                                localStorage.setItem('scramble_auth_token', e.target.value.trim());
                            });

                            container.insertBefore(wrapper, targetBtn);

                            targetBtn.style.width = 'auto';
                            targetBtn.style.alignSelf = 'flex-end';
                            targetBtn.style.padding = '8px 16px';
                            targetBtn.style.fontSize = '12px';
                            targetBtn.style.fontWeight = '600';
                            targetBtn.style.borderRadius = '6px';
                        }
                    }
                }
            }

            applyTheme(getStoredTheme());

            document.addEventListener('DOMContentLoaded', () => {
                applyTheme(getStoredTheme());
                setInterval(() => {
                    injectSidebarFooterButtons();
                    injectUserAgentInputInTryIt();
                }, 400);

                // Credentials Modal Toggle
                const modal = document.getElementById('credentials-modal');
                const openBtn = document.getElementById('open-credentials-modal');
                const closeBtn = document.getElementById('close-credentials-modal');
                const saveBtn = document.getElementById('save-credentials');
                const tokenInput = document.getElementById('scramble-token-input');
                const userAgentInput = document.getElementById('scramble-ua-input');

                openBtn?.addEventListener('click', () => {
                    tokenInput.value = localStorage.getItem('scramble_auth_token') || '';
                    userAgentInput.placeholder = window.defaultUserAgent || '';
                    userAgentInput.value = getStoredUserAgent();
                    modal.classList.add('active');
                });

                closeBtn?.addEventListener('click', () => modal.classList.remove('active'));

                saveBtn?.addEventListener('click', () => {
                    localStorage.setItem('scramble_auth_token', tokenInput.value.trim());
                    localStorage.setItem('scramble_user_agent', userAgentInput.value.trim());
                    modal.classList.remove('active');
                });
            });
        })();
    </script>
</head>
<body style="height: 100vh; overflow-y: hidden">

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

<elements-api
    id="docs"
    @foreach($config->renderer()->all(except: ['theme']) as $key => $value)
        @continue(! $value)
        {{ $key }}="{{ $value === true ? 'true' : ($value === false ? 'false' : $value) }}"
    @endforeach
/>
<script>
    (async () => {
        const docs = document.getElementById('docs');
        docs.apiDescriptionDocument = @json($spec);
    })();
</script>
</body>
</html>
