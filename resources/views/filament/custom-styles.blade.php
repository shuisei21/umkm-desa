<style>
    /* =====================================================================
       KOPDES UMKM — Shared Custom Styles for Filament Admin & Seller Panels
       Supports both Light Mode & Dark Mode without relying on uncompiled
       Tailwind utility classes.
       ===================================================================== */

    /* Brand Logo (Sidebar & Login) */
    .kopdes-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        line-height: 1.15;
        text-decoration: none;
    }
    .kopdes-brand-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        padding: 4px 7px;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.14);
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
        letter-spacing: -0.01em;
        color: #14532d;
    }
    .dark .kopdes-brand-title {
        color: #ecfdf5;
    }
    .kopdes-brand-sub {
        font-size: 11px;
        font-weight: 600;
        color: #71717a;
    }
    .dark .kopdes-brand-sub {
        color: #a1a1aa;
    }

    /* Login card & Topbar polish */
    .fi-simple-main {
        border-radius: 1.25rem !important;
        box-shadow: 0 18px 40px -16px rgba(0, 0, 0, 0.25) !important;
    }
    .fi-simple-header {
        gap: 0.75rem;
    }
    .fi-topbar {
        border-top: 3px solid #10b981;
    }

    /* Layout Stack & Grids */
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

    /* Card / Panel */
    .kopdes-card,
    .kopdes-panel {
        border-radius: 16px;
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #e4e4e7;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .dark .kopdes-card,
    .dark .kopdes-panel {
        background: #18181b;
        border-color: rgba(255, 255, 255, 0.09);
    }
    .kopdes-card-header {
        margin-bottom: 16px;
    }
    .kopdes-card-title,
    .kopdes-panel-title {
        font-size: 16px;
        font-weight: 800;
        color: #18181b;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }
    .dark .kopdes-card-title,
    .dark .kopdes-panel-title {
        color: #fafafa;
    }
    .kopdes-card-desc,
    .kopdes-panel-sub {
        font-size: 13px;
        color: #71717a;
        margin: 0;
        line-height: 1.5;
    }
    .dark .kopdes-card-desc,
    .dark .kopdes-panel-sub {
        color: #a1a1aa;
    }
    .kopdes-subhead {
        font-size: 13.5px;
        font-weight: 700;
        color: #27272a;
        margin: 0 0 10px 0;
    }
    .dark .kopdes-subhead {
        color: #e4e4e7;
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
        color: #3f3f46;
    }
    .dark .kopdes-label {
        color: #d4d4d8;
    }
    .kopdes-input,
    .kopdes-textarea,
    .kopdes-select {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 10px 13px;
        font-size: 14px;
        line-height: 1.45;
        color: #18181b;
        background: #ffffff;
        border: 1px solid #d4d4d8;
        border-radius: 10px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .dark .kopdes-input,
    .dark .kopdes-textarea,
    .dark .kopdes-select {
        color: #f4f4f5;
        background: #27272a;
        border-color: #3f3f46;
    }
    .kopdes-input:focus,
    .kopdes-textarea:focus,
    .kopdes-select:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
    }
    .kopdes-textarea {
        resize: vertical;
        min-height: 86px;
    }
    .kopdes-input-code {
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        text-align: center;
        padding: 12px 16px;
    }
    .kopdes-file {
        display: block;
        width: 100%;
        font-size: 13px;
        color: #52525b;
        padding: 8px 10px;
        border: 1px dashed #d4d4d8;
        border-radius: 10px;
        background: #fafafa;
        cursor: pointer;
    }
    .dark .kopdes-file {
        color: #d4d4d8;
        border-color: #3f3f46;
        background: #27272a;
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
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e4e4e7;
        background: #fafafa;
        font-size: 13.5px;
        font-weight: 500;
        color: #27272a;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .dark .kopdes-checkbox-row {
        border-color: #3f3f46;
        background: #27272a;
        color: #f4f4f5;
    }
    .kopdes-checkbox-row:hover {
        border-color: #10b981;
    }
    .kopdes-checkbox-row input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #059669;
        cursor: pointer;
        flex-shrink: 0;
    }
    .kopdes-subbox {
        margin-top: 8px;
        padding: 14px;
        border-radius: 12px;
        border: 1px solid #e4e4e7;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .dark .kopdes-subbox {
        border-color: #3f3f46;
        background: #222226;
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
        flex: 0 0 116px;
    }

    /* Buttons */
    .kopdes-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 10px;
        border: none;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.12s ease, opacity 0.15s ease;
        white-space: nowrap;
    }
    .kopdes-btn:hover {
        transform: translateY(-1px);
    }
    .kopdes-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    .kopdes-btn-amber {
        background: #d97706;
        color: #ffffff;
    }
    .kopdes-btn-amber:hover {
        background: #b45309;
    }
    .kopdes-btn-emerald {
        background: #059669;
        color: #ffffff;
    }
    .kopdes-btn-emerald:hover {
        background: #047857;
    }
    .kopdes-btn-primary {
        background: #f59e0b;
        color: #18181b;
    }
    .kopdes-btn-primary:hover {
        background: #fbbf24;
    }
    .kopdes-btn-ghost {
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.22);
    }
    .kopdes-btn-ghost:hover {
        background: rgba(255, 255, 255, 0.22);
    }
    .kopdes-btn-danger-link {
        background: transparent;
        border: none;
        padding: 4px 10px;
        border-radius: 8px;
        color: #dc2626;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .kopdes-btn-danger-link:hover {
        background: rgba(220, 38, 38, 0.1);
    }
    .kopdes-btn-block {
        width: 100%;
        padding: 13px 20px;
        font-size: 15px;
        font-weight: 800;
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
        border-top: 1px solid #e4e4e7;
        font-size: 13.5px;
        color: #27272a;
    }
    .dark .kopdes-list-item {
        border-top-color: #27272a;
        color: #f4f4f5;
    }
    .kopdes-list-item:first-child {
        border-top: none;
    }
    .kopdes-list-title {
        font-weight: 700;
        color: #18181b;
        margin: 0;
    }
    .dark .kopdes-list-title {
        color: #fafafa;
    }
    .kopdes-list-meta {
        font-size: 12.5px;
        color: #71717a;
        margin: 2px 0 0 0;
    }
    .dark .kopdes-list-meta {
        color: #a1a1aa;
    }
    .kopdes-empty {
        padding: 18px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px dashed #d4d4d8;
        text-align: center;
        font-size: 13.5px;
        color: #71717a;
    }
    .dark .kopdes-empty {
        background: #222226;
        border-color: #3f3f46;
        color: #a1a1aa;
    }

    /* Badges */
    .kopdes-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 10px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .kopdes-badge-amber { background: rgba(245, 158, 11, 0.16); color: #b45309; }
    .dark .kopdes-badge-amber { color: #fbbf24; }
    .kopdes-badge-emerald { background: rgba(16, 185, 129, 0.16); color: #047857; }
    .dark .kopdes-badge-emerald { color: #34d399; }
    .kopdes-badge-sky { background: rgba(14, 165, 233, 0.16); color: #0369a1; }
    .dark .kopdes-badge-sky { color: #38bdf8; }
    .kopdes-badge-red { background: rgba(239, 68, 68, 0.16); color: #b91c1c; }
    .dark .kopdes-badge-red { color: #f87171; }

    /* Alerts & Locked User Rows */
    .kopdes-alert {
        padding: 16px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.5;
        border: 1px solid transparent;
    }
    .kopdes-alert-success {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }
    .dark .kopdes-alert-success {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.3);
        color: #6ee7b7;
    }
    .kopdes-alert-warning {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }
    .dark .kopdes-alert-warning {
        background: rgba(245, 158, 11, 0.12);
        border-color: rgba(245, 158, 11, 0.3);
        color: #fcd34d;
    }
    .kopdes-locked-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px;
        border-radius: 12px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        margin-bottom: 12px;
    }
    .dark .kopdes-locked-row {
        border-color: rgba(239, 68, 68, 0.32);
        background: rgba(239, 68, 68, 0.1);
    }
    .kopdes-locked-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .kopdes-locked-actions .kopdes-input {
        width: 240px;
    }

    /* Tables (Audit Log) */
    .kopdes-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #e4e4e7;
    }
    .dark .kopdes-table-wrap {
        border-color: #27272a;
    }
    .kopdes-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .kopdes-table thead th {
        padding: 11px 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #71717a;
        background: #f8fafc;
        border-bottom: 1px solid #e4e4e7;
        white-space: nowrap;
    }
    .dark .kopdes-table thead th {
        color: #a1a1aa;
        background: #222226;
        border-bottom-color: #27272a;
    }
    .kopdes-table tbody td {
        padding: 11px 14px;
        border-bottom: 1px solid #f4f4f5;
        color: #27272a;
        vertical-align: middle;
    }
    .dark .kopdes-table tbody td {
        border-bottom-color: #27272a;
        color: #e4e4e7;
    }
    .kopdes-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Admin Dashboard Hero Welcome Card */
    .kopdes-hero {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 24px 28px;
        background: linear-gradient(135deg, #064e3b 0%, #0f5132 55%, #1e3a2f 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 28px -14px rgba(6, 78, 59, 0.55);
    }
    .kopdes-hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    .kopdes-hero-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #a7f3d0;
        margin: 0 0 6px 0;
    }
    .kopdes-hero-title {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin: 0 0 6px 0;
    }
    .kopdes-hero-desc {
        font-size: 13.5px;
        line-height: 1.55;
        color: rgba(236, 253, 245, 0.88);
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
        background: #f8fafc;
        border: 1px solid #e4e4e7;
        text-decoration: none;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }
    .dark .kopdes-queue-card {
        background: #222226;
        border-color: rgba(255, 255, 255, 0.08);
    }
    .kopdes-queue-card:hover {
        border-color: #10b981;
        transform: translateY(-1px);
    }
    .kopdes-queue-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .kopdes-queue-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #18181b;
        margin: 0;
    }
    .dark .kopdes-queue-label {
        color: #f4f4f5;
    }
    .kopdes-queue-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        color: #71717a;
        margin: 0;
    }
    .dark .kopdes-queue-foot {
        color: #a1a1aa;
    }
    .kopdes-queue-arrow {
        font-weight: 800;
        color: #10b981;
    }
</style>
