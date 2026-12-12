<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'RuangBerita'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                        colors: {
                            cream: '#fdfcf7',
                            sage: {
                                DEFAULT: '#6b9080',
                                dark: '#577769',
                                light: '#eaf1ee',
                            },
                        },
                    },
                },
            };
        </script>
        <style type="text/tailwindcss">
            @layer components {
                .article-prose {
                    @apply text-neutral-800 leading-relaxed space-y-4;
                }
                .article-prose h1 {
                    @apply text-2xl sm:text-3xl font-semibold text-[#182a23] mt-6 mb-3;
                }
                .article-prose h2 {
                    @apply text-xl sm:text-2xl font-semibold text-[#182a23] mt-6 mb-2;
                }
                .article-prose h3 {
                    @apply text-lg font-semibold text-[#182a23] mt-4 mb-2;
                }
                .article-prose p {
                    @apply text-[15px] sm:text-base leading-7;
                }
                .article-prose ul {
                    @apply list-disc pl-6 space-y-1.5;
                }
                .article-prose ol {
                    @apply list-decimal pl-6 space-y-1.5;
                }
                .article-prose blockquote {
                    @apply border-l-4 border-[#436a56] bg-white/70 px-5 py-3 rounded-r-lg italic text-neutral-700 my-4;
                }
                .article-prose a {
                    @apply text-[#436a56] underline font-medium hover:text-[#2e4b3c];
                }
                .article-prose pre {
                    @apply bg-[#182a23] text-[#f0ece1] p-4 rounded-lg overflow-x-auto text-sm;
                }
                .article-prose code {
                    @apply bg-white/80 px-1.5 py-0.5 rounded text-sm font-mono text-[#182a23];
                }
                .card-hover {
                    @apply transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-md;
                }
            }

            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes scaleIn {
                from {
                    opacity: 0;
                    transform: scale(0.96) translateY(-4px);
                }
                to {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }

            .animate-fade-up {
                animation: fadeUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            .animate-scale-in {
                animation: scaleIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
        </style>
        @stack('head')
    </head>
    <body class="font-sans antialiased bg-[#fdfcf7] text-black">
        @yield('body')

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Dropdown
                document.addEventListener('click', (event) => {
                    const toggle = event.target.closest('[data-dropdown-toggle]');
                    if (toggle) {
                        event.stopPropagation();
                        const menu = toggle.closest('[data-dropdown]')?.querySelector('[data-dropdown-menu]');
                        if (menu) {
                            const isHidden = menu.classList.contains('hidden');
                            document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'));
                            if (isHidden) menu.classList.remove('hidden');
                        }
                        return;
                    }
                    if (!event.target.closest('[data-dropdown-menu]')) {
                        document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'));
                    }
                });

                // Mobile menu
                const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
                const mobileMenu = document.querySelector('[data-mobile-menu]');
                if (mobileToggle && mobileMenu) {
                    const iconOpen = mobileToggle.querySelector('[data-icon-open]');
                    const iconClose = mobileToggle.querySelector('[data-icon-close]');
                    mobileToggle.addEventListener('click', () => {
                        const willOpen = mobileMenu.classList.contains('hidden');
                        mobileMenu.classList.toggle('hidden', !willOpen);
                        if (iconOpen && iconClose) {
                            iconOpen.classList.toggle('hidden', willOpen);
                            iconClose.classList.toggle('hidden', !willOpen);
                        }
                    });
                }

                // Password toggle
                document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const input = document.getElementById(btn.getAttribute('data-password-toggle'));
                        if (!input) return;
                        const show = input.type === 'password';
                        input.type = show ? 'text' : 'password';
                        btn.querySelector('[data-eye]')?.classList.toggle('hidden', show);
                        btn.querySelector('[data-eye-off]')?.classList.toggle('hidden', !show);
                    });
                });

                // Modal
                document.addEventListener('click', (event) => {
                    const openBtn = event.target.closest('[data-modal-open]');
                    if (openBtn) {
                        const modal = document.getElementById(openBtn.getAttribute('data-modal-open'));
                        if (modal) {
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        }
                        return;
                    }
                    const closeBtn = event.target.closest('[data-modal-close]');
                    if (closeBtn) {
                        const modal = closeBtn.closest('[data-modal]');
                        if (modal) {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        }
                        return;
                    }
                    if (event.target.matches('[data-modal]')) {
                        event.target.classList.add('hidden');
                        event.target.classList.remove('flex');
                    }
                });
            });
        </script>
        @stack('scripts')
    </body>
</html>
