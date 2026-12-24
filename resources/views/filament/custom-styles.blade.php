<style>
    /* =====================================================================
       KOPDES UMKM — Warm Forest & Cream Theme for Filament Admin & Seller
       - Sidebar: #132219 (--hijau), text #F5EEDF (--teks-terang), active #D9A441 (--emas)
       - Page ground: #F5EEDF (--krem)
       - Cards / Forms / Tables / Topbar: #FBF7EF (--permukaan)
       - Primary CTA: #D9A441 (--emas) with #132219 (--hijau) text
       - Primary text & prices on cream: #1C1A15 (--teks), muted #66614F (--redup)
       - Zero decorative animations; optimized for readability and contrast
       ===================================================================== */

    :root {
        --hijau: #132219;
        --hijau-permukaan: #1C3325;
        --krem: #F5EEDF;
        --permukaan: #FBF7EF;
        --emas: #D9A441;
        --emas-hover: #C5912F;
        --terakota: #A84B2F;
        --teks: #1C1A15;
        --teks-terang: #F5EEDF;
        --teks-terang-redup: rgba(245, 238, 223, 0.74);
        --redup: #66614F;
        --garis: rgba(28, 26, 21, 0.12);
        --garis-kuat: rgba(28, 26, 21, 0.22);
        --garis-terang: rgba(245, 238, 223, 0.14);
        --sukses: #235D3A;
        --sukses-latar: rgba(35, 93, 58, 0.12);
        --peringatan: #8C5E14;
        --peringatan-latar: rgba(217, 164, 65, 0.18);
        --bahaya: #9B2C2C;
        --bahaya-latar: rgba(168, 75, 47, 0.13);
        --info: #22546B;
        --info-latar: rgba(34, 84, 107, 0.12);
    }

    /* =====================================================================
       1. Filament Shell: Cream Interior + Forest Green Sidebar
       ===================================================================== */
    html,
    body.fi-body,
    .fi-layout,
    .fi-main-ctn,
    .fi-main,
    .fi-simple-layout {
        background-color: var(--krem) !important;
        color: var(--teks) !important;
    }

    /* Sidebar (Desktop & Mobile Drawer) */
    .fi-sidebar,
    .fi-sidebar-header,
    .fi-sidebar-nav {
        background-color: var(--hijau) !important;
        color: var(--teks-terang) !important;
        border-color: var(--garis-terang) !important;
    }
    .fi-sidebar {
        border-right: 1px solid var(--garis-terang) !important;
    }
    .fi-sidebar-header {
        border-bottom: 1px solid var(--garis-terang) !important;
        box-shadow: none !important;
    }
    .fi-sidebar-close-overlay {
        background-color: rgba(19, 34, 25, 0.55) !important;
    }

    /* Sidebar Collapse / Toggle Icons */
    .fi-sidebar-header button,
    .fi-sidebar-header .fi-icon-btn {
        color: var(--teks-terang-redup) !important;
    }
    .fi-sidebar-header button:hover,
    .fi-sidebar-header .fi-icon-btn:hover {
        color: var(--teks-terang) !important;
        background-color: rgba(245, 238, 223, 0.08) !important;
    }

    /* Sidebar Group Headings */
    .fi-sidebar-group-label,
    .fi-sidebar-group-btn,
    .fi-sidebar-group-button,
    .fi-sidebar-group-dropdown-trigger-btn,
    .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group-collapse-button {
        color: var(--teks-terang-redup) !important;
    }
    .fi-sidebar-group-btn:hover,
    .fi-sidebar-group-collapse-btn:hover,
    .fi-sidebar-group-dropdown-trigger-btn:hover {
        background-color: rgba(245, 238, 223, 0.08) !important;
        color: var(--teks-terang) !important;
    }

    /* Sidebar Navigation Items (Filament v3 & v4) */
    .fi-sidebar-item-btn,
    .fi-sidebar-item-button {
        border-radius: 10px !important;
        color: var(--teks-terang) !important;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .fi-sidebar-item-label {
        color: var(--teks-terang) !important;
        font-weight: 500;
    }
    .fi-sidebar-item-icon {
        color: var(--teks-terang-redup) !important;
    }
    .fi-sidebar-item-btn:hover,
    .fi-sidebar-item-btn:focus-visible,
    .fi-sidebar-item-button:hover,
    .fi-sidebar-item-button:focus-visible {
        background-color: rgba(245, 238, 223, 0.12) !important;
        color: var(--teks-terang) !important;
    }
    .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item-btn:focus-visible .fi-sidebar-item-label,
    .fi-sidebar-item-button:hover .fi-sidebar-item-label,
    .fi-sidebar-item-button:focus-visible .fi-sidebar-item-label {
        color: var(--teks-terang) !important;
    }
    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon,
    .fi-sidebar-item-btn:focus-visible .fi-sidebar-item-icon,
    .fi-sidebar-item-button:hover .fi-sidebar-item-icon,
    .fi-sidebar-item-button:focus-visible .fi-sidebar-item-icon {
        color: var(--emas) !important;
    }

    /* Active Sidebar Navigation Item */
    .fi-sidebar-item-active > .fi-sidebar-item-btn,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    .fi-sidebar-item-active > .fi-sidebar-item-button,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-button,
    .fi-sidebar-item-active > a,
    .fi-sidebar-item.fi-active > a,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:focus-visible {
        background-color: var(--hijau-permukaan) !important;
        box-shadow: inset 3px 0 0 0 var(--emas) !important;
    }
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
        color: var(--emas) !important;
        font-weight: 700;
    }

    /* Sidebar Badges */
    .fi-sidebar .fi-badge {
        background-color: rgba(217, 164, 65, 0.2) !important;
        color: var(--emas) !important;
        --tw-ring-color: rgba(217, 164, 65, 0.35) !important;
    }

    /* Topbar */
    .fi-topbar,
    .fi-topbar > nav {
        background-color: var(--permukaan) !important;
        border-top: 3px solid var(--emas);
        border-bottom: 1px solid var(--garis) !important;
        box-shadow: none !important;
        color: var(--teks) !important;
    }
    .fi-topbar .fi-icon-btn {
        color: var(--teks) !important;
    }

    /* Brand Logo (Adapts automatically between Dark Sidebar and Light Login/Topbar) */
    .kopdes-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        line-height: 1.15;
        text-decoration: none;
    }
    .kopdes-brand-icon {
        height: 34px;
        width: 34px;
        border-radius: 8px;
        display: block;
        flex-shrink: 0;
    }
    .kopdes-brand-text {
        display: flex;
        flex-direction: column;
        text-align: left;
    }
    .kopdes-brand-title {
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: var(--teks);
    }
    .kopdes-brand-sub {
        font-size: 11px;
        font-weight: 600;
        color: var(--redup);
    }
    .fi-sidebar .kopdes-brand-title,
    .fi-sidebar-header .kopdes-brand-title {
        color: var(--teks-terang) !important;
    }
    .fi-sidebar .kopdes-brand-sub,
    .fi-sidebar-header .kopdes-brand-sub {
        color: var(--teks-terang-redup) !important;
    }

    /* Filament Login Card (.fi-simple-main) */
    .fi-simple-main {
        background-color: var(--permukaan) !important;
        border: 1px solid var(--garis) !important;
        border-top: 3px solid var(--emas) !important;
        border-radius: 16px !important;
        box-shadow: 0 18px 42px -24px rgba(19, 34, 25, 0.24) !important;
        color: var(--teks) !important;
    }
    .fi-simple-header {
        gap: 0.75rem;
    }
    .fi-simple-header-heading {
        color: var(--teks) !important;
    }
    .fi-simple-header-subheading {
        color: var(--redup) !important;
    }

    /* Cards, Sections, Widgets, Tables, Modals, Dropdowns */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-modal-window,
    .fi-dropdown-panel,
    .fi-fo-tabs,
    .fi-tabs {
        background-color: var(--permukaan) !important;
        border: 1px solid var(--garis) !important;
        box-shadow: 0 2px 10px -4px rgba(19, 34, 25, 0.05) !important;
        --tw-ring-color: var(--garis) !important;
    }
    .fi-section-header {
        border-color: var(--garis) !important;
    }
    /* Remove outer box/double border around StatsOverviewWidget cards */
    .fi-wi-stats-overview,
    .fi-wi-stats-overview .fi-section,
    .fi-wi-stats-overview .fi-section-content-ctn,
    .fi-wi-stats-overview .fi-section-content,
    .fi-section.fi-section-not-contained {
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        --tw-ring-color: transparent !important;
        padding: 0 !important;
    }
    .fi-wi-stats-overview-stat {
        border-radius: 14px !important;
        transition: border-color 0.15s ease;
    }
    a.fi-wi-stats-overview-stat:hover {
        border-color: var(--emas) !important;
    }
    .fi-header-heading,
    .fi-section-header-heading,
    .fi-wi-stats-overview-stat-value,
    .fi-modal-heading {
        color: var(--teks) !important;
        font-variant-numeric: tabular-nums;
    }
    .fi-header-subheading,
    .fi-section-header-description,
    .fi-wi-stats-overview-stat-label,
    .fi-wi-stats-overview-stat-description,
    .fi-fo-field-wrp-helper-text,
    .fi-breadcrumbs-item-label {
        color: var(--redup) !important;
    }

    /* Filament Tables — Clear Headers & Readable Row Striping */
    .fi-ta-header-toolbar,
    .fi-ta-header,
    .fi-ta-table thead,
    .fi-ta-table thead tr,
    .fi-ta-table thead th,
    .fi-ta-header-cell,
    .fi-ta-actions-header-cell {
        background-color: rgba(245, 238, 223, 0.65) !important;
        border-color: var(--garis) !important;
    }
    .fi-ta-header-cell-label {
        color: var(--redup) !important;
        font-weight: 700 !important;
    }
    .fi-ta-table tbody tr {
        border-color: var(--garis) !important;
    }
    .fi-ta-table tbody tr:nth-child(even) {
        background-color: rgba(245, 238, 223, 0.35);
    }
    .fi-ta-table tbody tr:hover {
        background-color: rgba(217, 164, 65, 0.1) !important;
    }
    .fi-ta-text-item-label {
        color: var(--teks) !important;
        font-variant-numeric: tabular-nums;
    }

    /* Filament Form Inputs */
    .fi-input-wrp {
        background-color: var(--permukaan) !important;
        --tw-ring-color: var(--garis-kuat) !important;
        box-shadow: 0 0 0 1px var(--garis-kuat) !important;
    }
    .fi-input-wrp:focus-within {
        --tw-ring-color: var(--emas) !important;
        box-shadow: 0 0 0 2px var(--emas) !important;
    }
    .fi-input-wrp input,
    .fi-input-wrp textarea,
    .fi-input-wrp select {
        color: var(--teks) !important;
    }
    .fi-fo-field-wrp-label span {
        color: var(--teks) !important;
    }

    /* Filament Primary Buttons — Always Gold (#D9A441) with Forest Green (#132219) Text */
    .fi-btn-color-primary,
    button.fi-btn.fi-color-primary,
    a.fi-btn.fi-color-primary {
        background-color: var(--emas) !important;
        color: var(--hijau) !important;
        --tw-ring-color: transparent !important;
    }
    .fi-btn-color-primary:hover,
    button.fi-btn.fi-color-primary:hover,
    a.fi-btn.fi-color-primary:hover {
        background-color: var(--emas-hover) !important;
    }
    .fi-btn-color-primary .fi-btn-label,
    .fi-btn-color-primary .fi-btn-icon,
    button.fi-btn.fi-color-primary .fi-btn-label,
    button.fi-btn.fi-color-primary .fi-btn-icon,
    a.fi-btn.fi-color-primary .fi-btn-label,
    a.fi-btn.fi-color-primary .fi-btn-icon {
        color: var(--hijau) !important;
    }

    /* Filament Tabs Active */
    .fi-tabs-item-active {
        background-color: rgba(217, 164, 65, 0.16) !important;
    }
    .fi-tabs-item-active .fi-tabs-item-label {
        color: var(--hijau) !important;
        font-weight: 700 !important;
    }

    /* =====================================================================
       2. Shared Custom Page & Widget Utilities (.kopdes-*)
       ===================================================================== */
    .kopdes-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .kopdes-narrow {
        max-width: 640px;
    }
    .kopdes-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .kopdes-grid-2-wide {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }
    .kopdes-col-span-2 {
        grid-column: span 2 / span 2;
    }
    @media (max-width: 768px) {
        .kopdes-grid-2,
        .kopdes-grid-2-wide {
            grid-template-columns: 1fr;
        }
        .kopdes-col-span-2 {
            grid-column: span 1 / span 1;
        }
    }

    /* Cards & Panels */
    .kopdes-card,
    .kopdes-panel {
        border-radius: 14px;
        padding: 22px 24px;
        background: var(--permukaan);
        border: 1px solid var(--garis);
        box-shadow: 0 2px 10px -4px rgba(19, 34, 25, 0.05);
    }
    .kopdes-card-header {
        margin-bottom: 16px;
    }
    .kopdes-card-title,
    .kopdes-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--teks);
        margin: 0 0 4px 0;
        line-height: 1.35;
    }
    .kopdes-card-desc,
    .kopdes-panel-sub {
        font-size: 13.5px;
        color: var(--redup);
        margin: 0;
        line-height: 1.5;
    }
    .kopdes-subhead {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--teks);
        margin: 0 0 10px 0;
    }

    /* Form Controls */
    .kopdes-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .kopdes-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--teks);
    }
    .kopdes-input,
    .kopdes-textarea,
    .kopdes-select {
        display: block;
        width: 100%;
        min-height: 44px;
        box-sizing: border-box;
        padding: 10px 13px;
        font-size: 14px;
        line-height: 1.45;
        color: var(--teks);
        background: var(--permukaan);
        border: 1px solid var(--garis-kuat);
        border-radius: 10px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .kopdes-input:focus,
    .kopdes-textarea:focus,
    .kopdes-select:focus {
        border-color: var(--emas);
        box-shadow: 0 0 0 3px rgba(217, 164, 65, 0.25);
    }
    .kopdes-textarea {
        resize: vertical;
        min-height: 92px;
    }
    .kopdes-input-code {
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        text-align: center;
        padding: 12px 16px;
        font-variant-numeric: tabular-nums;
    }
    .kopdes-file {
        display: block;
        width: 100%;
        font-size: 13px;
        color: var(--redup);
        padding: 10px 12px;
        border: 1px dashed var(--garis-kuat);
        border-radius: 10px;
        background: var(--krem);
        cursor: pointer;
    }
    .kopdes-check-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .kopdes-checkbox-row {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid var(--garis);
        background: var(--krem);
        font-size: 13.5px;
        font-weight: 500;
        color: var(--teks);
        cursor: pointer;
        transition: border-color 0.15s ease;
    }
    .kopdes-checkbox-row:hover {
        border-color: var(--emas);
    }
    .kopdes-checkbox-row input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--hijau);
        cursor: pointer;
        flex-shrink: 0;
    }
    .kopdes-subbox {
        margin-top: 10px;
        padding: 14px;
        border-radius: 12px;
        border: 1px solid var(--garis);
        background: var(--krem);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .kopdes-actions-row {
        margin-top: 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .kopdes-inline-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-bottom: 14px;
    }
    .kopdes-inline-form .kopdes-grow {
        flex: 1 1 180px;
        min-width: 140px;
    }
    .kopdes-inline-form .kopdes-w-fee {
        flex: 0 0 120px;
    }
    .kopdes-inline-form .kopdes-w-time {
        flex: 0 0 124px;
    }

    /* Buttons (Crisp contrast, >=44px touch target, zero decorative movement) */
    .kopdes-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 44px;
        padding: 10px 18px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
        white-space: nowrap;
    }
    .kopdes-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .kopdes-btn-primary,
    .kopdes-btn-amber {
        background: var(--emas);
        color: var(--hijau);
    }
    .kopdes-btn-primary:hover,
    .kopdes-btn-amber:hover {
        background: var(--emas-hover);
    }
    .kopdes-btn-emerald {
        background: var(--hijau);
        color: var(--teks-terang);
    }
    .kopdes-btn-emerald:hover {
        background: var(--hijau-permukaan);
    }
    .kopdes-btn-ghost {
        background: rgba(245, 238, 223, 0.1);
        color: var(--teks-terang);
        border-color: rgba(245, 238, 223, 0.25);
    }
    .kopdes-btn-ghost:hover {
        background: rgba(245, 238, 223, 0.18);
    }
    .kopdes-btn-danger-link {
        background: transparent;
        border: none;
        min-height: 36px;
        padding: 6px 10px;
        border-radius: 8px;
        color: var(--terakota);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .kopdes-btn-danger-link:hover {
        background: var(--bahaya-latar);
    }
    .kopdes-btn-block {
        width: 100%;
        padding: 13px 20px;
        font-size: 15px;
        font-weight: 700;
    }

    /* Lists & Rows */
    .kopdes-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    .kopdes-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 4px;
        border-top: 1px solid var(--garis);
        font-size: 13.5px;
        color: var(--teks);
    }
    .kopdes-list-item:first-child {
        border-top: none;
    }
    .kopdes-list-title {
        font-weight: 700;
        color: var(--teks);
        margin: 0;
    }
    .kopdes-list-meta {
        font-size: 12.5px;
        color: var(--redup);
        margin: 2px 0 0 0;
        font-variant-numeric: tabular-nums;
    }
    .kopdes-empty {
        padding: 18px;
        border-radius: 12px;
        background: var(--krem);
        border: 1px dashed var(--garis-kuat);
        text-align: center;
        font-size: 13.5px;
        color: var(--redup);
    }

    /* Semantic Status Badges (Distinct + High Contrast) */
    .kopdes-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 26px;
        padding: 0 10px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .kopdes-badge-amber { background: var(--peringatan-latar); color: var(--peringatan); }
    .kopdes-badge-emerald { background: var(--sukses-latar); color: var(--sukses); }
    .kopdes-badge-sky { background: var(--info-latar); color: var(--info); }
    .kopdes-badge-red { background: var(--bahaya-latar); color: var(--terakota); }

    /* Alerts & Locked User Rows */
    .kopdes-alert {
        padding: 16px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.5;
        border: 1px solid transparent;
    }
    .kopdes-alert-success {
        background: var(--sukses-latar);
        border-color: rgba(35, 93, 58, 0.28);
        color: var(--sukses);
    }
    .kopdes-alert-warning {
        background: var(--peringatan-latar);
        border-color: rgba(217, 164, 65, 0.45);
        color: var(--peringatan);
    }
    .kopdes-locked-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px;
        border-radius: 12px;
        border: 1px solid rgba(168, 75, 47, 0.35);
        background: var(--bahaya-latar);
        margin-bottom: 12px;
    }
    .kopdes-locked-name {
        font-size: 15px;
    }
    .kopdes-locked-email {
        font-weight: 500;
        font-size: 13px;
        color: var(--redup);
    }
    .kopdes-locked-meta {
        color: var(--terakota);
        font-weight: 600;
    }
    .kopdes-locked-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .kopdes-locked-actions .kopdes-input {
        width: 250px;
    }

    /* Tables (Audit Log) */
    .kopdes-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid var(--garis);
    }
    .kopdes-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .kopdes-table thead th {
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 700;
        color: var(--redup);
        background: rgba(245, 238, 223, 0.72);
        border-bottom: 1px solid var(--garis);
        white-space: nowrap;
    }
    .kopdes-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--garis);
        color: var(--teks);
        vertical-align: middle;
    }
    .kopdes-table tbody tr:nth-child(even) {
        background: rgba(245, 238, 223, 0.35);
    }
    .kopdes-table tbody tr:last-child td {
        border-bottom: none;
    }
    .kopdes-td-mono {
        white-space: nowrap;
        font-size: 12.5px;
        font-variant-numeric: tabular-nums;
        color: var(--redup);
    }
    .kopdes-td-strong {
        font-weight: 700;
        color: var(--teks);
    }
    .kopdes-td-muted {
        font-size: 12.5px;
        color: var(--redup);
    }
    .kopdes-td-empty {
        text-align: center;
        color: var(--redup);
        padding: 20px;
    }

    /* Admin Dashboard Welcome Banner (Solid Forest Green) */
    .kopdes-hero {
        position: relative;
        border-radius: 14px;
        padding: 24px 28px;
        background: var(--hijau);
        color: var(--teks-terang);
        border: 1px solid var(--garis-terang);
        border-top: 3px solid var(--emas);
    }
    .kopdes-hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    .kopdes-hero-date {
        font-size: 13px;
        font-weight: 600;
        color: var(--emas);
        margin: 0 0 6px 0;
    }
    .kopdes-hero-title {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: var(--teks-terang);
        margin: 0 0 6px 0;
        line-height: 1.25;
    }
    .kopdes-hero-desc {
        font-size: 14px;
        line-height: 1.55;
        color: var(--teks-terang-redup);
        margin: 0;
        max-width: 580px;
    }
    .kopdes-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Admin Action Queue Grid */
    .kopdes-queue-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    @media (max-width: 1024px) {
        .kopdes-queue-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 640px) {
        .kopdes-queue-grid {
            grid-template-columns: 1fr;
        }
    }
    .kopdes-queue-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 16px;
        border-radius: 12px;
        background: var(--krem);
        border: 1px solid var(--garis);
        text-decoration: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .kopdes-queue-card:hover {
        border-color: var(--emas);
        background: var(--permukaan);
    }
    .kopdes-queue-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .kopdes-queue-label {
        font-size: 14px;
        font-weight: 700;
        color: var(--teks);
        margin: 0;
    }
    .kopdes-queue-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        color: var(--redup);
        margin: 0;
    }
    .kopdes-queue-link {
        font-weight: 700;
        color: var(--hijau);
    }

    /* Seller Dashboard Extensions (3-col Action Grid, Checklist, Ranked Lists, Empty Card) */
    .kopdes-queue-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    @media (max-width: 768px) {
        .kopdes-queue-grid-3 {
            grid-template-columns: 1fr;
        }
    }
    .kopdes-checklist {
        margin-top: 16px;
        padding: 18px 20px;
        border-radius: 14px;
        background: var(--permukaan);
        border: 1px solid var(--garis);
    }
    .kopdes-checklist-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }
    .kopdes-checklist-items {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    @media (max-width: 768px) {
        .kopdes-checklist-items {
            grid-template-columns: 1fr;
        }
    }
    .kopdes-check-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: var(--krem);
        border: 1px solid var(--garis);
        text-decoration: none;
        color: var(--teks);
        transition: border-color 0.15s ease;
    }
    .kopdes-check-item:hover {
        border-color: var(--emas);
    }
    .kopdes-check-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .kopdes-check-dot-done {
        background: var(--sukses-latar);
        color: var(--sukses);
    }
    .kopdes-check-dot-todo {
        background: var(--peringatan-latar);
        color: var(--peringatan);
    }
    .kopdes-empty-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        height: 100%;
    }
    .kopdes-panel-head-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .kopdes-panel-link {
        font-size: 13px;
        font-weight: 700;
        color: var(--hijau);
        text-decoration: none;
    }
    .kopdes-panel-link:hover {
        text-decoration: underline;
    }
    .kopdes-rank-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 8px;
        background: var(--krem);
        border: 1px solid var(--garis);
        color: var(--redup);
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        font-variant-numeric: tabular-nums;
    }
    .kopdes-list-item-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 6px;
        border-top: 1px solid var(--garis);
        text-decoration: none;
        color: var(--teks);
        border-radius: 8px;
        transition: background-color 0.15s ease;
    }
    .kopdes-list-item-link:first-child {
        border-top: none;
    }
    .kopdes-list-item-link:hover {
        background: rgba(217, 164, 65, 0.08);
    }
    .kopdes-price-tabular {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--teks);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Circular User Avatars (Profile, Dashboards, Admin Users Table) */
    .kopdes-hero-user {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .kopdes-avatar-editor {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
    }
    .kopdes-avatar-preview-wrap {
        position: relative;
        flex-shrink: 0;
    }
    .kopdes-avatar-controls {
        flex: 1 1 240px;
    }
    .kopdes-avatar-cell {
        display: inline-flex;
        align-items: center;
        padding: 4px 0;
    }
    .kopdes-avatar-sm,
    .kopdes-avatar-md,
    .kopdes-avatar-lg {
        border-radius: 9999px;
        object-fit: cover;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid var(--garis-kuat);
        background: var(--krem);
    }
    .kopdes-avatar-sm {
        width: 36px;
        height: 36px;
        font-size: 12px;
        font-weight: 700;
    }
    .kopdes-avatar-md {
        width: 54px;
        height: 54px;
        font-size: 18px;
        font-weight: 700;
    }
    .kopdes-avatar-lg {
        width: 104px;
        height: 104px;
        font-size: 32px;
        font-weight: 700;
    }
    .kopdes-avatar-initials {
        background: var(--hijau);
        color: var(--emas);
        user-select: none;
    }
    .kopdes-avatar-ring-gold {
        border: 2px solid var(--emas);
    }
    .kopdes-avatar-tag {
        position: absolute;
        left: 50%;
        bottom: -6px;
        transform: translateX(-50%);
        background: var(--emas);
        color: var(--hijau);
        font-size: 11px;
        font-weight: 800;
        padding: 2px 10px;
        border-radius: 9999px;
        white-space: nowrap;
    }
</style>
