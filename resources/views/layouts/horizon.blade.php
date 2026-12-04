<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<title>@yield('page_title', 'Dashboard') - {{ config('app.name', 'Aksara Developer') }}</title>
		<link rel="icon" type="image/png" href="{{ asset('assets/images/aksara-logo.png') }}">
		<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

		<!-- Fonts: Geist Sans, Inter (UI Sans) & Newsreader (Luxury Editorial Serif) -->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400&display=swap" rel="stylesheet">

		<!-- Lucide Icons (Shadcn Standard) -->
		<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>

		<style>
			html,
			body {
				height: 100%;
			}

			* {
				box-sizing: border-box;
				margin: 0;
				padding: 0;
			}

			body.hz-body {
				height: 100vh;
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
				background-color: #FAF8F5;
				color: #0F223D;
				overflow: hidden;
				-webkit-font-smoothing: antialiased;
			}

			@php
				$isSuperadminLayout = (auth()->check() && auth()->user()->role === 'superadmin') || request()->is('superadmin*') || request()->is('paket*') || request()->is('bank*') || request()->is('dashboardsuperadmin*');
			@endphp

			/* Typography: Modern Geist Sans Globally for All Headings & Titles in Admin Panel */
			h1, h2, h3, h4, h5, h6, 
			.hz-card-title, 
			.hz-top-title, 
			.card-title, 
			.modal-title, 
			.section-title,
			.hz-header-default-title h1,
			[style*="Newsreader"] {
				font-family: 'Geist', 'Geist Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
				letter-spacing: -0.02em;
			}

			/* Body & UI elements globally use Geist Sans & Inter */
			p, span, a, table, th, td {
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
			}

			/* Form controls, select dropdowns and options typography */
			input, select, select *, select option, optgroup, textarea, button, label, .form-control, .form-select {
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
			}

			a {
				color: inherit;
				text-decoration: none;
			}

			.hz-bg {
				height: 100%;
				background-color: #FAF8F5;
				background-image: 
					radial-gradient(circle at 50% 0%, rgba(197, 160, 89, 0.08) 0%, transparent 40%),
					radial-gradient(rgba(15, 34, 61, 0.04) 1px, transparent 1px);
				background-size: 100% 100%, 24px 24px;
			}

			.hz-layout {
				display: flex;
				height: 100%;
				background: transparent;
			}

			/* Sidebar Clean White (Aksara Luxury White Theme) */
			.hz-sidebar {
				width: 260px;
				padding: 22px 16px 20px;
				border-right: 1px solid #E2E8F0;
				background: #FFFFFF;
				box-shadow: 2px 0 16px rgba(15, 34, 61, 0.03);
				display: flex;
				flex-direction: column;
				gap: 20px;
				position: relative;
				height: 100vh;
				max-height: 100vh;
				overflow: hidden;
				z-index: 15;
				transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
			}

			/* Custom scrollbar for sidebar */
			.hz-sidebar::-webkit-scrollbar,
			.hz-nav::-webkit-scrollbar {
				width: 5px;
			}

			.hz-sidebar::-webkit-scrollbar-track,
			.hz-nav::-webkit-scrollbar-track {
				background: transparent;
			}

			.hz-sidebar::-webkit-scrollbar-thumb,
			.hz-nav::-webkit-scrollbar-thumb {
				background: rgba(15, 34, 61, 0.12);
				border-radius: 999px;
			}

			.hz-sidebar::-webkit-scrollbar-thumb:hover,
			.hz-nav::-webkit-scrollbar-thumb:hover {
				background: rgba(15, 34, 61, 0.22);
			}

			@media (max-width: 768px) {
				.hz-sidebar {
					position: fixed;
					left: 0;
					top: 0;
					height: 100vh;
					transform: translateX(-100%);
					width: 270px;
					z-index: 50;
					box-shadow: 4px 0 24px rgba(15, 34, 61, 0.15);
				}

				.hz-sidebar.hz-sidebar-open {
					transform: translateX(0);
				}

				.hz-sidebar-backdrop {
					position: fixed;
					inset: 0;
					background: rgba(15, 34, 61, 0.4);
					backdrop-filter: blur(4px);
					display: none;
					z-index: 45;
				}

				.hz-sidebar-backdrop.active {
					display: block;
				}
			}

			.hz-sidebar-header {
				display: flex;
				align-items: center;
				gap: 12px;
				padding: 0 4px 16px;
				border-bottom: 1px solid #F1F5F9;
			}

			.hz-logo-badge {
				width: 36px;
				height: 36px;
				display: flex;
				align-items: center;
				justify-content: center;
				flex-shrink: 0;
			}

			.hz-logo-badge img {
				width: 100%;
				height: 100%;
				object-fit: contain;
			}

			.hz-logo-text {
				display: flex;
				flex-direction: column;
				min-width: 0;
			}

			.hz-logo-title {
				font-size: 0.95rem;
				font-weight: 700;
				color: #0F223D;
				letter-spacing: -0.01em;
				line-height: 1.2;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
			}

			.hz-logo-title span {
				color: #C5A059;
			}

			.hz-logo-sub {
				margin-top: 2px;
				font-size: 0.68rem;
				font-weight: 500;
				color: #64748B;
				letter-spacing: 0.02em;
			}

			.hz-nav {
				flex: 1;
				display: flex;
				flex-direction: column;
				gap: 18px;
				font-size: 0.825rem;
				min-height: 0;
				overflow-y: auto;
				overflow-x: hidden;
				padding-right: 2px;
			}

			.hz-nav-group {
				display: flex;
				flex-direction: column;
				gap: 3px;
			}

			.hz-nav-group-title {
				padding: 0 10px;
				font-size: 0.65rem;
				text-transform: uppercase;
				letter-spacing: 0.12em;
				font-weight: 700;
				color: #94A3B8;
				margin-bottom: 4px;
			}

			/* Shadcn UI Aligned Navigation Items (Clean White Theme) */
			.hz-nav-item {
				display: flex;
				align-items: center;
				gap: 12px;
				padding: 9px 12px;
				border-radius: 10px;
				color: #475569;
				font-size: 0.825rem;
				font-weight: 500;
				border: 1px solid transparent;
				transition: all 0.15s ease;
				text-decoration: none;
			}

			.hz-nav-item:active {
				transform: scale(0.98);
			}

			.hz-nav-item:hover {
				background: #FAF8F5;
				color: #0F223D;
				border-color: rgba(197, 160, 89, 0.3);
			}

			.hz-nav-item:hover .hz-nav-lucide {
				color: #C5A059;
			}

			.hz-nav-item-active {
				background: rgba(197, 160, 89, 0.12) !important;
				color: #0F223D !important;
				border-color: rgba(197, 160, 89, 0.35) !important;
				box-shadow: 0 1px 3px rgba(197, 160, 89, 0.08);
				font-weight: 600;
			}

			.hz-nav-item-active .hz-nav-lucide {
				color: #C5A059 !important;
			}

			.hz-nav-lucide {
				width: 17px;
				height: 17px;
				color: #64748B;
				flex-shrink: 0;
				stroke-width: 2;
				transition: color 0.15s ease;
			}

			.hz-nav-label {
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
			}

			/* Main Content Area */
			.hz-main {
				flex: 1;
				display: flex;
				flex-direction: column;
				min-width: 0;
				height: 100vh;
				overflow: hidden;
			}

			/* Header Pure White */
			.hz-header {
				position: sticky;
				top: 0;
				z-index: 10;
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 16px 32px;
				border-bottom: 1px solid #E2E8F0;
				background: #FFFFFF;
				box-shadow: 0 1px 4px rgba(15, 34, 61, 0.03);
			}

			.hz-header-left {
				display: flex;
				align-items: center;
				gap: 12px;
			}

			.hz-mobile-toggle {
				width: 36px;
				height: 36px;
				border-radius: 10px;
				border: 1px solid #CBD5E1;
				background: #FFFFFF;
				color: #0F223D;
				display: none;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				transition: all 0.15s ease;
			}

			.hz-mobile-toggle:hover {
				background: #F1F5F9;
			}

			@media (max-width: 768px) {
				.hz-header {
					padding: 14px 18px;
				}

				.hz-mobile-toggle {
					display: inline-flex;
				}
			}

			.hz-header-right {
				display: flex;
				align-items: center;
				gap: 12px;
			}

			.hz-user-chip {
				display: flex;
				align-items: center;
				gap: 10px;
				border-radius: 9999px;
				padding: 5px 14px 5px 6px;
				border: 1px solid #E2E8F0;
				background: #FAF8F5;
				box-shadow: 0 1px 3px rgba(15, 34, 61, 0.04);
				transition: all 0.15s ease;
			}

			.hz-user-chip:hover {
				border-color: rgba(197, 160, 89, 0.5);
				box-shadow: 0 4px 12px rgba(15, 34, 61, 0.06);
			}

			.hz-avatar {
				width: 28px;
				height: 28px;
				border-radius: 9999px;
				background: #0F223D;
				color: #C5A059;
				font-size: 0.75rem;
				font-weight: 700;
				display: flex;
				align-items: center;
				justify-content: center;
			}

			.hz-user-text {
				font-size: 0.8rem;
				line-height: 1.2;
			}

			.hz-user-name {
				font-weight: 600;
				color: #0F223D;
			}

			.hz-main-content {
				flex: 1;
				overflow-y: auto;
				padding: 32px;
			}

			/* Glow bersinar halus saat kartu dashboard pertama kali mendarat */
			.hz-card, .shadcn-card, .shadcn-panel-card {
				animation: hzCardGlow 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.1s;
			}

			@keyframes hzCardGlow {
				0% {
					box-shadow: 0 0 0 rgba(197, 160, 89, 0);
				}
				50% {
					box-shadow: 0 0 22px rgba(197, 160, 89, 0.28);
				}
				100% {
					box-shadow: 0 4px 16px -2px rgba(15, 34, 61, 0.04);
				}
			}

			/* Global Horizon Page Components */
			.hz-top-row {
				display: flex;
				justify-content: space-between;
				align-items: flex-start;
				margin-bottom: 24px;
				gap: 16px;
				flex-wrap: wrap;
			}

			/* CRUD Header with Back Button on the Left */
			.hz-crud-header {
				display: flex;
				align-items: center;
				gap: 16px;
				margin-bottom: 24px;
				flex-wrap: wrap;
			}

			/* Minimalist Back Button: Murni Icon Panah Tanpa Lapisan Card/Border/Box */
			.hz-btn-back {
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				width: 32px !important;
				height: 32px !important;
				border-radius: 8px !important;
				background: transparent !important;
				border: none !important;
				box-shadow: none !important;
				color: #0F223D !important;
				cursor: pointer !important;
				text-decoration: none !important;
				transition: color 0.15s ease, background 0.15s ease !important;
				flex-shrink: 0 !important;
				padding: 0 !important;
			}

			.hz-btn-back:hover {
				color: #C5A059 !important;
				background: rgba(15, 34, 61, 0.05) !important;
				border: none !important;
				box-shadow: none !important;
			}

			.hz-btn-back svg, .hz-btn-back i {
				width: 18px !important;
				height: 18px !important;
				color: inherit !important;
				transition: transform 0.15s ease !important;
			}

			.hz-btn-back:hover svg, .hz-btn-back:hover i {
				transform: translateX(-3px) !important;
			}

			.hz-top-title {
				font-family: 'Geist', 'Geist Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
				font-size: 2rem;
				font-weight: 700;
				color: #0F223D;
				margin: 0 0 4px 0;
				line-height: 1.2;
				letter-spacing: -0.025em;
			}

			.hz-top-sub {
				font-size: 0.925rem;
				color: #64748B;
				margin: 0;
			}

			.hz-card {
				background: #FFFFFF;
				border-radius: 14px;
				border: 1px solid rgba(226, 232, 240, 0.95);
				padding: 18px 20px;
				box-shadow: 0 2px 10px -2px rgba(15, 34, 61, 0.04);
				transition: border-color 0.2s ease, box-shadow 0.2s ease;
			}

			.hz-card:hover {
				border-color: rgba(197, 160, 89, 0.55);
				box-shadow: 0 0 16px rgba(197, 160, 89, 0.15), 0 4px 16px -2px rgba(15, 34, 61, 0.04);
			}

			.hz-card-title {
				font-family: 'Geist', 'Geist Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
				font-size: 1.1rem;
				font-weight: 600;
				color: #0F223D;
				margin: 0;
				letter-spacing: -0.015em;
			}

			.hz-card-sub {
				font-size: 0.78rem;
				color: #64748B;
				margin: 0;
			}

			/* Global Horizon Toolbar & Unified Button Standards */
			.hz-toolbar {
				display: flex;
				justify-content: space-between;
				align-items: center;
				gap: 10px;
				margin-bottom: 16px;
				flex-wrap: wrap;
				width: 100%;
			}

			.hz-toolbar-left {
				display: flex;
				align-items: center;
				gap: 8px;
				flex-wrap: wrap;
			}

			.hz-toolbar-right {
				display: flex;
				align-items: center;
				gap: 8px;
				flex-wrap: wrap;
				margin-left: auto;
			}

			.hz-btn, .hz-btn-primary, .hz-btn-secondary, .hz-btn-excel, .hz-btn-pdf, .hz-btn-danger {
				border-radius: 7px !important;
				padding: 6px 12px !important;
				font-weight: 600 !important;
				font-size: 0.78rem !important;
				line-height: 1.25 !important;
				display: inline-flex;
				align-items: center !important;
				justify-content: center !important;
				gap: 6px !important;
				text-decoration: none !important;
				cursor: pointer !important;
				white-space: nowrap !important;
				transition: all 0.15s ease !important;
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
			}

			.hz-btn:not(.hz-btn-secondary):not(.hz-btn-excel):not(.hz-btn-pdf):not(.hz-btn-danger),
			.hz-btn-primary {
				background: #0F223D !important;
				color: #FFFFFF !important;
				border: 1px solid #0F223D !important;
				box-shadow: 0 1px 3px rgba(15, 34, 61, 0.14) !important;
			}

			.hz-btn svg, .hz-btn i,
			.hz-btn-primary svg, .hz-btn-primary i,
			.hz-btn-secondary svg, .hz-btn-secondary i,
			.hz-btn-excel svg, .hz-btn-excel i,
			.hz-btn-pdf svg, .hz-btn-pdf i,
			.hz-btn-danger svg, .hz-btn-danger i {
				width: 14px !important;
				height: 14px !important;
				flex-shrink: 0 !important;
			}

			/* Global Compact Icon Utilities & Filter Active Badge (Tailwind-safe in Horizon) */
			.w-2 { width: 7px !important; }
			.h-2 { height: 7px !important; }
			.w-3\.5 { width: 13px !important; }
			.h-3\.5 { height: 13px !important; }
			.w-4 { width: 14px !important; }
			.h-4 { height: 14px !important; }
			.w-5 { width: 17px !important; }
			.h-5 { height: 17px !important; }

			.actions-dropdown svg,
			.hz-more-menu svg,
			.hz-dropdown svg {
				width: 14px !important;
				height: 14px !important;
				flex-shrink: 0 !important;
			}

			.hz-filter-badge {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 4px 10px;
				background: #EFF6FF;
				border: 1px solid #BFDBFE;
				border-radius: 9999px;
				font-size: 0.72rem;
				font-weight: 500;
				color: #1E40AF;
				font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
			}

			.hz-filter-badge-dot {
				width: 7px;
				height: 7px;
				border-radius: 9999px;
				background: #2563EB;
				display: inline-block;
				flex-shrink: 0;
				animation: hzPulse 1.8s infinite;
			}

			.btn-filter-dot {
				width: 6px;
				height: 6px;
				border-radius: 9999px;
				background: #FCD34D;
				display: inline-block;
				margin-left: 2px;
				flex-shrink: 0;
			}

			@keyframes hzPulse {
				0%, 100% { opacity: 1; }
				50% { opacity: 0.45; }
			}

			.hz-btn:not(.hz-btn-secondary):not(.hz-btn-excel):not(.hz-btn-pdf):not(.hz-btn-danger):hover,
			.hz-btn-primary:hover {
				background: #1B355A !important;
				border-color: #1B355A !important;
				color: #FFFFFF !important;
				box-shadow: 0 2px 8px rgba(15, 34, 61, 0.2) !important;
			}

			.hz-btn-secondary {
				background: #FFFFFF !important;
				color: #09090B !important;
				border: 1px solid #E4E4E7 !important;
				box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03) !important;
			}

			.hz-btn-secondary:hover {
				background: #F4F4F5 !important;
				border-color: #D4D4D8 !important;
				color: #09090B !important;
			}

			.hz-btn-excel {
				background: #16A34A !important;
				color: #FFFFFF !important;
				border: 1px solid #16A34A !important;
				box-shadow: 0 1px 3px rgba(22, 163, 74, 0.22) !important;
			}

			.hz-btn-excel:hover {
				background: #15803D !important;
				border-color: #15803D !important;
				color: #FFFFFF !important;
				box-shadow: 0 2px 6px rgba(21, 128, 61, 0.28) !important;
			}

			.hz-btn-pdf {
				background: #DC2626 !important;
				color: #FFFFFF !important;
				border: 1px solid #DC2626 !important;
				box-shadow: 0 1px 3px rgba(220, 38, 38, 0.22) !important;
			}

			.hz-btn-pdf:hover {
				background: #B91C1C !important;
				border-color: #B91C1C !important;
				color: #FFFFFF !important;
				box-shadow: 0 2px 6px rgba(185, 28, 28, 0.28) !important;
			}

			.hz-btn-danger {
				background: #DC2626 !important;
				color: #FFFFFF !important;
				border: 1px solid #DC2626 !important;
				box-shadow: 0 1px 3px rgba(220, 38, 38, 0.18) !important;
			}

			.hz-btn-danger:hover {
				background: #B91C1C !important;
				border-color: #B91C1C !important;
				color: #FFFFFF !important;
			}

			/* Global Form Controls in Top Actions & Toolbar */
			.hz-top-actions input,
			.hz-top-actions select,
			.hz-toolbar input,
			.hz-toolbar select,
			.filter-form input,
			.filter-form select {
				border-radius: 7px !important;
				border: 1px solid #E4E4E7 !important;
				background-color: #FFFFFF !important;
				color: #09090B !important;
				font-size: 0.78rem !important;
				line-height: 1.25 !important;
				padding: 6px 11px !important;
				outline: none !important;
				box-shadow: 0 1px 2px rgba(15, 34, 61, 0.03) !important;
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
			}

			/* Global Clean Select Dropdown Chevron */
			select,
			.hz-toolbar select,
			.hz-top-actions select,
			.filter-form select,
			.filter-select,
			.select-filter,
			.per-page-select,
			.form-select {
				-webkit-appearance: none !important;
				-moz-appearance: none !important;
				appearance: none !important;
				background-color: #FFFFFF;
				background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.25' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
				background-repeat: no-repeat !important;
				background-position: right 10px center !important;
				background-size: 13px 13px !important;
				padding-right: 30px !important;
				cursor: pointer;
			}

			select::-ms-expand {
				display: none;
			}

			.search-input-wrap,
			.hz-search-wrap {
				position: relative !important;
				display: inline-flex !important;
				align-items: center !important;
			}

			.search-input-wrap i,
			.search-input-wrap svg,
			.hz-search-wrap i,
			.hz-search-wrap svg {
				position: absolute !important;
				left: 12px !important;
				top: 50% !important;
				transform: translateY(-50%) !important;
				width: 15px !important;
				height: 15px !important;
				color: #94A3B8 !important;
				pointer-events: none !important;
				z-index: 5 !important;
			}

			.search-input-wrap input,
			.hz-search-wrap input,
			.hz-top-actions input.search-input,
			.hz-top-actions input[name="search"],
			.hz-toolbar input.search-input,
			.hz-toolbar input[name="search"],
			.filter-form input.search-input,
			.filter-form input[name="search"] {
				padding-left: 34px !important;
			}

			.hz-top-actions input:focus,
			.hz-top-actions select:focus,
			.hz-toolbar input:focus,
			.hz-toolbar select:focus {
				border-color: #2563EB !important;
				box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12) !important;
			}

			.hz-top-actions button[type="submit"],
			.hz-toolbar .hz-btn-filter-submit {
				border-radius: 7px !important;
				font-size: 0.78rem !important;
				font-weight: 600 !important;
				padding: 6px 12px !important;
				line-height: 1.25 !important;
				cursor: pointer !important;
			}

			/* Global Tables inside hz-card */
			.hz-card table {
				width: 100% !important;
				border-collapse: separate !important;
				border-spacing: 0 !important;
			}

			.hz-card table thead tr th {
				background: #F8FAFC !important;
				color: #64748B !important;
				font-size: 0.75rem !important;
				font-weight: 700 !important;
				text-transform: uppercase !important;
				letter-spacing: 0.05em !important;
				border-bottom: 1px solid #E2E8F0 !important;
				border-top: none !important;
				padding: 12px 14px !important;
			}

			.hz-card table thead tr {
				border-bottom: none !important;
			}

			.hz-card table tbody tr {
				border-bottom: 1px solid #F1F5F9 !important;
				transition: background 0.15s ease !important;
			}

			.hz-card table tbody tr:hover td {
				background: #FAF8F5 !important;
			}

			.hz-card table tbody tr td {
				padding: 14px 12px !important;
				border-bottom: 1px solid #F1F5F9 !important;
				color: #334155 !important;
				font-size: 0.875rem !important;
				vertical-align: middle !important;
			}

			/* Code & Text Colors in tables */
			.hz-card table td[style*="color: #3b82f6"],
			.hz-card table td[style*="color:#3b82f6"] {
				color: #0F223D !important;
				font-weight: 600 !important;
			}

			.hz-card table td[style*="color: #cbd5e1"],
			.hz-card table td[style*="color:#cbd5e1"] {
				color: #64748B !important;
			}

			/* Dropdown actions */
			.hz-dropdown, .actions-dropdown {
				background: #FFFFFF !important;
				border: 1px solid #E2E8F0 !important;
				border-radius: 12px !important;
				box-shadow: 0 10px 25px -5px rgba(15, 34, 61, 0.12), 0 8px 10px -6px rgba(15, 34, 61, 0.08) !important;
				overflow: hidden !important;
			}

			.hz-dropdown a, .hz-dropdown button,
			.actions-dropdown a, .actions-dropdown button {
				color: #0F223D !important;
				font-size: 0.85rem !important;
				padding: 9px 14px !important;
				transition: background 0.15s ease !important;
			}

			.hz-dropdown a:hover, .hz-dropdown button:hover,
			.actions-dropdown a:hover, .actions-dropdown button:hover {
				background: #FAF8F5 !important;
			}

			@media (max-width: 768px) {
				.hz-main-content {
					padding: 20px 16px;
				}
			}

			/* Shadcn UI Dropdown Menu */
			.shadcn-dropdown-menu {
				background: #FFFFFF !important;
				border: 1px solid #E4E4E7 !important;
				border-radius: 12px !important;
				box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
				padding: 6px !important;
				font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
				animation: shadcnScaleIn 0.15s cubic-bezier(0.16, 1, 0.3, 1);
			}

			@keyframes shadcnScaleIn {
				from {
					opacity: 0;
					transform: scale(0.96);
				}
				to {
					opacity: 1;
					transform: scale(1);
				}
			}

			.shadcn-dropdown-header-user {
				display: flex;
				align-items: center;
				gap: 10px;
				padding: 8px 10px;
				border-radius: 8px;
			}

			.shadcn-dropdown-avatar {
				width: 36px;
				height: 36px;
				border-radius: 9999px;
				background: #F4F4F5;
				color: #09090B;
				border: 1px solid #E4E4E7;
				display: flex;
				align-items: center;
				justify-content: center;
				font-weight: 700;
				font-size: 0.85rem;
				overflow: hidden;
				flex-shrink: 0;
			}

			.shadcn-dropdown-avatar img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
			}

			.shadcn-dropdown-user-text {
				min-width: 0;
				overflow: hidden;
				line-height: 1.25;
			}

			.shadcn-dropdown-user-name {
				font-size: 0.85rem;
				font-weight: 600;
				color: #09090B;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
				margin: 0;
			}

			.shadcn-dropdown-user-email {
				font-size: 0.72rem;
				color: #71717A;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
				margin: 2px 0 0 0;
			}

			.shadcn-dropdown-sep {
				height: 1px;
				background: #F4F4F5;
				margin: 5px 0;
			}

			.shadcn-dropdown-item {
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 8px 10px;
				border-radius: 8px;
				color: #09090B;
				text-decoration: none;
				font-size: 0.825rem;
				font-weight: 500;
				cursor: pointer;
				border: none;
				background: transparent;
				width: 100%;
				text-align: left;
				box-sizing: border-box;
				transition: background 0.12s ease, color 0.12s ease;
			}

			.shadcn-dropdown-item:hover {
				background: #F4F4F5 !important;
				color: #09090B !important;
			}

			.shadcn-dropdown-item-content {
				display: flex;
				align-items: center;
				gap: 10px;
				min-width: 0;
			}

			.shadcn-dropdown-item-destructive {
				color: #DC2626 !important;
			}

			.shadcn-dropdown-item-destructive:hover {
				background: #FEF2F2 !important;
				color: #DC2626 !important;
			}

			.shadcn-dropdown-badge {
				font-size: 0.68rem;
				font-weight: 600;
				padding: 2px 6px;
				border-radius: 6px;
				background: #F4F4F5;
				color: #09090B;
				border: 1px solid #E4E4E7;
			}

			/* Shadcn Dialog Modal */
			.shadcn-modal-backdrop {
				position: fixed;
				inset: 0;
				background: rgba(9, 9, 11, 0.45);
				backdrop-filter: blur(4px);
				display: flex;
				align-items: center;
				justify-content: center;
				z-index: 9999;
				padding: 16px;
				animation: shadcnFadeIn 0.15s ease;
			}

			@keyframes shadcnFadeIn {
				from { opacity: 0; }
				to { opacity: 1; }
			}

			.shadcn-modal-card {
				background: #FFFFFF;
				border: 1px solid #E4E4E7;
				border-radius: 12px;
				box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
				width: 100%;
				max-width: 440px;
				padding: 24px;
				box-sizing: border-box;
				animation: shadcnScaleIn 0.15s cubic-bezier(0.16, 1, 0.3, 1);
				font-family: 'Inter', system-ui, sans-serif;
			}

			.shadcn-modal-title {
				font-size: 1.05rem;
				font-weight: 600;
				color: #09090B;
				margin: 0;
				letter-spacing: -0.01em;
			}

			.shadcn-modal-description {
				font-size: 0.85rem;
				color: #71717A;
				line-height: 1.5;
				margin: 0 0 20px 0;
			}

			.shadcn-modal-footer {
				display: flex;
				align-items: center;
				justify-content: flex-end;
				gap: 10px;
			}

			.shadcn-modal-btn-cancel {
				background: #FFFFFF;
				color: #09090B;
				border: 1px solid #E4E4E7;
				border-radius: 8px;
				padding: 8px 16px;
				font-size: 0.825rem;
				font-weight: 500;
				cursor: pointer;
				transition: background 0.12s ease;
			}

			.shadcn-modal-btn-cancel:hover {
				background: #F4F4F5;
			}

			.shadcn-modal-btn-confirm {
				background: #DC2626;
				color: #FFFFFF;
				border: none;
				border-radius: 8px;
				padding: 8px 16px;
				font-size: 0.825rem;
				font-weight: 500;
				cursor: pointer;
				transition: background 0.12s ease;
			}

			.shadcn-modal-btn-confirm:hover {
				background: #B91C1C;
			}
		</style>
	</head>
	<body class="hz-body" @if(session('subscription_modal') && auth()->check() && auth()->user()->role === 'owner') data-subscription-error="true" @endif>
		<div class="hz-bg">
			<div class="hz-layout">
				@include('component.sidebar')
				<div class="hz-sidebar-backdrop" id="hz-sidebar-backdrop"></div>

				<div class="hz-main">
					@include('component.header')

					<main class="hz-main-content">
						@yield('content')
					</main>
				</div>
			</div>
		</div>

		@if(auth()->check() && auth()->user()->role === 'owner')
			@include('component.subscription_expired_modal')
		@endif

		@include('component.employee_access_denied_modal')
		@include('component.logout_modal')
		@stack('scripts')
		<script>
			// Global Password Visibility Toggle
			function togglePasswordVisibility(inputOrId, btn) {
				let input = typeof inputOrId === 'string' ? document.getElementById(inputOrId) : inputOrId;
				if (!input && btn) {
					input = btn.closest('div').querySelector('input');
				}
				if (!input) return;

				const isPassword = input.type === 'password';
				input.type = isPassword ? 'text' : 'password';

				const icon = btn ? btn.querySelector('svg, i') : null;
				if (icon) {
					if (isPassword) {
						icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
						btn.setAttribute('title', 'Sembunyikan password');
						btn.style.color = '#0F223D';
					} else {
						icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
						btn.setAttribute('title', 'Lihat password');
						btn.style.color = '#94A3B8';
					}
				}
			}

			// Auto-attach toggle icon ke setiap input type password yang belum punya tombol
			function initPasswordEyeToggles() {
				document.querySelectorAll('input[type="password"]').forEach(function(pwInput) {
					if (pwInput.dataset.hasEyeToggle) return;
					
					var parent = pwInput.parentElement;
					if (parent && parent.querySelector('button[onclick*="togglePasswordVisibility"]')) {
						pwInput.dataset.hasEyeToggle = 'true';
						return;
					}

					pwInput.dataset.hasEyeToggle = 'true';
					
					var wrapper = document.createElement('div');
					wrapper.style.position = 'relative';
					wrapper.style.width = '100%';
					wrapper.style.display = 'block';

					pwInput.parentNode.insertBefore(wrapper, pwInput);
					wrapper.appendChild(pwInput);

					pwInput.style.paddingRight = '42px';

					var btn = document.createElement('button');
					btn.type = 'button';
					btn.title = 'Lihat password';
					btn.setAttribute('aria-label', 'Lihat password');
					btn.style.position = 'absolute';
					btn.style.right = '10px';
					btn.style.top = '50%';
					btn.style.transform = 'translateY(-50%)';
					btn.style.background = 'none';
					btn.style.border = 'none';
					btn.style.cursor = 'pointer';
					btn.style.color = '#94A3B8';
					btn.style.display = 'flex';
					btn.style.alignItems = 'center';
					btn.style.justifyContent = 'center';
					btn.style.padding = '4px';
					btn.style.transition = 'color 0.15s ease';
					btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';

					btn.addEventListener('mouseover', function() { this.style.color = '#0F223D'; });
					btn.addEventListener('mouseout', function() { 
						if (pwInput.type === 'password') this.style.color = '#94A3B8'; 
					});

					btn.addEventListener('click', function() {
						togglePasswordVisibility(pwInput, btn);
					});

					wrapper.appendChild(btn);
				});
			}

			document.addEventListener('DOMContentLoaded', function () {
				// Inisialisasi ikon Lucide (Shadcn Standard)
				if (typeof lucide !== 'undefined') {
					lucide.createIcons();
				}

				// Inisialisasi toggle password visibility otomatis
				initPasswordEyeToggles();
				document.addEventListener('click', function() {
					setTimeout(initPasswordEyeToggles, 100);
				});

				var toggle = document.getElementById('hz-sidebar-toggle');
				var sidebar = document.getElementById('hz-sidebar');
				var backdrop = document.getElementById('hz-sidebar-backdrop');
				if (!toggle || !sidebar || !backdrop) return;

				function closeSidebar() {
					sidebar.classList.remove('hz-sidebar-open');
					backdrop.classList.remove('active');
				}

				toggle.addEventListener('click', function () {
					var isOpen = sidebar.classList.toggle('hz-sidebar-open');
					backdrop.classList.toggle('active', isOpen);
				});

				backdrop.addEventListener('click', closeSidebar);

				window.addEventListener('resize', function () {
					if (window.innerWidth > 768) {
						closeSidebar();
					}
				});
			});
		</script>
	</body>
</html>
