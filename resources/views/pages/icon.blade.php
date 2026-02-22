@extends('layouts.master')

@section('page-title', 'İkonlar')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>İkonlar</h1>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <!-- Search -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="icons-search-wrap">
                    <div class="form-input-icon icon-left">
                        <i data-lucide="search" class="input-icon"></i>
                        <input type="text" class="form-control" id="iconSearch" placeholder="İkon axtar...">
                    </div>
                    <div class="icons-count">
                        <span id="iconCount">120</span> ikon
                    </div>
                </div>
            </div>
        </div>

        <!-- Icons Grid -->
        <div class="card">
            <div class="card-body">
                <div class="icons-grid" id="iconsGrid">
                    <!-- JS ilə doldurulacaq -->
                </div>
            </div>
        </div>

        <!-- Usage Info -->
        <div class="card mt-3">
            <div class="card-header">
                <h4 class="card-title">İstifadə qaydası</h4>
            </div>
            <div class="card-body">
                <div class="usage-examples">
                    <div class="usage-item">
                        <h5>HTML ilə:</h5>
                        <code>&lt;i data-lucide="icon-name"&gt;&lt;/i&gt;</code>
                    </div>
                    <div class="usage-item">
                        <h5>Ölçü dəyişmək:</h5>
                        <code>&lt;i data-lucide="icon-name" style="width: 24px; height: 24px;"&gt;&lt;/i&gt;</code>
                    </div>
                    <div class="usage-item">
                        <h5>Rəng dəyişmək:</h5>
                        <code>&lt;i data-lucide="icon-name" style="color: #6b4eff;"&gt;&lt;/i&gt;</code>
                    </div>
                    <div class="usage-item">
                        <h5>JS ilə init:</h5>
                        <code>lucide.createIcons();</code>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Toast for copy notification -->
    <div class="toast" id="copyToast">
        <i data-lucide="check"></i>
        <span>Kopyalandı!</span>
    </div>
@endsection

@push('js')
    <script>
        // Most used Lucide icons
        const icons = [
            // Navigation & UI
            'menu', 'x', 'chevron-left', 'chevron-right', 'chevron-up', 'chevron-down',
            'arrow-left', 'arrow-right', 'arrow-up', 'arrow-down', 'more-horizontal', 'more-vertical',

            // Actions
            'plus', 'minus', 'check', 'x', 'edit', 'edit-2', 'edit-3', 'trash', 'trash-2',
            'save', 'download', 'upload', 'upload-cloud', 'copy', 'clipboard', 'refresh-cw',

            // User & People
            'user', 'users', 'user-plus', 'user-minus', 'user-check', 'user-x',

            // Communication
            'mail', 'inbox', 'send', 'message-square', 'message-circle', 'phone', 'phone-call',

            // Media
            'image', 'camera', 'video', 'music', 'play', 'pause', 'volume-2', 'mic',

            // Files & Folders
            'file', 'file-text', 'file-plus', 'folder', 'folder-open', 'folder-plus', 'archive',

            // Layout
            'layout-dashboard', 'layout-grid', 'list', 'grid', 'columns', 'sidebar',

            // Status & Alerts
            'alert-circle', 'alert-triangle', 'info', 'help-circle', 'check-circle', 'x-circle',

            // Time
            'clock', 'calendar', 'calendar-days', 'timer', 'alarm-clock',

            // Settings & Tools
            'settings', 'sliders', 'tool', 'wrench', 'cog', 'filter',

            // Security
            'lock', 'unlock', 'key', 'shield', 'shield-check', 'eye', 'eye-off',

            // Commerce
            'shopping-cart', 'shopping-bag', 'credit-card', 'wallet', 'receipt', 'tag',

            // Charts
            'bar-chart', 'bar-chart-2', 'bar-chart-3', 'pie-chart', 'trending-up', 'trending-down',

            // Social
            'heart', 'star', 'thumbs-up', 'thumbs-down', 'share', 'share-2', 'bookmark',

            // Location
            'map', 'map-pin', 'navigation', 'compass', 'globe',

            // Devices
            'monitor', 'smartphone', 'tablet', 'laptop', 'printer', 'server',

            // Weather
            'sun', 'moon', 'cloud', 'cloud-rain', 'snowflake',

            // Misc
            'home', 'building', 'package', 'box', 'gift', 'bell', 'bell-off',
            'search', 'zoom-in', 'zoom-out', 'maximize', 'minimize', 'external-link',
            'link', 'link-2', 'paperclip', 'flag', 'hash', 'at-sign',
            'log-in', 'log-out', 'power', 'activity', 'zap', 'palette', 'smile'
        ];

        // Remove duplicates
        const uniqueIcons = [...new Set(icons)];

        // Render icons
        function renderIcons(filter = '') {
            const grid = document.getElementById('iconsGrid');
            const filteredIcons = filter ?
                uniqueIcons.filter(icon => icon.toLowerCase().includes(filter.toLowerCase())) :
                uniqueIcons;

            document.getElementById('iconCount').textContent = filteredIcons.length;

            if (filteredIcons.length === 0) {
                grid.innerHTML = '<div class="icons-empty">Heç bir ikon tapılmadı</div>';
                return;
            }

            grid.innerHTML = filteredIcons.map(icon => `
                <div class="icon-card" data-icon="${icon}">
                    <div class="icon-preview">
                        <i data-lucide="${icon}"></i>
                    </div>
                    <div class="icon-name">${icon}</div>
                    <button class="icon-copy" title="Kopyala">
                        <i data-lucide="copy"></i>
                    </button>
                </div>
            `).join('');

            lucide.createIcons();

            // Add copy functionality
            document.querySelectorAll('.icon-card').forEach(card => {
                card.addEventListener('click', function() {
                    const iconName = this.dataset.icon;
                    copyToClipboard(`<i data-lucide="${iconName}"></i>`);
                });
            });
        }

        // Copy to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast();
            });
        }

        // Show toast
        function showToast() {
            const toast = document.getElementById('copyToast');
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 2000);
        }

        // Search
        document.getElementById('iconSearch').addEventListener('input', function(e) {
            renderIcons(e.target.value);
        });

        // Initial render
        renderIcons();
        lucide.createIcons();
    </script>
@endpush
