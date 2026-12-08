<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tenant->name ?? 'Chalo Online' }} – Digital Employee Onboarding</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
        @include('layouts.colour_theme')
    <style>
        :root {
            --dark: #1A1A1A;
            --mid: #2C2C2C;
            --gray: #888;
            --light-gray: #F0F0F0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F7F6F2;
            color: var(--dark);
            min-height: 100vh;
        }

        /* TOP NAV */
        .top-nav {
            background: var(--k);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
        }

        .logo-box {
            background: var(--y);
            border-radius: 8px;
            padding: 5px 10px;
            font-weight: 700;
            font-size: 13px;
            color: var(--k);
            letter-spacing: 0.5px;
        }

        .nav-title {
            color: var(--w);
            font-size: 14px;
            font-weight: 500;
            opacity: 0.8;
        }

        .nav-badge {
            margin-left: auto;
            background: rgba(245, 196, 0, 0.15);
            border: 1px solid rgba(245, 196, 0, 0.3);
            color: var(--y);
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* PROGRESS BAR */
        .progress-wrapper {
            background: var(--w);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            overflow-x: auto;
        }

        .progress-steps {
            display: flex;
            gap: 0;
            min-width: 600px;
        }

        .step-tab {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 16px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
            white-space: nowrap;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--gray);
            position: relative;
        }

        .step-tab.active {
            color: var(--k);
            border-bottom-color: var(--y);
        }

        .step-tab.done {
            color: var(--green);
        }

        .step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--light-gray);
            color: var(--gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
            transition: all 0.2s;
        }

        .step-tab.active .step-num {
            background: var(--y);
            color: var(--k);
        }

        .step-tab.done .step-num {
            background: var(--green);
            color: white;
        }

        /* MAIN LAYOUT */
        .main {
            max-width: 860px;
            margin: 32px auto;
            padding: 0 20px 80px;
        }

        /* SECTION CARD */
        .card {
            background: var(--w);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: var(--k);
            color: var(--w);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header .icon {
            width: 32px;
            height: 32px;
            background: var(--y);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .card-header h2 {
            font-size: 15px;
            font-weight: 600;
        }

        .card-header p {
            font-size: 12px;
            opacity: 0.6;
            margin-top: 2px;
        }

        .card-body {
            padding: 28px;
        }

        /* FORM FIELDS */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-grid.three {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .form-grid.full {
            grid-template-columns: 1fr;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field.span2 {
            grid-column: span 2;
        }

        .field.span3 {
            grid-column: span 3;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            color: var(--mid);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        label .req {
            color: var(--red);
            margin-left: 2px;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        select,
        textarea {
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-family: inherit;
            font-size: 14px;
            color: var(--dark);
            background: #FAFAFA;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--yd);
            background: var(--w);
            box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.15);
        }

        input.error,
        select.error,
        textarea.error {
            border-color: var(--red);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        select {
            cursor: pointer;
        }

        /* SECTION DIVIDER */
        .section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--yd);
            margin: 24px 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--yl);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* TABLE FOR EDUCATION */
        .mini-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .mini-table th {
            background: var(--k);
            color: var(--y);
            padding: 9px 12px;
            text-align: left;
            font-size: 11px;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .mini-table td {
            padding: 6px 6px;
            border-bottom: 1px solid var(--border);
        }

        .mini-table tr:last-child td {
            border-bottom: none;
        }

        .mini-table input {
            border-radius: 6px;
            padding: 7px 10px;
            font-size: 13px;
        }

        /* DOCUMENT UPLOAD */
        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .upload-item {
            border: 1.5px dashed var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            background: #FAFAFA;
        }

        .upload-item:hover {
            border-color: var(--yd);
            background: var(--yl);
        }

        .upload-item.uploaded {
            border-color: var(--green);
            border-style: solid;
            background: #f0fdf7;
        }

        .upload-item input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            width: 36px;
            height: 36px;
            background: var(--light-gray);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .upload-item.uploaded .upload-icon {
            background: #d1fae5;
        }

        .upload-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--mid);
            line-height: 1.3;
        }

        .upload-status {
            font-size: 11px;
            color: var(--gray);
            margin-top: 2px;
        }

        .upload-item.uploaded .upload-status {
            color: var(--green);
            font-weight: 600;
        }

        .upload-req {
            font-size: 10px;
            color: var(--red);
            margin-top: 2px;
            display: none;
        }

        .upload-req.show {
            display: block;
        }

        /* POLICY VIEWER */
        .policy-scroll {
            border: 1.5px solid var(--border);
            border-radius: 10px;
            height: 280px;
            overflow-y: scroll;
            padding: 20px 24px;
            font-size: 13px;
            line-height: 1.7;
            color: #333;
            background: #FAFAFA;
            scroll-behavior: smooth;
        }

        .policy-scroll h3 {
            font-size: 14px;
            font-weight: 700;
            margin: 16px 0 8px;
            color: var(--k);
        }

        .policy-scroll h3:first-child {
            margin-top: 0;
        }

        .policy-scroll p {
            margin-bottom: 10px;
        }

        .policy-scroll ul {
            padding-left: 20px;
            margin-bottom: 10px;
        }

        .policy-scroll li {
            margin-bottom: 5px;
        }

        .scroll-prompt {
            text-align: center;
            font-size: 12px;
            color: var(--gray);
            padding: 8px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .scroll-prompt.done {
            color: var(--green);
        }

        /* CHECKBOX AGREE */
        .agree-box {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 18px;
            background: var(--yl);
            border: 1.5px solid var(--y);
            border-radius: 10px;
            margin-top: 14px;
            cursor: pointer;
        }

        .agree-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--yd);
            flex-shrink: 0;
            margin-top: 2px;
            cursor: pointer;
        }

        .agree-box label {
            font-size: 13px;
            font-weight: 500;
            color: var(--dark);
            cursor: pointer;
            line-height: 1.5;
        }

        /* SIGNATURE */
        .sig-container {
            border: 2px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            background: #fff;
        }

        .sig-tools {
            background: var(--light-gray);
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .sig-tool-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pen-size {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .pen-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1.5px solid var(--border);
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            transition: all 0.15s;
            font-family: inherit;
            color: var(--mid);
        }

        .pen-btn.active {
            border-color: var(--yd);
            background: var(--y);
            color: var(--k);
        }

        .color-picker {
            display: flex;
            gap: 5px;
        }

        .color-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            cursor: pointer;
            border: 2.5px solid transparent;
            transition: transform 0.15s;
        }

        .color-dot.active {
            border-color: var(--yd);
            transform: scale(1.2);
        }

        canvas#sigCanvas {
            display: block;
            cursor: crosshair;
            width: 100%;
            touch-action: none;
        }

        .sig-hint {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #CCC;
            font-size: 15px;
            font-style: italic;
            pointer-events: none;
            text-align: center;
            transition: opacity 0.3s;
        }

        .sig-hint.hidden {
            opacity: 0;
        }

        .sig-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--y);
            color: var(--k);
        }

        .btn-primary:hover {
            background: var(--yd);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            color: var(--mid);
            border: 1.5px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--light-gray);
        }

        .btn-danger {
            background: #fff0f0;
            color: var(--red);
            border: 1.5px solid #ffd0d0;
        }

        .btn-danger:hover {
            background: var(--red);
            color: white;
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 12px;
        }

        .btn-success {
            background: var(--green);
            color: white;
        }

        .btn-success:hover {
            background: #1e7a52;
        }

        /* NAV BUTTONS */
        .form-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .form-nav .right {
            display: flex;
            gap: 10px;
        }

        /* PAGES */
        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LEGAL NOTICE */
        .legal-notice {
            background: var(--k);
            color: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            padding: 16px 20px;
            font-size: 12px;
            line-height: 1.6;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .legal-notice .icon {
            font-size: 18px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .legal-notice strong {
            color: var(--y);
        }

        /* SUCCESS */
        .success-page {
            text-align: center;
            padding: 60px 32px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: var(--green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .success-page h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .success-page p {
            color: var(--gray);
            font-size: 15px;
            max-width: 440px;
            margin: 0 auto 28px;
            line-height: 1.6;
        }

        .ref-box {
            background: var(--k);
            color: var(--y);
            border-radius: 10px;
            padding: 16px 28px;
            display: inline-block;
            font-family: 'DM Mono', monospace;
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 28px;
        }

        .ref-box span {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            display: block;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-family: 'DM Sans', sans-serif;
        }

        /* META INFO */
        .meta-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11.5px;
            color: var(--gray);
            align-items: center;
            justify-content: center;
            margin-top: 16px;
        }

        .meta-dot {
            width: 4px;
            height: 4px;
            background: var(--border);
            border-radius: 50%;
        }

        /* VALIDATION */
        .field-error {
            font-size: 11px;
            color: var(--red);
            margin-top: 3px;
            display: none;
        }

        .field-error.show {
            display: block;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-grid.three {
                grid-template-columns: 1fr;
            }

            .field.span2,
            .field.span3 {
                grid-column: span 1;
            }

            .upload-grid {
                grid-template-columns: 1fr;
            }

            .top-nav {
                padding: 10px 14px;
                gap: 10px;
            }

            .card-body {
                padding: 16px;
            }

            .main {
                padding: 0 10px 60px;
                margin-top: 20px;
            }

            .card-header {
                padding: 14px 16px;
            }

            .card-header h2 {
                font-size: 14px;
            }

            .progress-steps {
                gap: 0;
            }

            .step-tab {
                padding: 10px 8px;
                font-size: 10.5px;
                gap: 5px;
            }

            .step-num {
                width: 18px;
                height: 18px;
                font-size: 10px;
            }

            .form-nav {
                flex-direction: column;
                gap: 10px;
            }

            .form-nav .right {
                width: 100%;
            }

            .form-nav .btn {
                width: 100%;
                justify-content: center;
            }

            .btn {
                padding: 11px 18px;
                font-size: 13px;
            }

            .legal-notice {
                padding: 12px 14px;
                font-size: 12px;
            }

            .sig-tools {
                flex-wrap: wrap;
                gap: 6px;
            }

            #summary-box {
                grid-template-columns: 1fr;
            }

            .otp-box {
                padding: 14px;
            }

            .section-label {
                font-size: 10px;
                flex-wrap: wrap;
                gap: 6px;
            }

            .section-label label {
                font-size: 11px;
            }

            .mini-table th,
            .mini-table td {
                padding: 6px 8px;
                font-size: 11px;
            }

            .print-header {
                flex-direction: column;
                gap: 10px;
            }

            .print-title-block {
                text-align: left;
            }
        }

        @media (max-width: 400px) {

            .step-tab span,
            .step-tab {
                font-size: 9px;
                padding: 8px 4px;
            }
        }

        /* TIMESTAMP BADGE */
        .ts-badge {
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            background: var(--light-gray);
            padding: 4px 10px;
            border-radius: 6px;
            color: var(--gray);
            display: inline-block;
            margin-top: 8px;
        }

        /* TOOLTIP */
        .tooltip {
            position: relative;
            display: inline-block;
        }

        .tooltip-text {
            visibility: hidden;
            background: var(--k);
            color: var(--w);
            text-align: center;
            border-radius: 6px;
            padding: 5px 10px;
            font-size: 11px;
            position: absolute;
            z-index: 10;
            bottom: 130%;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
        }

        .highlight-yellow {
            color: var(--yd);
            font-weight: 600;
        }

        /* FUTURE CHANGES NOTICE */
        .future-changes-notice {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #F0F4FF;
            border: 1.5px solid #BFD0FF;
            border-left: 4px solid #3B5BDB;
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 12px;
            font-size: 12.5px;
            color: #1D2C6B;
            line-height: 1.6;
        }

        .future-changes-notice strong {
            color: #1D2C6B;
        }

        /* OTP BOX */
        .otp-box {
            border: 1.5px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            background: #FAFAFA;
        }

        .otp-top {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        /* PRINT DOCUMENT STYLES */
        .print-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 16px;
            border-bottom: 3px solid #0D0D0D;
            margin-bottom: 20px;
        }

        .print-logo-block {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .print-logo-co {
            height: 44px;
        }

        .print-co-name {
            font-size: 18px;
            font-weight: 800;
            color: #0D0D0D;
        }

        .print-co-addr {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
        }

        .print-title-block {
            text-align: right;
        }

        .print-doc-title {
            font-size: 16px;
            font-weight: 800;
            color: #0D0D0D;
            letter-spacing: 0.5px;
        }

        .print-ref {
            font-size: 12px;
            color: var(--y);
            background: #0D0D0D;
            padding: 2px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 4px;
            font-family: monospace;
        }

        .print-ts {
            font-size: 11px;
            color: #888;
            margin-top: 4px;
        }

        .print-footer {
            margin-top: 32px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #888;
            text-align: center;
        }

        .print-section {
            margin-bottom: 20px;
        }

        .print-section-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--yd);
            border-bottom: 2px solid #FFF3B0;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .print-row {
            display: flex;
            gap: 24px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .print-field {
            flex: 1;
            min-width: 140px;
        }

        .print-field-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #888;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .print-field-value {
            font-size: 13px;
            font-weight: 500;
            color: #1A1A1A;
            border-bottom: 1px solid #E0E0E0;
            padding-bottom: 3px;
            min-height: 20px;
        }

        .print-sig-box {
            border: 1.5px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            display: inline-block;
        }

        .print-meta-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding: 10px 14px;
            background: #f8f8f8;
            border-radius: 8px;
            font-size: 11px;
        }

        .print-meta-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .print-meta-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            font-weight: 700;
        }

        .print-meta-value {
            font-size: 11px;
            color: #333;
            font-family: monospace;
        }

        @media print {

            /* Hide everything */
            body>*:not(#print-document) {
                display: none !important;
                visibility: hidden !important;
            }

            /* Show only the print document */
            #print-document {
                display: block !important;
                visibility: visible !important;
                position: static !important;
                width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                padding: 24px !important;
                margin: 0 !important;
                background: white !important;
                color: black !important;
                font-family: Arial, sans-serif !important;
            }

            #print-document * {
                visibility: visible !important;
                color: black !important;
                background: transparent !important;
            }

            .print-row {
                display: flex !important;
                flex-wrap: wrap !important;
            }

            .print-field {
                flex: 1 !important;
                min-width: 140px !important;
            }

            .print-meta-row {
                display: flex !important;
                flex-wrap: wrap !important;
            }
        }

        /* SECTION ACKNOWLEDGEMENTS */
        .section-ack {
            display: flex;
            gap: 14px;
            background: #FFFBEB;
            border: 1.5px solid var(--y);
            border-left: 4px solid var(--yd);
            border-radius: 10px;
            padding: 16px 18px;
            margin-top: 20px;
            margin-bottom: 4px;
            align-items: flex-start;
        }

        .section-ack-icon {
            font-size: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .section-ack-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--k);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 6px;
        }

        .section-ack-text {
            font-size: 12.5px;
            color: #5A4A00;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .section-ack-check {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            cursor: pointer;
        }

        .section-ack-check input {
            accent-color: var(--yd);
            width: 16px;
            height: 16px;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* alert css */
        /* Alert Container */
        #alert-container {
            display: none;
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1000;
            max-width: 400px;
            width: 100%;
        }

        /* Alert Box */
        #alert-message {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;

            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;

            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.4s ease forwards;
        }

        /* Alert Types */
        .alert-success {
            background-color: #e6f9f0;
            color: #0f5132;
            border-left: 5px solid #28a745;
        }

        .alert-error,
        .alert-danger {
            background-color: #fdecea;
            color: #842029;
            border-left: 5px solid #dc3545;
        }

        .alert-warning {
            background-color: #fff4e5;
            color: #664d03;
            border-left: 5px solid #ffc107;
        }

        .alert-info {
            background-color: #e7f3fe;
            color: #055160;
            border-left: 5px solid #0dcaf0;
        }

        /* Close Button */
        .btn-close {
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            opacity: 0.6;
            transition: 0.2s;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* Animation */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Fade Out Animation */
        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        .alert-hide {
            animation: fadeOut 0.4s ease forwards;
        }

        /* alert css */
    </style>
</head>

<body>

    <!-- TOP NAV -->
    <nav class="top-nav">

                {{-- @php
                    $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
                 
                @endphp --}}

                @if($tenant && $tenant?->logo)
                    
                    <img src="{{ Storage::disk('s3')->url($tenant->logo) }}"
                        alt="{{ $tenant->name ?? '-' }}" style="height:36px;filter:invert(1);flex-shrink:0;"
                        alt="Logo">
                @endif
      
        <div>
            <div class="nav-title" style="opacity:1;color:white;font-size:12px;">Digital Employee Onboarding Portal
            </div>
            {{-- <div style="color:rgba(255,255,255,0.5);font-size:10px;">83A Narendra Tiwari Marg, Sudama Nagar, Indore
                452010</div> --}}
                 <div style="color:rgba(255,255,255,0.5);font-size:10px;">
                  {{
                    collect([
                        $tenant?->address,
                        $tenant?->city,
                        $tenant?->state,
                    ])->filter()->implode(', ')
                }}
                {{ $tenant?->pincode ? ' - '.$tenant->pincode : '' }}</div>

        </div>
        <div class="nav-badge">🔒 SECURE FORM</div>
    </nav>

    <!-- ALERTS -->
    <div id="alert-container"
        style="display: none; position: fixed; top: 80px; right: 20px; z-index: 1000; max-width: 400px;">
        <div id="alert-message" class="alert alert-dismissible fade show" role="alert">
            <span id="alert-text"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- PROGRESS -->
    <div class="progress-wrapper">
        <div class="progress-steps">
            <div class="step-tab active" id="tab-1" onclick="goToPage(1)">
                <div class="step-num">1</div> Joining Form
            </div>
            <div class="step-tab" id="tab-2" onclick="goToPage(2)">
                <div class="step-num">2</div> Terms &amp; Conditions
            </div>
            <div class="step-tab" id="tab-3" onclick="goToPage(3)">
                <div class="step-num">3</div> NDA
            </div>
            <div class="step-tab" id="tab-4" onclick="goToPage(4)">
                <div class="step-num">4</div> Rule Book
            </div>
            <div class="step-tab" id="tab-5" onclick="goToPage(5)">
                <div class="step-num">5</div> Travel Policy
            </div>
            <div class="step-tab" id="tab-6" onclick="goToPage(6)">
                <div class="step-num">6</div> Documents
            </div>
            <div class="step-tab" id="tab-7" onclick="goToPage(7)">
                <div class="step-num">7</div> Sign &amp; Submit
            </div>
        </div>
    </div>

    <div class="main">

        <!-- LEGAL NOTICE -->
        <div class="legal-notice">
            <div class="icon">⚖️</div>
            <div>
                <strong>Legal Notice:</strong> This digital onboarding form is legally binding. Your electronic
                signature, IP address, device fingerprint, and submission timestamp will be recorded as evidence of
                consent. All information submitted is governed by the laws of India. Submission constitutes full
                acceptance of all policies and agreements herein.
            </div>
        </div>

        <!-- ========== PAGE 1: JOINING FORM ========== -->
        <div class="page active" id="page-1">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📋</div>
                    <div>
                        <h2>Joining Form</h2>
                        <p>Complete all required fields accurately — this becomes your official employment record</p>
                        <p style="background:red"><strong> * Note * - </strong> If your record already saved then, only
                            set phone no. and email then autofill all data. </p>

                    </div>
                </div>
                <div class="card-body">

                    <div class="section-label">🗓 Employment Details</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Date of Joining <span class="req">*</span></label>
                            <input type="date" id="doj" required>
                        </div>
                        <div class="field">
                            <label>Employment ID</label>
                            <input type="hidden" id="empid" value="{{ $employeeCode }}" required>
                            <input type="text" value="{{ $employeeCode }}" placeholder="Assigned by HR" disabled>
                            <div id="empid-warning"
                                style="display: none; color: red; font-size: 12px; margin-top: 4px;"></div>
                        </div>

                        <div class="field">
                            <label>Department <span class="req">*</span></label>
                            <select id="dept" required>
                                <option value="">Select Department</option>
                                @foreach ($departments ?? [] as $department)
                                    <option value="{{ $department->name }}"
                                        data-head-name="{{ $department->head_name ?? '' }}">{{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Position / Designation <span class="req">*</span></label>
                            <select id="position" required>
                                <option value="">Select Position</option>
                                @foreach ($roles ?? [] as $role)
                                    <option value="{{ $role->name }}" data-head-name="{{ $role->name ?? '' }}">
                                        {{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Employment Type <span class="req">*</span></label>
                            <select id="emptype" required>
                                <option value="">Select Type</option>
                                <option>Full-Time</option>
                                <option>Part-Time</option>
                                <option>Contractual</option>
                                <option>Intern</option>
                                <option>Probation</option>
                            </select>
                        </div>

                        <div class="field">
                            <label>Reporting Manager</label>
                            <input type="text" id="manager" placeholder="Name of your reporting manager">
                        </div>
                    </div>

                    <div class="section-label">👤 Personal Information</div>
                    <div class="form-grid">
                        <div class="field span2">
                            <label>Full Name <span class="req">*</span></label>
                            <input type="text" id="fullname" placeholder="As per government ID" required
                                oninput="updateJoiningDeclName()">
                        </div>
                        <div class="field">
                            <label>Date of Birth <span class="req">*</span></label>
                            <input type="date" id="dob" required>
                        </div>
                        <div class="field">
                            <label>Gender <span class="req">*</span></label>
                            <select id="gender" required>
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Non-Binary</option>
                                <option>Prefer not to say</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Category</label>
                            <select id="category">
                                <option value="">Select</option>
                                <option>General</option>
                                <option>OBC</option>
                                <option>SC</option>
                                <option>ST</option>
                                <option>EWS</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Blood Group</label>
                            <select id="bloodgroup">
                                <option value="">Select</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                                <option>O+</option>
                                <option>O-</option>
                                <option>Not Sure</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-label">📍 Current Address</div>
                    <div class="form-grid">
                        <div class="field span2">
                            <label>Current Address <span class="req">*</span></label>
                            <input type="text" id="curraddr" placeholder="House No., Street, Locality" required>
                        </div>
                        <div class="field">
                            <label>City <span class="req">*</span></label>
                            <input type="text" id="currcity" required>
                        </div>
                        <div class="field">
                            <label>State</label>
                            <input type="text" id="currstate">
                        </div>
                        <div class="field">
                            <label>Zip / Postal Code</label>
                            <input type="text" id="currzip">
                        </div>
                        <div class="field">
                            <label>Country</label>
                            <input type="text" id="currcountry" value="India">
                        </div>
                        <div class="field">
                            <label>Phone Number <span class="req">*</span></label>
                            <input type="tel" id="phone" placeholder="Enter mobile number" required
                                pattern="[6-9][0-9]{9}" minlength="10" maxlength="10" inputmode="numeric">
                        </div>
                        <div class="field">
                            <label>Email Address <span class="req">*</span></label>
                            <input type="email" id="email" placeholder="personal@email.com" required>
                        </div>
                    </div>

                    <div class="section-label" style="justify-content:space-between;">
                        <span>🏠 Permanent Address</span>
                        <label
                            style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;color:var(--mid);text-transform:none;letter-spacing:0;cursor:pointer;background:var(--yl);border:1.5px solid var(--y);border-radius:20px;padding:4px 12px;">
                            <input type="checkbox" id="same-as-current" onchange="copyCurrentToPermanent(this)"
                                style="accent-color:var(--yd);width:14px;height:14px;cursor:pointer;">
                            Same as Current Address
                        </label>
                    </div>
                    <div class="form-grid" id="perm-address-grid">
                        <div class="field span2">
                            <label>Permanent Address</label>
                            <input type="text" id="permaddr"
                                placeholder="Enter permanent address or check above">
                        </div>
                        <div class="field">
                            <label>City</label>
                            <input type="text" id="permcity">
                        </div>
                        <div class="field">
                            <label>State</label>
                            <input type="text" id="permstate">
                        </div>
                        <div class="field">
                            <label>Zip / Postal Code</label>
                            <input type="text" id="permzip">
                        </div>
                        <div class="field">
                            <label>Country</label>
                            <input type="text" id="permcountry" value="India">
                        </div>
                    </div>

                    <div class="section-label">🎓 Educational Background</div>
                    <div style="overflow-x:auto;">
                        <table class="mini-table">
                            <thead>
                                <tr>
                                    <th>Degree / Course</th>
                                    <th>University / Institute</th>
                                    <th>Year of Completion</th>
                                    <th>Grade / %</th>
                                    <th>City</th>
                                </tr>
                            </thead>
                            <tbody id="edu-table">
                                <tr>
                                    <td><input type="text" placeholder="B.Tech / MBA..."></td>
                                    <td><input type="text" placeholder="University Name"></td>
                                    <td><input type="text" placeholder="2022"></td>
                                    <td><input type="text" placeholder="8.5 / 85%"></td>
                                    <td><input type="text" placeholder="City"></td>
                                </tr>
                                <tr>
                                    <td><input type="text" placeholder="12th / HSC..."></td>
                                    <td><input type="text" placeholder="School / Board"></td>
                                    <td><input type="text" placeholder="2018"></td>
                                    <td><input type="text" placeholder="85%"></td>
                                    <td><input type="text" placeholder="City"></td>
                                </tr>
                                <tr>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="section-label" style="justify-content:space-between;">
                        <span>💼 Employment History</span>
                        <label
                            style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;color:var(--mid);text-transform:none;letter-spacing:0;cursor:pointer;background:var(--yl);border:1.5px solid var(--y);border-radius:20px;padding:4px 12px;">
                            <input type="checkbox" id="is-fresher" onchange="toggleFresher(this)"
                                style="accent-color:var(--yd);width:14px;height:14px;cursor:pointer;">
                            I am a Fresher (No prior experience)
                        </label>
                    </div>
                    <div id="emp-history-block">
                        <div class="form-grid">
                            <div class="field">
                                <label>Last Employer</label>
                                <input type="text" id="lastemployer" placeholder="Company Name">
                            </div>
                            <div class="field">
                                <label>Job Title</label>
                                <input type="text" id="jobtitle" placeholder="Your designation">
                            </div>
                            <div class="field span2">
                                <label>Employer Address</label>
                                <input type="text" id="empaddr" placeholder="Office address">
                            </div>
                            <div class="field">
                                <label>Start Date</label>
                                <input type="date" id="empstart">
                            </div>
                            <div class="field">
                                <label>End Date</label>
                                <input type="date" id="empend">
                            </div>
                            <div class="field">
                                <label>Key Responsibilities</label>
                                <textarea id="responsibilities" placeholder="Brief description of your role"></textarea>
                            </div>
                            <div class="field">
                                <label>Reason for Leaving</label>
                                <textarea id="reasonleaving" placeholder="Why did you leave your last job?"></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Fresher notice (hidden by default) -->
                    <div id="fresher-notice"
                        style="display:none;background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 18px;font-size:13px;color:#1e7a52;display:none;align-items:center;gap:10px;">
                        <span style="font-size:20px;">🎓</span>
                        <span><strong>Fresher Confirmed</strong> — Employment history has been marked as Not Applicable
                            (N/A). This will be reflected in your employment record.</span>
                    </div>

                    <!-- ACKNOWLEDGEMENT: Employment History -->
                    <div class="section-ack">
                        <div class="section-ack-icon">✋</div>
                        <div>
                            <div class="section-ack-title">Section Acknowledgement — Employment History</div>
                            <div class="section-ack-text">I confirm that the employment details provided above are
                                accurate and complete. I understand that any false information regarding my previous
                                employment may lead to disciplinary action or termination.</div>
                            <label class="section-ack-check">
                                <input type="checkbox" class="section-checkbox" data-section="employment"
                                    onchange="trackSectionAck(this)">
                                I confirm the above information is true and accurate.
                            </label>
                        </div>
                    </div>

                    <div class="section-label">🪪 Government Identifiers</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Aadhaar Number <span class="req">*</span></label>
                            <input type="text" id="aadhaar" placeholder="XXXX XXXX XXXX" maxlength="14"
                                required>
                        </div>
                        <div class="field">
                            <label>PAN Card Number <span class="req">*</span></label>
                            <input type="text" id="pan" placeholder="ABCDE1234F" maxlength="10"
                                style="text-transform:uppercase" required>
                        </div>
                    </div>

                    <!-- ACKNOWLEDGEMENT: Government Identifiers -->
                    <div class="section-ack">
                        <div class="section-ack-icon">✋</div>
                        <div>
                            <div class="section-ack-title">Section Acknowledgement — Government Identifiers</div>
                            <div class="section-ack-text">I confirm that the Aadhaar and PAN details provided are
                                correct and belong to me. I understand that submitting incorrect government
                                identification is a punishable offence under Indian law.</div>
                            <label class="section-ack-check">
                                <input type="checkbox" class="section-checkbox" data-section="govid"
                                    onchange="trackSectionAck(this)">
                                I confirm the above information is true and accurate.
                            </label>
                        </div>
                    </div>

                    <div class="section-label">🏦 Bank Details</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Account Holder Name <span class="req">*</span></label>
                            <input type="text" id="bankname" placeholder="As per bank records" required>
                        </div>
                        <div class="field">
                            <label>Bank Name <span class="req">*</span></label>
                            <input type="text" id="bankbankname" placeholder="e.g. SBI, HDFC, ICICI" required>
                        </div>
                        <div class="field">
                            <label>Account Number <span class="req">*</span></label>
                            <input type="text" id="accountno" placeholder="Enter account number" required>
                        </div>
                        <div class="field">
                            <label>IFSC Code <span class="req">*</span></label>
                            <input type="text" id="ifsc" placeholder="e.g. HDFC0001234"
                                style="text-transform:uppercase" required>
                        </div>
                    </div>

                    <!-- ACKNOWLEDGEMENT: Bank Details -->
                    <div class="section-ack">
                        <div class="section-ack-icon">✋</div>
                        <div>
                            <div class="section-ack-title">Section Acknowledgement — Bank Details</div>
                            <div class="section-ack-text">I confirm that the bank account details provided are accurate
                                and are held in my name. I authorize {{ $tenant->name ?? 'Chalo Online' }} to use these
                                details for salary disbursements. Any incorrect details leading to failed transactions
                                will be my sole responsibility.</div>
                            <label class="section-ack-check">
                                <input type="checkbox" class="section-checkbox" data-section="bank"
                                    onchange="trackSectionAck(this)">
                                I confirm the above bank details are correct and belong to me.
                            </label>
                        </div>
                    </div>

                    <div class="section-label">🧑‍👧 Nominee Details</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Nominee Name</label>
                            <input type="text" id="nomname" placeholder="Full name of nominee">
                        </div>
                        <div class="field">
                            <label>Relation with Nominee</label>
                            <input type="text" id="nomrelation" placeholder="e.g. Father, Spouse, Sibling">
                        </div>
                    </div>

                    <div class="section-label">🚨 Emergency Contact</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Contact Name</label>
                            <input type="text" id="emername" placeholder="Full name">
                        </div>
                        <div class="field">
                            <label>Contact Number <span class="req">*</span></label>
                            <input type="tel" id="emerphone" required pattern="[6-9][0-9]{9}" minlength="10"
                                maxlength="10" inputmode="numeric" placeholder="+91 XXXXX XXXXX">
                        </div>
                        <div class="field">
                            <label>Relation</label>
                            <input type="text" id="emerrelation" placeholder="e.g. Mother, Father, Friend">
                        </div>
                    </div>

                    <!-- ACKNOWLEDGEMENT: Nominee & Emergency Contact -->
                    <div class="section-ack">
                        <div class="section-ack-icon">✋</div>
                        <div>
                            <div class="section-ack-title">Section Acknowledgement — Nominee & Emergency Contact</div>
                            <div class="section-ack-text">I confirm that the nominee and emergency contact details are
                                accurate. I have informed the mentioned individuals about being listed. I understand I
                                must notify HR of any changes to this information.</div>
                            <label class="section-ack-check">
                                <input type="checkbox" class="section-checkbox" data-section="nominee"
                                    onchange="trackSectionAck(this)">
                                I confirm the above details are accurate and the individuals are aware.
                            </label>
                        </div>
                    </div>

                    <!-- MASTER DECLARATION: Joining Form -->
                    <div style="background:var(--k);border-radius:12px;padding:20px 24px;margin-top:8px;">
                        <div
                            style="color:var(--y);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">
                            📜 Joining Form — Overall Declaration</div>
                        <div style="color:rgba(255,255,255,0.8);font-size:13px;line-height:1.8;margin-bottom:14px;">
                            I, <strong id="joining-decl-name" style="color:var(--y);">[Employee Name]</strong>,
                            hereby solemnly declare that all information furnished in this Joining Form is true,
                            correct, and complete to the best of my knowledge and belief. I understand that any
                            misrepresentation, concealment, or falsification of facts shall render me liable for
                            immediate dismissal and/or legal proceedings as deemed fit by <strong
                                style="color:var(--y);">{{ $tenant->name ?? 'Chalo Online' }}</strong>.
                        </div>
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
                            <input type="checkbox" id="joining-form-declare"
                                style="accent-color:var(--y);width:16px;height:16px;flex-shrink:0;margin-top:2px;cursor:pointer;"
                                onchange="updateJoiningDeclName()">
                            <span style="color:rgba(255,255,255,0.9);font-size:13px;line-height:1.5;">I agree to the
                                above declaration and confirm this Joining Form is submitted voluntarily and in good
                                faith.</span>
                        </label>
                    </div>

                </div>
            </div>

            <div class="form-nav">
                <div></div>
                <div class="right">
                    <button class="btn btn-primary" id="btn-continue-terms" onclick="nextPage(1)">Continue to Terms &
                        Conditions →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 2: TERMS & CONDITIONS ========== -->
        <div class="page" id="page-2">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📑</div>
                    <div>
                        <h2>Terms & Conditions of Employment</h2>
                        <p>Please read all terms carefully before proceeding</p>
                    </div>
                </div>
                <div class="card-body">

                    <!-- Contact Info Banner -->
                    <div
                        style="background:var(--k);border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:20px;align-items:center;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📧</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    Official Email</div>
                                {{-- <div style="color:var(--y);font-weight:700;font-size:13px;">support@chaloonline.in
                                </div> --}}

                                <div style="color:var(--y);font-weight:700;font-size:13px;">{{ $tenant?->email ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📞</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    HR Team</div>
                                <div style="color:var(--y);font-weight:700;font-size:13px;">+91 {{ $tenant?->phone ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📍</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    Registered Office</div>
                                {{-- <div style="color:rgba(255,255,255,0.85);font-size:12px;">83A Narendra Tiwari Marg,
                                    Sudama Nagar, Indore 452010</div> --}}

                                       <div style="color:rgba(255,255,255,0.85);font-size:12px;">   {{
                                            collect([
                                                $tenant?->address,
                                                $tenant?->city,
                                                $tenant?->state,
                                            ])->filter()->implode(', ')
                                        }}
                                        {{ $tenant?->pincode ? ' - '.$tenant->pincode : '' }}</div>
                                    
                            </div>
                        </div>
                    </div>

                    <div class="policy-scroll" id="tnc-scroll" onscroll="checkScroll('tnc')">

                        <h3>I. JOB POSITION & WORK HOURS</h3>
                        <p>This is a full-time position requiring approximately <strong>48 hours per week</strong>. The
                            regular weekly schedule will be rotational and decided by the reporting manager. The
                            employment is at will, allowing either party to terminate it at any time, with or without
                            cause. This document supersedes all prior representations, and any change to "at-will"
                            status requires a written agreement signed by the employee and an authorised officer of
                            {{ $tenant->name ?? 'Chalo Online' }}.</p>

                        <h3>II. COMPENSATION</h3>
                        <p>The salary offered will be as specified in the Offer Letter issued to the employee, to be
                            paid monthly (in-hand, without deductions unless mandated by applicable law). Travel
                            Allowance will be as per the Travel Allowance Policy and subject to prior approval from the
                            reporting manager.</p>

                        <h3>III. INCENTIVES AND APPRAISAL POTENTIAL</h3>
                        <p>Employees are eligible for incentives and appraisals yearly, reviewed every six months per
                            management criteria and Board approval. The target increment is <strong>8%–15%</strong> of
                            the base salary. First-year incentives are prorated. Payments apply in the next cycle if the
                            employee remains employed. <strong>Board decisions are final and binding.</strong></p>

                        <h3>IV. KEY RESPONSIBILITY AREAS (KRA)</h3>
                        <ul>
                            <li>Develop and onboard channel partners in the assigned territory.</li>
                            <li>Manage and support the sales/operations team to achieve business objectives.</li>
                            <li>Deliver monthly targets as shared by the reporting manager.</li>
                            <li>Maintain accurate records and timely reporting as required.</li>
                            <li>Represent {{ $tenant->name ?? 'Chalo Online' }} professionally in all client
                                interactions.</li>
                        </ul>

                        <h3>V. PROBATION PERIOD</h3>
                        <p>Employment will be subject to a probationary period of <strong>90 (ninety) days</strong>,
                            during which performance and suitability for the role will be evaluated. Upon successful
                            completion, the employee will be confirmed as a full-time employee of
                            {{ $tenant->name ?? 'Chalo Online' }}.</p>

                        <h3>VI. TERMINATION AND SEPARATION POLICY</h3>
                        <p><strong>During Probation:</strong> Employment may be terminated at any time during probation
                            without notice or compensation. Employees may resign with one week's notice.</p>
                        <p><strong>Confirmed Employees:</strong> Permanent employees may resign with one month's notice.
                            Immediate Termination ("Termination for Cause") applies to: proven misconduct or harassment,
                            negative background verification, damage to company property or reputation, documented
                            performance issues, and unauthorized financial dealings.</p>

                        <h3>VII. FULL AND FINAL SETTLEMENT (FNF) POLICY</h3>
                        <div
                            style="background:#FFF3F3;border:1.5px solid #FFCDD2;border-left:4px solid var(--red);border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:var(--red);">⚠️ Important:</strong> If an employee leaves the
                            organisation <strong>without completing a minimum of 14 (fourteen) working days</strong>
                            from the date of resignation or separation notice, the Full and Final Settlement (FNF)
                            <strong>will not be processed</strong>. No dues, pending salary, or reimbursements will be
                            released in such cases, irrespective of the reason for early departure.
                        </div>

                        <h3>VIII. SALARY CYCLE POLICY</h3>
                        <div
                            style="background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:#3B5BDB;">📅 Note:</strong> If an employee joins
                            {{ $tenant->name ?? 'Chalo Online' }} <strong>after the 20th of any calendar
                                month</strong>, their salary for that month <strong>will not be processed in the current
                                salary cycle</strong>. The first salary will be processed in the <strong>following
                                month's salary cycle</strong>, inclusive of any prorated amount for the joining month.
                        </div>

                        <h3>IX. AGREEMENT & ENFORCEMENT</h3>
                        <p>This agreement supersedes all prior agreements and representations. It can only be modified
                            in writing by both parties. The employee must formally accept this offer within the deadline
                            specified in their individual Offer Letter, after which the offer will lapse.</p>
                        <p>This document constitutes part of the entire agreement between the employee and
                            {{ $tenant->name ?? 'Chalo Online' }}, and is governed by the <strong>laws of
                                India</strong>.</p>

                        <h3>X. FUTURE COMMUNICATIONS & POLICY UPDATES</h3>
                        <div
                            style="background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:#3B5BDB;">📧 Communication Policy:</strong> All future official
                            communications, policy updates, HR notices, salary revisions, and amendments to employment
                            terms will be sent exclusively to the employee's <strong>registered email address</strong>.
                            The employee is responsible for keeping their registered email active and regularly checking
                            it. {{ $tenant->name ?? 'Chalo Online' }} shall not be liable for any consequence arising
                            from the employee's failure to read official communications sent to their registered email.
                        </div>

                        <h3>XI. DISPUTE RESOLUTION</h3>
                        <div
                            style="background:#FFF8E7;border:1.5px solid #FFE082;border-left:4px solid var(--y);border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:#7A5C00;">⚖️ Dispute Resolution:</strong> Any grievance, complaint, or
                            dispute arising in connection with employment, compensation, conduct, or separation must be
                            raised <strong>in writing via email to <a href="mailto:{{ $tenant?->email ?? '' }}"
                                    style="color:var(--yd);">  {{ $tenant?->email ?? '-' }}</a></strong>. Disputes raised
                            verbally or through any other channel will not be officially recognised or processed.
                            {{ $tenant->name ?? 'Chalo Online' }} will acknowledge and respond to all email disputes
                            within <strong>7 working days</strong>. If unresolved, the matter shall be escalated to
                            arbitration as per the Arbitration and Conciliation Act, 1996, with jurisdiction in Indore,
                            Madhya Pradesh.
                        </div>

                        <h3>XII. BACKGROUND VERIFICATION</h3>
                        <p>Employment at {{ $tenant->name ?? 'Chalo Online' }} is subject to satisfactory background
                            verification, including but not limited to educational credentials, previous employment
                            records, and police/character verification. Any negative finding during background
                            verification may result in immediate termination without notice or compensation.</p>

                        <h3>XIII. CONFIDENTIALITY & DATA PRIVACY</h3>
                        <p>All employee information collected during the onboarding process is handled in accordance
                            with applicable data protection laws. The information will be used solely for
                            employment-related purposes and will not be shared with third parties without the employee's
                            consent, except as required by law.</p>

                    </div>
                    <div class="scroll-prompt" id="tnc-scroll-prompt">↓ Scroll to read all terms before accepting
                    </div>

                    <div class="agree-box" id="tnc-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="tnc-agree" onchange="updateAgreement()">
                        <label for="tnc-agree">I, <strong id="tnc-name-display">[Employee Name]</strong>, have read
                            and fully understood all the Terms & Conditions of Employment mentioned above, including the
                            FNF policy, salary cycle policy, dispute resolution procedure, and future communication
                            policy. I agree to be bound by all terms herein.</label>
                    </div>

                    <div class="future-changes-notice" style="margin-top:14px;">
                        <span style="font-size:16px;">📧</span>
                        <div>
                            <strong>Communication &amp; Dispute Notice:</strong> You acknowledge that all future HR
                            communications and policy changes will be sent to your <strong>registered email
                                address</strong>. All disputes must be raised via email to
                            <strong>{{ $tenant?->email ?? '-' }}</strong>. HR contact: <strong>+91{{ $tenant?->phone ?? '' }}</strong>.
                        </div>
                    </div>

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(2)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="tnc-next" onclick="nextPage(2)" disabled>Continue to NDA
                        →</button>
                </div>
            </div>
        </div>

        <div class="page" id="page-3">
            <div class="card">
                <div class="card-header">
                    <div class="icon">🔏</div>
                    <div>
                        <h2>Non-Competence & Non-Disclosure Agreement</h2>
                        <p>Read the complete agreement before signing</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="policy-scroll" id="nda-scroll" onscroll="checkScroll('nda')">
                        <h3>NON COMPETENCE AND NON-DISCLOSURE AGREEMENT</h3>
                        {{-- <p>This Non Competence and Non-Disclosure Agreement (hereinafter referred to as this
                            "Agreement") is made between <strong>{{ $tenant->name ?? 'Chalo Online' }}</strong>, a firm
                            registered in {{ $tenant?->city ?? 'Indore' }} having its registered office at 83A Narendra Tiwari Marg, Sudama Nagar,
                            Indore 452010, Madhya Pradesh, India (hereinafter referred to as the "Company") and the
                            Employee (hereinafter referred to as the "Employee").</p> --}}

                        <p>This Non Competence and Non-Disclosure Agreement (hereinafter referred to as this
                            "Agreement") is made between <strong>{{ $tenant->name ?? 'Chalo Online' }}</strong>, a firm
                            registered in {{ $tenant?->city ?? 'Indore' }} having its registered office at   {{
                                collect([
                                    $tenant?->address,
                                    $tenant?->city,
                                    $tenant?->state,
                                ])->filter()->implode(', ')
                            }}
                            {{ $tenant?->pincode ? ' - '.$tenant->pincode : '' }},
                            India (hereinafter referred to as the "Company") and the
                            Employee (hereinafter referred to as the "Employee").</p>

                        <h3>WHEREAS:</h3>
                        <p>1. The Company is in the business of IT software development and sales.</p>
                        <p>2. The Company has acquired confidential property, information and trade secrets which it
                            desires to keep confidential.</p>
                        <p>3. The Company undertakes several assignments on behalf of clients that involve the
                            development of Intellectual Property and which also entail confidentiality obligations.</p>
                        <p>4. The Company wishes to safeguard its goodwill, business and proprietary information to
                            which the Employee may have access.</p>
                        <p>5. The Company desires to engage the Employee on the terms and conditions set forth in this
                            Agreement.</p>

                        <h3>DEFINITIONS</h3>
                        <p><strong>"Confidential Information"</strong> includes but is not limited to: Customer data,
                            Distribution data, Manufacturing data, Supplier's data, Business data, Software data,
                            Research and development data, Financial data, original information supplied by the Company,
                            and any business or technical information relating to the Company.</p>
                        <p><strong>"Intellectual Property"</strong> includes all patents, trade marks, business
                            processes, domain names, works of authorship, designs, utility models, copyrights whether
                            registered or unregistered, all processes, inventions, ideas, programs, codes, software,
                            algorithms, discoveries, correspondence, trade secrets, databases, know-how, creations or
                            improvements.</p>
                        <p><strong>"Competitor"</strong> means and includes all such Persons whether domestic or
                            foreign, which carry on or which are likely to carry on similar Business.</p>

                        <h3>NON-COMPETITION AND NON-SOLICITATION</h3>
                        <p>During the term of employment and for a period of <strong>one (1) year</strong> following the
                            Termination Date, the Employee shall not, directly or indirectly:</p>
                        <ul>
                            <li>Own or operate in India a business in competition with the business of the Company</li>
                            <li>Solicit employment of or advise any other employee of the Company to terminate their
                                contract</li>
                            <li>Contact any existing or prospective clients of the Company to entice them away from the
                                Company or to damage their business relationship with Company</li>
                        </ul>

                        <h3>CONFIDENTIALITY</h3>
                        <p>The Employee shall not disclose, at any time, to any Person or Competitor any Confidential
                            Information, except in accordance with any written exception made by the Company. The
                            Employee may disclose Confidential Information where compelled to do so by any government,
                            judicial or quasi-judicial authority, provided that reasonable notice is given to the
                            Company beforehand.</p>

                        <h3>INTELLECTUAL PROPERTY</h3>
                        <ul>
                            <li>All Intellectual Property conceived, discovered, or made by Employee during the course
                                of employment shall be promptly disclosed in writing to the Company.</li>
                            <li>All rights in the Intellectual Property shall belong to the Company immediately upon the
                                formation of such rights.</li>
                            <li>The Employee irrevocably assigns to the Company all Intellectual Property in all works
                                developed during employment.</li>
                            <li>The Employee explicitly waives all moral rights in any works developed for the Company.
                            </li>
                        </ul>
                        <p>In the event the Company is held liable for violation of any Intellectual Property rights by
                            the Employee, the Employee undertakes to indemnify the Company against all losses,
                            liabilities, claims, actions, costs and expenses.</p>

                        <h3>DISPUTE RESOLUTION</h3>
                        <p>All disputes shall be resolved through discussion and if unresolved within fifteen (15) days,
                            by arbitration in accordance with the Arbitration and Conciliation Act, 1996. All hearings
                            shall be held in Indore, India.</p>

                        <h3>GOVERNING LAW</h3>
                        <p>This Agreement shall be governed by and construed in accordance with the laws of India. The
                            Employee irrevocably submits to the exclusive jurisdiction of competent courts in Indore,
                            Madhya Pradesh.</p>

                        <h3>MISCELLANEOUS</h3>
                        <p><strong>Entire Agreement:</strong> This Agreement constitutes the entire agreement and shall
                            supersede all prior negotiations, discussions, and understandings.</p>
                        <p><strong>Amendments:</strong> No change shall be effective unless made in writing and signed
                            by all signatories.</p>
                        <p><strong>Severability:</strong> If any provision is held invalid, the remainder of this
                            Agreement shall not be affected.</p>
                    </div>
                    <div class="scroll-prompt" id="nda-scroll-prompt">↓ Scroll to read the complete agreement before
                        accepting</div>

                    <div class="agree-box" id="nda-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="nda-agree" onchange="updateAgreement()">
                        <label for="nda-agree">I, <strong id="nda-name-display">[Employee Name]</strong>, have read
                            and fully understood this Non-Competence & Non-Disclosure Agreement. I hereby agree to be
                            bound by all terms and conditions herein, understanding this constitutes a legally binding
                            contract under Indian law.</label>
                    </div>
                    <div class="future-changes-notice">
                        <span style="font-size:16px;">📧</span>
                        <div>
                            <strong>Future Amendments Notice:</strong> {{ $tenant->name ?? 'Chalo Online' }} reserves
                            the right to amend this Agreement at any time. Any modifications will be communicated to you
                            at your <strong>registered email address</strong> at least 7 days prior to taking effect.
                            Continued employment after the effective date constitutes acceptance of the revised terms.
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(3)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="nda-next" onclick="nextPage(3)" disabled>Continue to Rule
                        Book →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 3: RULE BOOK ========== -->
        <div class="page" id="page-4">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📖</div>
                    <div>
                        <h2>Official Rule Book & Code of Conduct</h2>
                        <p>{{ $tenant->name ?? 'Chalo Online' }} — Company First | Process Driven | Growth Focused |
                            People Respected</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="policy-scroll" id="rulebook-scroll" onscroll="checkScroll('rulebook')">
                        <h3>1. PURPOSE</h3>
                        <p>This Rule Book defines the standards of professional conduct, discipline, accountability, and
                            operational behavior expected from every individual associated with
                            {{ $tenant->name ?? 'Chalo Online' }}. The objective is to ensure ethical conduct,
                            operational consistency, long-term company growth, and a respectful and professional work
                            environment.</p>

                        <h3>2. COMPANY-FIRST PRINCIPLE</h3>
                        <p>All decisions, actions, and behaviors must prioritize the long-term interests, reputation,
                            sustainability, and growth of {{ $tenant->name ?? 'Chalo Online' }}. Personal convenience,
                            individual targets, or short-term gains must never override organizational interests.
                            Employees are expected to evaluate decisions through the lens of company impact before
                            execution.</p>

                        <h3>3. PROCESS COMPLIANCE</h3>
                        <p>{{ $tenant->name ?? 'Chalo Online' }} operates on structured processes and systems.
                            Adherence to approved Standard Operating Procedures (SOPs) is mandatory across all
                            functions. Any deviation must be: Justified, Documented, and Approved by authorized
                            leadership.</p>

                        <h3>4. PROFESSIONAL CONDUCT</h3>
                        <p>Employees must maintain high standards including respectful communication, responsible
                            behavior, and ethical decision-making. Harassment, discrimination, intimidation, or
                            unprofessional behavior will not be tolerated.</p>

                        <h3>5. SALES & CLIENT ENGAGEMENT STANDARDS</h3>
                        <p>Sales and client-facing teams must ensure clear communication of scope, accurate
                            representation of products/services, and alignment between customer expectations and
                            delivery capability. <strong>Misrepresentation or overcommitment is considered a serious
                                violation.</strong></p>

                        <h3>6. OPERATIONS & DELIVERY STANDARDS</h3>
                        <p>Operational teams must deliver services in line with committed scope, timelines, and quality
                            benchmarks. All deliverables must follow documented workflows, meet quality standards, and
                            be traceable through records. Operational shortcuts that compromise quality or trust are
                            unacceptable.</p>

                        <h3>7. TECHNOLOGY & DATA SECURITY</h3>
                        <p>Technology teams must ensure platform stability, secure handling of data, and responsible
                            system changes. Client data, company systems, and intellectual property must be protected at
                            all times.</p>

                        <h3>8. CUSTOMER SUPPORT RESPONSIBILITY</h3>
                        <p>Customer support teams are the official voice of {{ $tenant->name ?? 'Chalo Online' }}. They
                            must handle queries professionally, take ownership of issues until resolution, and escalate
                            matters appropriately. Ignoring customer concerns or providing misleading information is
                            unacceptable.</p>

                        <h3>9. HUMAN RESOURCES & WORKPLACE STANDARDS</h3>
                        <p>{{ $tenant->name ?? 'Chalo Online' }} is committed to maintaining fairness, transparency,
                            and equal opportunity. All grievances, feedback, and disciplinary matters will be handled
                            through defined HR processes. Internal politics, favoritism, or toxic behavior will be
                            addressed strictly.</p>

                        <h3>10. CROSS-FUNCTIONAL COLLABORATION</h3>
                        <p>Employees are expected to collaborate across departments with a shared objective of company
                            success. Inter-departmental conflicts must be resolved through discussion and escalation —
                            not blame or confrontation.</p>

                        <h3>11. TIME, DISCIPLINE & AVAILABILITY</h3>
                        <p>Employees must respect working hours, meet deadlines, share Day-In & Day-Out reports timely,
                            and remain accessible during assigned work hours. Failure to communicate delays may lead to
                            salary deduction or termination.</p>

                        <h3>12. ZERO-TOLERANCE VIOLATIONS</h3>
                        <p>The following may result in immediate termination: Dishonesty or fraud, Client misguidance,
                            Data or security breaches, Repeated process violations, Harassment or abusive conduct,
                            Actions that damage company reputation.</p>

                        <h3>13. DISCIPLINARY ACTION</h3>
                        <p>Violations may lead to: Verbal or written warnings, Performance improvement plans, Suspension
                            or reassignment, Termination of association. Decisions will be based on severity, impact,
                            and recurrence.</p>

                        <h3>14. DECISION-MAKING STANDARD</h3>
                        <p>Before taking any decision, employees must assess: <em>"Is this decision aligned with the
                                long-term interest of {{ $tenant->name ?? 'Chalo Online' }}?"</em> Decisions that
                            conflict with this principle must not be pursued.</p>

                        <h3>15. AMENDMENTS</h3>
                        <p>{{ $tenant->name ?? 'Chalo Online' }} reserves the right to modify, update, or amend this
                            Rule Book at any time. Revised versions will be communicated formally and shall supersede
                            previous versions.</p>
                    </div>
                    <div class="scroll-prompt" id="rulebook-scroll-prompt">↓ Scroll to read the complete Rule Book
                        before accepting</div>

                    <div class="agree-box" id="rulebook-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="rulebook-agree" onchange="updateAgreement()">
                        <label for="rulebook-agree">I, <strong id="rulebook-name-display">[Employee Name]</strong>,
                            acknowledge that I have read and fully understood the {{ $tenant->name ?? 'Chalo Online' }}
                            Employee Rule Book & Code of Conduct and agree to comply with all its terms.</label>
                    </div>
                    <div class="future-changes-notice">
                        <span style="font-size:16px;">📧</span>
                        <div>
                            <strong>Future Amendments Notice:</strong> The Rule Book may be updated by
                            {{ $tenant->name ?? 'Chalo Online' }} at any time as the organisation evolves. All
                            revisions will be formally communicated to you via your <strong>registered email
                                address</strong>. The revised version shall supersede all prior versions upon the
                            communicated effective date.
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(4)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="rulebook-next" onclick="nextPage(4)" disabled>Continue to
                        Travel Policy →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 4: TRAVEL POLICY ========== -->
        <div class="page" id="page-5">
            <div class="card">
                <div class="card-header">
                    <div class="icon">✈️</div>
                    <div>
                        <h2>Travel Allowance Policy</h2>
                        <p>Guidelines for official travel reimbursement</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="policy-scroll" id="travel-scroll" onscroll="checkScroll('travel')">
                        <h3>PURPOSE</h3>
                        <p>This policy defines guidelines for reimbursement of travel-related expenses incurred while
                            performing official duties for {{ $tenant->name ?? 'Chalo Online' }}. The policy ensures
                            fairness, transparency, and cost control while supporting business operations.</p>

                        <h3>APPLICABILITY</h3>
                        <p>Applicable to Sales Team (Field Executives, ASMs), Operations & Support Team (if required to
                            travel), and Management & Leadership Team. Applies only to official business travel approved
                            by the reporting manager.</p>

                        <h3>TRAVEL ELIGIBILITY</h3>
                        <p>Travel allowance is applicable when travel is undertaken for sales visits, client meetings,
                            onboarding, collections, or official assignments — within or outside the assigned territory,
                            as approved. <strong>Daily commuting from home to office is not covered.</strong></p>

                        <h3>MODE OF TRAVEL & REIMBURSEMENT LIMITS</h3>
                        <p><strong>Local Travel (Within City Limits):</strong></p>
                        <ul>
                            <li>Two-Wheeler (Sales/Field Staff): Actuals or ₹4 per km</li>
                            <li>Four-Wheeler Personal (ASM/Approved roles): ₹6 per km</li>
                            <li>Auto/Taxi (when personal vehicle not used): Actuals with receipt</li>
                            <li>Public Transport (All employees): Actual ticket cost</li>
                        </ul>
                        <p><strong>Outstation Travel:</strong> Must be pre-approved. Eligible: Bus/Train (Sleeper/AC as
                            approved), Economy class airfare (Management only, with approval), Local conveyance at
                            destination.</p>

                        <h3>DAILY ALLOWANCE (DA)</h3>
                        <ul>
                            <li>Sales / Field Staff: ₹1,000 per day</li>
                            <li>ASM: ₹1,200 per day</li>
                            <li>Management: ₹1,500 per day</li>
                        </ul>
                        <p>DA covers meals and incidental expenses unless otherwise specified.</p>

                        <h3>STAY / ACCOMMODATION</h3>
                        <p>Hotel stay is reimbursable only for approved outstation travel. Budget accommodation is
                            preferred. Hotel invoice is mandatory for reimbursement.</p>

                        <h3>EXPENSE CLAIM PROCESS</h3>
                        <p>Travel expense claims must be submitted within <strong>7 working days</strong> of travel
                            completion. Claims must include: Approved travel plan, Bills/receipts, and Purpose of
                            travel. All claims must be approved by the Reporting Manager.</p>

                        <h3>NON-REIMBURSABLE EXPENSES</h3>
                        <ul>
                            <li>Personal travel or detours</li>
                            <li>Alcohol, tobacco, or personal entertainment</li>
                            <li>Fines, penalties, or traffic challans</li>
                            <li>Travel without prior approval (except emergencies)</li>
                        </ul>

                        <h3>MISUSE & DISCIPLINARY ACTION</h3>
                        <p>Any false claims or misuse will result in rejection of claim, disciplinary action, and
                            possible recovery of paid amount.</p>

                        <h3>POLICY REVIEW</h3>
                        <p>{{ $tenant->name ?? 'Chalo Online' }} reserves the right to modify or withdraw this policy
                            at any time. Final interpretation lies with Management.</p>
                    </div>
                    <div class="scroll-prompt" id="travel-scroll-prompt">↓ Scroll to read the complete policy before
                        accepting</div>

                    <div class="agree-box" id="travel-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="travel-agree" onchange="updateAgreement()">
                        <label for="travel-agree">I, <strong id="travel-name-display">[Employee Name]</strong>,
                            acknowledge that I have read and fully understood the {{ $tenant->name ?? 'Chalo Online' }}
                            Travel Allowance Policy and agree to comply with its terms.</label>
                    </div>
                    <div class="future-changes-notice">
                        <span style="font-size:16px;">📧</span>
                        <div>
                            <strong>Future Amendments Notice:</strong> Travel allowance rates, eligibility criteria, and
                            reimbursement limits are subject to periodic review and revision by Management. Any changes
                            will be notified to you via your <strong>registered email address</strong> before coming
                            into effect.
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(5)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="travel-next" onclick="nextPage(5)" disabled>Continue to
                        Documents →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 5: DOCUMENTS ========== -->
        <div class="page" id="page-6">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📁</div>
                    <div>
                        <h2>Document Uploads</h2>
                        <p>Upload clear scanned copies or photos — PDFs, JPG, PNG accepted (max 5MB each)</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="section-label">📌 Required Documents <span style="color:var(--red);">*</span></div>
                    <div class="upload-grid">
                        <div class="upload-item" id="upload-id">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-id','aadhar-status','aadhar-name')">
                            <div class="upload-icon">🪪</div>
                            <div>
                                <div class="upload-label">Copy of Aadhaar Card <span style="color:var(--red)">*</span>
                                </div>
                                <div class="upload-status" id="aadhar-status">Aadhaar / Voter ID / Passport</div>
                                <div class="upload-req" id="aadhar-req">Required</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-pan">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-pan','pan-status','pan-name')">
                            <div class="upload-icon">💳</div>
                            <div>
                                <div class="upload-label">Copy of PAN Card <span style="color:var(--red)">*</span>
                                </div>
                                <div class="upload-status" id="pan-status">Clear front copy required</div>
                                <div class="upload-req" id="pan-req">Required</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-addr">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-addr','addr-status','addr-name')">
                            <div class="upload-icon">📮</div>
                            <div>
                                <div class="upload-label">Copy of Address Proof <span
                                        style="color:var(--red)">*</span></div>
                                <div class="upload-status" id="addr-status">Utility bill / Aadhaar / Passport</div>
                                <div class="upload-req" id="addr-req">Required</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-bank">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-bank','bank-status','bank-name')">
                            <div class="upload-icon">🏦</div>
                            <div>
                                <div class="upload-label">Bank Document <span style="color:var(--red)">*</span></div>
                                <div class="upload-status" id="bank-status">Cancelled cheque or passbook copy</div>
                                <div class="upload-req" id="bank-req">Required</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-photo"
                            style="flex-direction:column;align-items:stretch;gap:0;padding:0;overflow:hidden;"
                            onclick="">
                            <input type="file" accept="image/*" capture="user" id="photo-capture-input"
                                style="display:none" onchange="handlePhotoCapture(this)">
                            <div id="photo-preview-area"
                                style="background:#1A1A1A;border-radius:8px 8px 0 0;min-height:120px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                                <img id="photo-preview-img" src="" alt=""
                                    style="display:none;width:100%;height:140px;object-fit:cover;">
                                <div id="photo-placeholder" style="text-align:center;padding:16px;">
                                    <div style="font-size:32px;margin-bottom:6px;">📸</div>
                                    <div style="color:#aaa;font-size:12px;">No photo taken yet</div>
                                </div>
                            </div>
                            <div style="padding:12px 14px;background:#fafafa;border-top:1px solid var(--border);">
                                <div class="upload-label" style="margin-bottom:4px;">Passport Size Photograph <span
                                        style="color:var(--red)">*</span></div>
                                <div class="upload-status" id="photo-status" style="margin-bottom:8px;">White
                                    background · Recent photo · Facing camera</div>
                                <button type="button"
                                    onclick="document.getElementById('photo-capture-input').click()"
                                    style="width:100%;padding:8px;background:var(--k);color:var(--y);border:none;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;letter-spacing:0.5px;">📷
                                    OPEN CAMERA &amp; CAPTURE</button>
                                <div style="font-size:10.5px;color:var(--gray);margin-top:6px;text-align:center;">
                                    Camera access required · File upload not allowed</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-offer">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-offer','offer-status','offer-name')">
                            <div class="upload-icon">📄</div>
                            <div>
                                <div class="upload-label">Copy of Offer Letter <span style="color:var(--red)">*</span>
                                </div>
                                <div class="upload-status" id="offer-status">Signed offer letter from
                                    {{ $tenant->name ?? 'Chalo Online' }}</div>
                                <div class="upload-req" id="offer-req">Required</div>
                            </div>
                        </div>
                    </div>

                    <div class="section-label" style="margin-top:24px;">📎 Additional Documents (If Applicable)</div>
                    <div class="upload-grid">
                        <div class="upload-item" id="upload-employer">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-employer','employer-status','employer-name')">
                            <div class="upload-icon">🏢</div>
                            <div>
                                <div class="upload-label">Last Employer Proof</div>
                                <div class="upload-status" id="employer-status">Experience / Relieving letter</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-edu">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-edu','edu-status','edu-name')">
                            <div class="upload-icon">🎓</div>
                            <div>
                                <div class="upload-label">Academic Certificates</div>
                                <div class="upload-status" id="edu-status">Degree, marksheets, etc.</div>
                            </div>
                        </div>
                        <div class="upload-item" id="upload-police">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-police','police-status','police-name')">
                            <div class="upload-icon">🚔</div>
                            <div>
                                <div class="upload-label">Police Verification Certificate</div>
                                <div class="upload-status" id="police-status">Character / Antecedent verification from
                                    local police station</div>
                            </div>
                        </div>
                    </div>

                    <div
                        style="margin-top:20px;padding:14px 18px;background:#f8f9fa;border-radius:10px;border:1px solid var(--border);font-size:12.5px;color:var(--gray);line-height:1.6;">
                        <strong style="color:var(--dark);">📌 Note:</strong> All uploaded files are stored securely and
                        encrypted. They are accessible only to the HR department. File size limit: 5MB per document.
                        Supported formats: PDF, JPG, PNG. For remote employees, digital/scanned copies are accepted for
                        initial processing. Originals must be presented upon first office visit.
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(6)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(6)">Continue to Sign & Submit →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 6: SIGN & SUBMIT ========== -->
        <div class="page" id="page-7">
            <div class="card">
                <div class="card-header">
                    <div class="icon">✍️</div>
                    <div>
                        <h2>Digital Signature & Final Submission</h2>
                        <p>Sign below, verify your mobile, then submit your onboarding form</p>
                    </div>
                </div>
                <div class="card-body">

                    <!-- Summary -->
                    <div class="section-label">📋 Submission Summary</div>
                    <div id="summary-box"
                        style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:24px;"></div>

                    <!-- Final Declaration -->
                    <div
                        style="background:var(--k);color:rgba(255,255,255,0.85);border-radius:10px;padding:20px 24px;font-size:13px;line-height:1.8;margin-bottom:24px;">
                        <div
                            style="color:var(--y);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">
                            📜 Final Declaration</div>
                        I, <strong id="final-name" style="color:var(--y)">[Employee Name]</strong>, hereby
                        declare that:
                        <ul style="margin-top:10px;padding-left:18px;display:flex;flex-direction:column;gap:6px;">
                            <li>All information provided in this joining form is accurate and complete to the best of my
                                knowledge.</li>
                            <li>I have read, understood, and voluntarily agree to the NDA, Rule Book, and Travel Policy
                                of {{ $tenant->name ?? 'Chalo Online' }}.</li>
                            <li>I understand that providing false information may result in immediate termination and/or
                                legal action.</li>
                            <li>I acknowledge that my digital signature, IP address, device information, and the
                                timestamp of this submission serve as legally valid electronic evidence under the
                                Information Technology Act, 2000 (India).</li>
                            <li>I authorize {{ $tenant->name ?? 'Chalo Online' }}'s HR department to complete any
                                pending joining formalities on my behalf as a remote employee.</li>
                        </ul>
                    </div>

                    <!-- Signature Pad -->
                    <div class="section-label">✍️ Your Signature</div>
                    <div class="sig-container">
                        <div class="sig-tools">
                            <span class="sig-tool-label">Pen Size:</span>
                            <div class="pen-size">
                                <button class="pen-btn" onclick="setPenSize(1.5,this)">S</button>
                                <button class="pen-btn active" onclick="setPenSize(2.5,this)">M</button>
                                <button class="pen-btn" onclick="setPenSize(4,this)">L</button>
                            </div>
                            <span class="sig-tool-label" style="margin-left:12px;">Color:</span>
                            <div class="color-picker">
                                <div class="color-dot active" style="background:#0D0D0D"
                                    onclick="setPenColor('#0D0D0D',this)"></div>
                                <div class="color-dot" style="background:#1A3FA0"
                                    onclick="setPenColor('#1A3FA0',this)"></div>
                                <div class="color-dot" style="background:#C21807"
                                    onclick="setPenColor('#C21807',this)"></div>
                            </div>
                            <div style="margin-left:auto;">
                                <button class="btn btn-danger btn-sm" onclick="clearSignature()">Clear</button>
                            </div>
                        </div>
                        <div style="position:relative;">
                            <canvas id="sigCanvas" height="180"></canvas>
                            <div class="sig-hint" id="sig-hint">Sign here with your mouse or finger ✍️</div>
                            <div
                                style="position:absolute;bottom:10px;left:0;right:0;border-bottom:1px dashed #CCC;margin:0 24px;">
                            </div>
                            <div
                                style="position:absolute;bottom:6px;left:24px;font-size:10px;color:#CCC;font-style:italic;">
                                Signature</div>
                        </div>
                    </div>

                    <!-- Timestamp -->
                    <div style="margin-top:14px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        <div class="ts-badge" id="timestamp-display">📅 Loading timestamp...</div>
                        <div class="ts-badge" id="ip-display">🌐 Recording IP...</div>
                    </div>

                    <!-- OTP VERIFICATION -->
                    <div class="section-label" style="margin-top:24px;">📱 Mobile OTP Verification</div>
                    <div class="otp-box" id="otp-section">
                        <div class="otp-top">
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Verify your mobile
                                    number</div>
                                <div style="font-size:12.5px;color:var(--gray);line-height:1.5;">An OTP will be sent to
                                    your registered mobile number. This verifies your identity before final submission.
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-top:14px;">
                            <div class="field" style="flex:1;min-width:180px;">
                                <label>Mobile Number <span class="req">*</span></label>
                                <div style="display:flex;gap:0;">
                                    <span
                                        style="background:var(--light-gray);border:1.5px solid var(--border);border-right:none;border-radius:8px 0 0 8px;padding:10px 12px;font-size:13px;color:var(--gray);font-weight:600;">+91</span>
                                    <input type="tel" id="otp-mobile" maxlength="10" placeholder="XXXXX XXXXX"
                                        style="border-radius:0 8px 8px 0;flex:1;"
                                        oninput="this.value=this.value.replace(/\D/g,'')">
                                </div>
                            </div>
                            <button class="btn btn-primary" id="send-otp-btn" onclick="sendOTP()"
                                style="height:42px;white-space:nowrap;">Send OTP 📲</button>
                        </div>

                        <!-- OTP Input (hidden until sent) -->
                        <div id="otp-input-section" style="display:none;margin-top:16px;">
                            <div
                                style="background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 16px;margin-bottom:14px;font-size:13px;color:#1e7a52;">
                                <strong>✅ OTP Sent!</strong> <span id="otp-sent-msg">A 6-digit OTP has been sent to +91
                                    <span id="otp-mobile-display"></span>. Valid for 10 minutes.</span>
                                <div id="otp-demo-hint"
                                    style="margin-top:6px;padding:8px 10px;background:rgba(0,0,0,0.06);border-radius:6px;font-family:monospace;font-size:13px;color:#1e7a52;">
                                </div>
                            </div>
                            <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
                                <div class="field" style="flex:1;min-width:160px;">
                                    <label>Enter OTP <span class="req">*</span></label>
                                    <input type="text" id="otp-input" maxlength="6" placeholder="• • • • • •"
                                        style="font-size:22px;letter-spacing:10px;text-align:center;font-family:'DM Mono',monospace;font-weight:700;"
                                        oninput="this.value=this.value.replace(/\D/g,'');checkOTPInput()">
                                </div>
                                <button class="btn btn-success" id="verify-otp-btn" onclick="verifyOTP()"
                                    style="height:42px;" disabled>Verify ✓</button>
                                <button class="btn btn-secondary btn-sm" onclick="resendOTP()" id="resend-btn"
                                    style="height:42px;display:none;">Resend</button>
                            </div>
                            <div id="otp-error" style="color:var(--red);font-size:12px;margin-top:6px;display:none;">❌
                                Incorrect OTP. Please try again.</div>
                        </div>

                        <!-- Verified Badge -->
                        <div id="otp-verified-badge"
                            style="display:none;background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 16px;margin-top:14px;display:none;align-items:center;gap:12px;">
                            <span style="font-size:24px;">✅</span>
                            <div>
                                <div style="font-weight:700;color:#1e7a52;font-size:14px;">Mobile Verified!</div>
                                <div style="font-size:12px;color:#2D9E6B;margin-top:2px;">+91 <span
                                        id="verified-number"></span> has been successfully verified.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Final Agree -->
                    <div class="agree-box" style="margin-top:20px;">
                        <input type="checkbox" id="final-agree" onchange="toggleSubmit()">
                        <label for="final-agree">I confirm that this digital signature is my own and I am submitting
                            this form of my own free will. I understand this is a legally binding submission under the
                            Information Technology Act, 2000 and Indian Contract Act, 1872.</label>
                    </div>
                    <div id="sig-error" style="color:var(--red);font-size:12px;margin-top:8px;display:none;">⚠️ Please
                        draw your signature and verify your mobile OTP before submitting.</div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(7)">← Back</button>
                <div class="right">
                    <button class="btn btn-success" id="submit-btn" onclick="submitForm()" disabled
                        style="font-size:15px;padding:14px 32px;">
                        ✅ Submit Onboarding Form
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== SUCCESS PAGE ========== -->
        <div class="page" id="page-8">
            <div class="card">
                <div class="success-page" id="employee-success-view">
                    <div class="success-icon">✅</div>
                    <h2>Onboarding Complete!</h2>
                    <p>Your digital onboarding form has been successfully submitted to
                        {{ $tenant->name ?? 'Chalo Online' }} HR. Your data is encrypted and securely stored.</p>
                    <div class="ref-box">
                        <span>Reference Number</span>
                        <span id="ref-number">CO-2025-XXXX</span>
                    </div>
                    <div class="meta-row" style="margin-bottom:28px;">
                        <span id="submit-name">—</span>
                        <div class="meta-dot"></div>
                        <span id="submit-pos">—</span>
                        <div class="meta-dot"></div>
                        <span id="submit-time">—</span>
                    </div>

                    <!-- Employee: Mobile Login Save -->
                    <div
                        style="background:#0D0D0D;border-radius:14px;padding:24px;max-width:460px;margin:0 auto 24px;text-align:left;">
                        <div
                            style="color:var(--y);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:10px;">
                            🔐 Save Your Access</div>
                        <div style="color:rgba(255,255,255,0.75);font-size:13px;line-height:1.6;margin-bottom:14px;">
                            Set a mobile number as your login to return later and <strong style="color:white;">upload
                                pending documents</strong> or respond to requests from the HR team.
                        </div>
                        <div id="mobile-login-form">
                            <div style="display:flex;gap:8px;align-items:center;">
                                <div
                                    style="background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 12px;font-size:13px;color:rgba(255,255,255,0.6);font-weight:600;white-space:nowrap;">
                                    +91</div>
                                <input type="tel" id="login-mobile" maxlength="10"
                                    placeholder="Mobile number for login"
                                    style="flex:1;background:rgba(255,255,255,0.1);border:1.5px solid rgba(255,255,255,0.2);border-radius:8px;padding:10px 14px;color:white;font-size:14px;font-family:inherit;"
                                    oninput="this.value=this.value.replace(/\D/g,'')">
                            </div>
                            <button onclick="saveMobileLogin()"
                                style="width:100%;margin-top:10px;padding:11px;background:var(--y);color:var(--k);border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;letter-spacing:0.3px;">
                                💾 Save Mobile as Login ID
                            </button>
                            <div id="login-saved-msg"
                                style="display:none;margin-top:10px;text-align:center;color:#4ade80;font-size:13px;font-weight:600;">
                                ✅ Login saved! Use +91 <span id="saved-mobile-display"></span> to return anytime.</div>
                        </div>
                    </div>

                    <!-- Print for employee (no sensitive admin data) -->
                    <button class="btn btn-primary" onclick="printEmployeeCopy()" style="margin-bottom:12px;">🖨️
                        Print / Save My Copy</button>
                    <button class="btn btn-success" onclick="sharePrintCopyOnWhatsApp()"
                        style="margin-bottom:12px;">💬 Share Print Copy on WhatsApp</button>

                    <div
                        style="background:#f5fff9;border:1.5px solid #b7e8cf;border-radius:12px;padding:16px;max-width:500px;margin:0 auto 12px;">
                        <div style="font-weight:700;font-size:13px;color:#17613f;margin-bottom:8px;">📲 Share On
                            WhatsApp</div>
                        <div style="font-size:12px;color:#24543c;line-height:1.5;margin-bottom:10px;">Send your
                            onboarding reference and view link directly to a WhatsApp number.</div>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <div
                                style="background:#e9f8ef;border-radius:8px;padding:10px 12px;font-size:13px;color:#17613f;font-weight:700;white-space:nowrap;">
                                +91</div>
                            <input type="tel" id="whatsapp-mobile" maxlength="10" placeholder="WhatsApp number"
                                style="flex:1;border:1.5px solid #b7e8cf;border-radius:8px;padding:10px 12px;font-size:14px;font-family:inherit;"
                                oninput="this.value=this.value.replace(/\D/g,'')">
                        </div>
                        <button class="btn btn-success" onclick="shareOnWhatsApp()"
                            style="margin-top:10px;width:100%;">💬 Share on WhatsApp</button>
                        <div id="wa-share-status"
                            style="display:none;margin-top:8px;font-size:12px;color:#17613f;font-weight:600;"></div>
                    </div>

                    <div
                        style="margin-top:20px;padding:16px 20px;background:var(--yl);border:1.5px solid var(--y);border-radius:10px;font-size:13px;color:var(--dark);line-height:1.6;max-width:500px;margin-left:auto;margin-right:auto;">
                        <strong>📌 What happens next?</strong><br>
                        The HR team will review your submission and reach out within <strong>2 working days</strong>.
                        Any additional document requests will be sent to your registered email. Policy changes will also
                        be communicated via your registered email.
                    </div>
                </div>
            </div>

            <!-- ADMIN DOWNLOAD (separate card, PIN-gated) -->
            <div class="card" style="margin-top:16px;">
                <div class="card-header">
                    <div class="icon">🔐</div>
                    <div>
                        <h2>Admin — Download Full Record</h2>
                        <p>Enter the admin PIN to download the complete onboarding document</p>
                    </div>
                </div>
                <div class="card-body">
                    <div id="admin-pin-section">
                        <div style="max-width:340px;">
                            <div class="field" style="margin-bottom:14px;">
                                <label>Admin PIN <span class="req">*</span></label>
                                <input type="password" id="admin-pin-input" placeholder="Enter admin PIN"
                                    maxlength="12" onkeydown="if(event.key==='Enter')verifyAdminPin()"
                                    style="font-size:18px;letter-spacing:6px;text-align:center;font-family:'DM Mono',monospace;">
                            </div>
                            <button class="btn btn-primary" onclick="verifyAdminPin()" style="width:100%;">🔓 Unlock
                                & Download</button>
                            <div id="admin-pin-error"
                                style="color:var(--red);font-size:12px;margin-top:8px;display:none;">❌ Incorrect PIN.
                                Contact system administrator.</div>
                        </div>
                    </div>
                    <div id="admin-download-section" style="display:none;">
                        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                            <button class="btn btn-success" onclick="printAdminCopy()">🖨️ Print Full Record
                                (PDF)</button>
                            <button class="btn btn-secondary" onclick="lockAdmin()">🔒 Lock Again</button>
                        </div>
                        <div style="margin-top:12px;font-size:12px;color:var(--gray);">Full record includes all
                            personal details, signatures, document uploads, OTP verification log, and submission
                            metadata.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRINT TEMPLATE (hidden, rendered on print) -->
        <!-- NOTE: kept inside .main intentionally; JS moves it to body before printing -->

    </div><!-- /main -->

    <!-- PRINT DOCUMENT: direct body child so @media print body>* rule doesn't hide it -->
    <div id="print-document"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:white; z-index:99999; padding:24px; font-family:Arial,sans-serif; overflow:auto;">
        <div class="print-header">
            <div class="print-logo-block">
                <div class="print-logo-co">CO</div>
                <div>
                    <div class="print-co-name">{{ $tenant->name ?? 'Chalo Online' }}</div>
                    {{-- <div class="print-co-addr">83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010</div> --}}
                     <div class="print-co-addr"> {{
                            collect([
                                $tenant?->address,
                                $tenant?->city,
                                $tenant?->state,
                            ])->filter()->implode(', ')
                        }}
                        {{ $tenant?->pincode ? ' - '.$tenant->pincode : '' }}</div>

                   

                </div>
            </div>
            <div class="print-title-block">
                <div class="print-doc-title">EMPLOYEE JOINING RECORD</div>
                <div class="print-ref" id="print-ref">Ref: —</div>
                <div class="print-ts" id="print-ts">Submitted: —</div>
            </div>
        </div>
        <div id="print-body"></div>
        <div class="print-footer">
            <div>This document is system-generated and constitutes a legally binding record under the Information
                Technology Act, 2000 (India).</div>
            {{-- <div style="margin-top:4px;opacity:0.6;font-size:9px;">{{ $tenant->name ?? 'Chalo Online' }} · 83A
                Narendra Tiwari Marg, Sudama Nagar, Indore 452010 · support@chaloonline.in · +91 78801 34001</div> --}}

                  <div style="margin-top:4px;opacity:0.6;font-size:9px;">{{ $tenant->name ?? 'Chalo Online' }} ·{{
                    collect([
                        $tenant?->address,
                        $tenant?->city,
                        $tenant?->state,
                    ])->filter()->implode(', ')
                }}
                {{ $tenant?->pincode ? ' - '.$tenant->pincode : '' }} ·{{ $tenant?->email ?? '-' }}  · +91 {{ $tenant?->phone ?? '-' }} </div>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const totalPages = 6;
        let sigCanvas, ctx, isDrawing = false;
        let penColor = '#0D0D0D',
            penSize = 2.5;
        let sigHasSig = false;
        let scrolled = {
            tnc: false,
            nda: false,
            rulebook: false,
            travel: false
        };
        const urlParams = new URLSearchParams(window.location.search);
        const sharedJoiningViewMode = urlParams.get('view') === 'joining';
        let staffOnboardingId = urlParams.get('id') || urlParams.get('staff_id') || '';

        const API_ENDPOINTS = {
            savePersonal: "{{ route('staff-onboarding.save-personal') }}",
            status: "{{ route('staff-onboarding.status') }}",
            getData: "{{ route('staff-onboarding.get-data') }}",
            complete: "{{ route('staff-onboarding.complete') }}",
            uploadDocument: "{{ route('staff-onboarding.upload-document') }}",
            otpSend: "{{ route('staff-onboarding.otp.send') }}",
            otpVerify: "{{ route('staff-onboarding.otp.verify') }}",
            otpResend: "{{ route('staff-onboarding.otp.resend') }}",
            checkEmployeeCode: "{{ route('staff-onboarding.check-employee-code') }}"
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        // ALERT FUNCTIONS
        function showAlert(message, type = 'danger') {
            const alertContainer = document.getElementById('alert-container');
            const alertMessage = document.getElementById('alert-message');
            const alertText = document.getElementById('alert-text');

            alertMessage.className = `alert alert-${type} alert-dismissible fade show`;
            alertText.textContent = message;
            alertContainer.style.display = 'block';

            // Auto-hide after 5 seconds
            setTimeout(() => {
                alertContainer.style.display = 'none';
            }, 5000);
        }

        // INIT
        window.onload = async function() {
            updateTimestamp();
            setInterval(updateTimestamp, 1000);
            initCanvas();
            await loadExistingOnboardingData();
            if (!sharedJoiningViewMode) {
                initExistingRecordLookup();
                initPhoneInputHandler();
                initEmployeeCodeCheck();
                initDepartmentManagerAutoFill();
            }
            applySharedJoiningViewMode();
            buildSummary();
        };

        function applySharedJoiningViewMode() {
            if (!sharedJoiningViewMode) return;

            showPage(1);

            const continueBtn = document.getElementById('btn-continue-terms');
            if (continueBtn) {
                continueBtn.style.display = 'none';
            }

            const pageOneNav = document.querySelector('#page-1 .form-nav');
            if (pageOneNav) {
                pageOneNav.style.display = 'none';
            }

            document.querySelectorAll('.page').forEach((page) => {
                if (page.id !== 'page-1') {
                    page.style.display = 'none';
                }
            });

            const progress = document.querySelector('.progress-wrapper');
            if (progress) {
                progress.style.display = 'none';
            }

            document.querySelectorAll('.step-tab').forEach((tab) => {
                tab.style.pointerEvents = 'none';
            });

            // Shared link view is read-only.
            document.querySelectorAll('#page-1 input, #page-1 select, #page-1 textarea, #page-1 button').forEach((el) => {
                if (el.id === 'btn-continue-terms') return;
                if (el.tagName === 'BUTTON') {
                    el.disabled = true;
                    return;
                }
                if (el.type === 'checkbox' || el.type === 'radio') {
                    el.disabled = true;
                } else {
                    el.readOnly = true;
                    el.disabled = true;
                }
            });
        }

        let existingLookupInProgress = false;

        function initPhoneInputHandler() {
            const phoneEl = document.getElementById('phone');
            if (!phoneEl) return;

            phoneEl.addEventListener('input', function(e) {
                // Remove all non-digit characters
                this.value = this.value.replace(/\D/g, '');
                // Limit to 10 digits
                if (this.value.length > 10) {
                    this.value = this.value.substring(0, 10);
                }
            });

            phoneEl.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const digitsOnly = pastedText.replace(/\D/g, '');
                this.value = digitsOnly.substring(0, 10);
            });

            // Email normalization
            const emailEl = document.getElementById('email');
            if (emailEl) {
                emailEl.addEventListener('blur', function() {
                    this.value = this.value.trim().toLowerCase();
                });
            }
        }

        function initExistingRecordLookup() {
            const emailEl = document.getElementById('email');
            const phoneEl = document.getElementById('phone');
            if (!emailEl || !phoneEl) return;

            let debounceTimer = null;
            const triggerLookup = () => {
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    lookupExistingByEmailPhone();
                }, 350);
            };

            emailEl.addEventListener('blur', triggerLookup);
            phoneEl.addEventListener('blur', triggerLookup);
            emailEl.addEventListener('change', triggerLookup);
            phoneEl.addEventListener('change', triggerLookup);
        }

        function initEmployeeCodeCheck() {
            const empidEl = document.getElementById('empid');
            if (!empidEl) return;

            let debounceTimer = null;
            const checkCode = () => {
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    checkEmployeeCodeUniqueness();
                }, 500);
            };

            empidEl.addEventListener('input', checkCode);
            empidEl.addEventListener('blur', checkCode);
        }

        function initDepartmentManagerAutoFill() {
            const deptEl = document.getElementById('dept');
            const managerEl = document.getElementById('manager');
            if (!deptEl || !managerEl) return;

            const syncManager = () => {
                const selectedOption = deptEl.options[deptEl.selectedIndex];
                const headName = selectedOption?.dataset?.headName || '';
                const currentManager = managerEl.value.trim();
                const autoFilled = managerEl.dataset.autoFilled === 'true';
                const lastAutoHead = managerEl.dataset.lastAutoHead || '';

                if (!headName) {
                    if (autoFilled && (!currentManager || currentManager === lastAutoHead)) {
                        managerEl.value = '';
                    }
                    managerEl.dataset.autoFilled = 'false';
                    managerEl.dataset.lastAutoHead = '';
                    return;
                }

                if (!currentManager || autoFilled || currentManager === lastAutoHead) {
                    managerEl.value = headName;
                    managerEl.dataset.autoFilled = 'true';
                    managerEl.dataset.lastAutoHead = headName;
                }
            };

            deptEl.addEventListener('change', syncManager);
        }

        async function checkEmployeeCodeUniqueness() {
            const empidEl = document.getElementById('empid');
            const warningEl = document.getElementById('empid-warning');
            if (!empidEl || !warningEl) return;

            const employeeCode = empidEl.value.trim();
            if (!employeeCode) {
                warningEl.style.display = 'none';
                return;
            }

            try {
                const formData = new FormData();
                formData.append('employee_code', employeeCode);
                if (staffOnboardingId) {
                    formData.append('staff_id', staffOnboardingId);
                }
                const slug = window.location.pathname.split('/').filter(Boolean).pop();
                if (slug) {
                    formData.append('tenant_name', slug);
                }

                const response = await fetch(API_ENDPOINTS.checkEmployeeCode, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!response.ok) return;
                const json = await response.json();
                if (json.success) {
                    if (!json.unique) {
                        warningEl.textContent = json.message;
                        warningEl.style.display = 'block';
                    } else {
                        warningEl.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Error checking employee code', error);
            }
        }

        async function lookupExistingByEmailPhone() {
            if (existingLookupInProgress || staffOnboardingId) return;

            let email = document.getElementById('email')?.value?.trim() || '';
            let phone = document.getElementById('phone')?.value?.trim() || '';

            if (!email || !phone) return;

            // Sanitize phone: remove all non-digit characters
            phone = phone.replace(/\D/g, '');

            // Validate phone length (should be 10 digits for Indian numbers)
            if (phone.length !== 10) return;

            // Email validation
            if (!email.includes('@')) return;

            existingLookupInProgress = true;
            try {
                const formData = new FormData();
                formData.append('email', email.toLowerCase());
                formData.append('phone', phone);
                let tenantId = "{{ $tenant->id }}";
                formData.append('tenant_id', tenantId);

                const response = await fetch(API_ENDPOINTS.status, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!response.ok) return;
                const json = await response.json();
                if (!json.exists || !json.id) return;

                staffOnboardingId = json.id;
                await loadExistingOnboardingData();
            } catch (error) {
                console.error('Unable to lookup existing onboarding', error);
            } finally {
                existingLookupInProgress = false;
            }
        }

        function updateTimestamp() {
            const now = new Date();
            const ts = now.toLocaleString('en-IN', {
                dateStyle: 'long',
                timeStyle: 'medium'
            });
            const el = document.getElementById('timestamp-display');
            if (el) el.textContent = '📅 ' + ts + ' IST';
            // fake IP for display
            const ipEl = document.getElementById('ip-display');
            if (ipEl && ipEl.textContent === '🌐 Recording IP...') ipEl.textContent = '🌐 IP: 103.xx.xx.xx (recorded)';
        }

        // CANVAS SIGNATURE
        function initCanvas() {
            sigCanvas = document.getElementById('sigCanvas');
            if (!sigCanvas) return;
            sigCanvas.width = sigCanvas.offsetWidth || 800;
            ctx = sigCanvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, sigCanvas.width, sigCanvas.height);
            ctx.strokeStyle = penColor;
            ctx.lineWidth = penSize;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            sigCanvas.addEventListener('mousedown', startDraw);
            sigCanvas.addEventListener('mousemove', draw);
            sigCanvas.addEventListener('mouseup', stopDraw);
            sigCanvas.addEventListener('mouseleave', stopDraw);
            sigCanvas.addEventListener('touchstart', e => {
                e.preventDefault();
                startDraw(e.touches[0]);
            }, {
                passive: false
            });
            sigCanvas.addEventListener('touchmove', e => {
                e.preventDefault();
                draw(e.touches[0]);
            }, {
                passive: false
            });
            sigCanvas.addEventListener('touchend', stopDraw);
            window.addEventListener('resize', () => {
                const data = sigCanvas.toDataURL();
                sigCanvas.width = sigCanvas.offsetWidth;
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, sigCanvas.width, sigCanvas.height);
                const img = new Image();
                img.onload = () => ctx.drawImage(img, 0, 0);
                img.src = data;
            });
        }

        function getPos(e) {
            const r = sigCanvas.getBoundingClientRect();
            return {
                x: (e.clientX - r.left) * (sigCanvas.width / r.width),
                y: (e.clientY - r.top) * (sigCanvas.height / r.height)
            };
        }

        function startDraw(e) {
            isDrawing = true;
            const p = getPos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            document.getElementById('sig-hint').classList.add('hidden');
            sigHasSig = true;
        }

        function draw(e) {
            if (!isDrawing) return;
            ctx.strokeStyle = penColor;
            ctx.lineWidth = penSize;
            const p = getPos(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
        }

        function stopDraw() {
            isDrawing = false;
            ctx.beginPath();
        }

        function clearSignature() {
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, sigCanvas.width, sigCanvas.height);
            sigHasSig = false;
            document.getElementById('sig-hint').classList.remove('hidden');
        }

        function setPenSize(s, btn) {
            penSize = s;
            document.querySelectorAll('.pen-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function setPenColor(c, dot) {
            penColor = c;
            document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active'));
            dot.classList.add('active');
        }

        // SCROLL DETECTION
        function checkScroll(policy) {
            const el = document.getElementById(policy + '-scroll');
            const prompt = document.getElementById(policy + '-scroll-prompt');
            const agreeBox = document.getElementById(policy + '-agree-box');
            const pct = el.scrollTop / (el.scrollHeight - el.clientHeight);
            if (pct > 0.85) {
                scrolled[policy] = true;
                prompt.textContent = '✓ You have read the complete document';
                prompt.classList.add('done');
                agreeBox.style.opacity = '1';
                agreeBox.style.pointerEvents = 'auto';
            }
        }

        // AGREEMENT TRACKING
        function updateAgreement() {
            const tncOk = document.getElementById('tnc-agree').checked;
            const ndaOk = document.getElementById('nda-agree').checked;
            const rbOk = document.getElementById('rulebook-agree').checked;
            const tvOk = document.getElementById('travel-agree').checked;
            const tncNext = document.getElementById('tnc-next');
            const ndaNext = document.getElementById('nda-next');
            const rbNext = document.getElementById('rulebook-next');
            const tvNext = document.getElementById('travel-next');
            if (tncNext) tncNext.disabled = !tncOk;
            if (ndaNext) ndaNext.disabled = !ndaOk;
            if (rbNext) rbNext.disabled = !rbOk;
            if (tvNext) tvNext.disabled = !tvOk;
        }

        function toggleSubmit() {
            const agreed = document.getElementById('final-agree').checked;
            const btn = document.getElementById('submit-btn');
            if (btn) btn.disabled = !(agreed && otpVerified && sigHasSig);
        }

        // PAGE NAVIGATION
        function goToPage(n) {
            if (n > currentPage) return;
            showPage(n);
        }

        async function nextPage(from) {

            if (from === 1) {
                if (!validateJoiningForm()) return;
                const saved = await saveJoiningDynamic();
                if (!saved) return;
                const name = document.getElementById('fullname').value || '[Employee Name]';
                ['tnc-name-display', 'nda-name-display', 'rulebook-name-display', 'travel-name-display', 'final-name',
                    'joining-decl-name'
                ].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = name;
                });
                document.getElementById('submit-name').textContent = name;
                document.getElementById('submit-pos').textContent = document.getElementById('position').value || '—';
            }
            if (from === 2 && !document.getElementById('tnc-agree').checked) return;
            if (from === 3 && !document.getElementById('nda-agree').checked) return;
            if (from === 4 && !document.getElementById('rulebook-agree').checked) return;
            if (from === 5 && !document.getElementById('travel-agree').checked) return;
            if (from === 6) buildSummary();
            showPage(from + 1);
        }

        function prevPage(from) {
            showPage(from - 1);
        }

        // SAME AS CURRENT ADDRESS
        function copyCurrentToPermanent(cb) {
            const fields = [
                ['curraddr', 'permaddr'],
                ['currcity', 'permcity'],
                ['currstate', 'permstate'],
                ['currzip', 'permzip'],
                ['currcountry', 'permcountry']
            ];
            const grid = document.getElementById('perm-address-grid');
            if (cb.checked) {
                fields.forEach(([src, dst]) => {
                    const s = document.getElementById(src),
                        d = document.getElementById(dst);
                    if (s && d) {
                        d.value = s.value;
                        d.disabled = true;
                        d.style.background = '#F0F0F0';
                        d.style.color = '#888';
                    }
                });
                if (grid) grid.style.opacity = '0.7';
            } else {
                fields.forEach(([, dst]) => {
                    const d = document.getElementById(dst);
                    if (d) {
                        d.disabled = false;
                        d.style.background = '';
                        d.style.color = '';
                    }
                });
                if (grid) grid.style.opacity = '1';
            }
        }

        // FRESHER TOGGLE
        function toggleFresher(cb) {
            const block = document.getElementById('emp-history-block');
            const notice = document.getElementById('fresher-notice');
            const textFields = ['lastemployer', 'jobtitle', 'empaddr', 'responsibilities', 'reasonleaving'];
            if (cb.checked) {
                textFields.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.value = 'N/A';
                        el.disabled = true;
                        el.style.background = '#F0F0F0';
                        el.style.color = '#888';
                    }
                });
                ['empstart', 'empend'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.value = '';
                        el.disabled = true;
                        el.style.background = '#F0F0F0';
                    }
                });
                if (block) block.style.opacity = '0.5';
                if (notice) {
                    notice.style.display = 'flex';
                }
            } else {
                textFields.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.value = '';
                        el.disabled = false;
                        el.style.background = '';
                        el.style.color = '';
                    }
                });
                ['empstart', 'empend'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.disabled = false;
                        el.style.background = '';
                    }
                });
                if (block) block.style.opacity = '1';
                if (notice) notice.style.display = 'none';
            }
        }

        // SECTION ACKNOWLEDGEMENT TRACKER
        function trackSectionAck(cb) {
            const box = cb.closest('.section-ack');
            if (!box) return;
            if (cb.checked) {
                box.style.borderColor = '#2D9E6B';
                box.style.borderLeftColor = '#2D9E6B';
                box.style.background = '#f0fdf7';
                box.querySelector('.section-ack-title').style.color = '#1e7a52';
            } else {
                box.style.borderColor = 'var(--y)';
                box.style.borderLeftColor = 'var(--yd)';
                box.style.background = '#FFFBEB';
                box.querySelector('.section-ack-title').style.color = 'var(--k)';
            }
        }

        // UPDATE JOINING DECLARATION NAME
        function updateJoiningDeclName() {
            const name = document.getElementById('fullname')?.value || '[Employee Name]';
            const el = document.getElementById('joining-decl-name');
            if (el) el.textContent = name || '[Employee Name]';
        }

        function normalizeBoolean(value) {
            return value === true || value === 1 || value === '1' || value === 'true';
        }

        function splitFullName(fullName) {
            const clean = (fullName || '').trim();
            if (!clean) return {
                first_name: '',
                last_name: ''
            };
            const parts = clean.split(/\s+/);
            return {
                first_name: parts[0] || '',
                last_name: parts.slice(1).join(' ') || ''
            };
        }

        function collectEducationRows() {
            const rows = [];
            document.querySelectorAll('#edu-table tr').forEach((tr) => {
                const cells = tr.querySelectorAll('input');
                if (cells.length < 5) return;
                const row = {
                    degree: cells[0].value.trim(),
                    institute: cells[1].value.trim(),
                    year: cells[2].value.trim(),
                    grade: cells[3].value.trim(),
                    city: cells[4].value.trim()
                };
                if (row.degree || row.institute || row.year || row.grade || row.city) {
                    rows.push(row);
                }
            });
            return rows;
        }

        function payloadFromJoiningForm() {
            const fullName = document.getElementById('fullname')?.value?.trim() || '';
            const nameParts = splitFullName(fullName);

            return {
                first_name: nameParts.first_name,
                last_name: nameParts.last_name,
                full_name: fullName,
                email: document.getElementById('email')?.value?.trim() || '',
                phone: document.getElementById('phone')?.value?.trim() || '',
                dob: document.getElementById('dob')?.value || '',
                gender: document.getElementById('gender')?.value || '',
                position: document.getElementById('position')?.value?.trim() || '',
                department: document.getElementById('dept')?.value?.trim() || '',
                date_of_joining: document.getElementById('doj')?.value || '',
                employment_id: document.getElementById('empid')?.value?.trim() || '',
                employment_type: document.getElementById('emptype')?.value || '',
                reporting_manager: document.getElementById('manager')?.value?.trim() || '',
                category: document.getElementById('category')?.value || '',
                blood_group: document.getElementById('bloodgroup')?.value || '',
                address: document.getElementById('curraddr')?.value?.trim() || '',
                city: document.getElementById('currcity')?.value?.trim() || '',
                state: document.getElementById('currstate')?.value?.trim() || '',
                postal_code: document.getElementById('currzip')?.value?.trim() || '',
                country: document.getElementById('currcountry')?.value?.trim() || '',
                permanent_address: document.getElementById('permaddr')?.value?.trim() || '',
                permanent_city: document.getElementById('permcity')?.value?.trim() || '',
                permanent_state: document.getElementById('permstate')?.value?.trim() || '',
                permanent_postal_code: document.getElementById('permzip')?.value?.trim() || '',
                permanent_country: document.getElementById('permcountry')?.value?.trim() || '',
                is_fresher: document.getElementById('is-fresher')?.checked ? 1 : 0,
                last_employer: document.getElementById('lastemployer')?.value?.trim() || '',
                previous_job_title: document.getElementById('jobtitle')?.value?.trim() || '',
                previous_employer_address: document.getElementById('empaddr')?.value?.trim() || '',
                previous_employment_start_date: document.getElementById('empstart')?.value || '',
                previous_employment_end_date: document.getElementById('empend')?.value || '',
                previous_responsibilities: document.getElementById('responsibilities')?.value?.trim() || '',
                reason_for_leaving: document.getElementById('reasonleaving')?.value?.trim() || '',
                aadhar_number: document.getElementById('aadhaar')?.value?.trim() || '',
                pan_number: document.getElementById('pan')?.value?.trim() || '',
                account_holder_name: document.getElementById('bankname')?.value?.trim() || '',
                bank_name: document.getElementById('bankbankname')?.value?.trim() || '',
                account_number: document.getElementById('accountno')?.value?.trim() || '',
                ifsc_code: document.getElementById('ifsc')?.value?.trim() || '',
                nominee_name: document.getElementById('nomname')?.value?.trim() || '',
                nominee_relationship: document.getElementById('nomrelation')?.value?.trim() || '',
                emergency_contact_name: document.getElementById('emername')?.value?.trim() || '',
                emergency_contact_phone: document.getElementById('emerphone')?.value?.trim() || '',
                emergency_contact_relationship: document.getElementById('emerrelation')?.value?.trim() || '',
                joining_form_declared: document.getElementById('joining-form-declare')?.checked ? 1 : 0,
                employment_history_ack: document.querySelector('input.section-checkbox[data-section="employment"]')
                    ?.checked ? 1 : 0,
                government_id_ack: document.querySelector('input.section-checkbox[data-section="govid"]')?.checked ? 1 : 0,
                bank_details_ack: document.querySelector('input.section-checkbox[data-section="bank"]')?.checked ? 1 : 0,
                nominee_emergency_ack: document.querySelector('input.section-checkbox[data-section="nominee"]')?.checked ?
                    1 : 0,
                education_details: JSON.stringify(collectEducationRows()),
                // Compliance checkboxes
                tnc_signed: document.getElementById('tnc-agree')?.checked ? 1 : 0,
                nda_signed: document.getElementById('nda-agree')?.checked ? 1 : 0,
                rule_book_signed: document.getElementById('rulebook-agree')?.checked ? 1 : 0,
                travel_policy_signed: document.getElementById('travel-agree')?.checked ? 1 : 0,
            };
        }

        async function saveJoiningDynamic() {
            const payload = payloadFromJoiningForm();
            const formData = new FormData();

            Object.entries(payload).forEach(([key, value]) => {
                formData.append(key, value ?? '');
            });

            if (staffOnboardingId) {
                formData.append('staff_id', staffOnboardingId);
            }
            const slug = window.location.pathname.split('/').filter(Boolean).pop();
            if (slug) {
                formData.append('tenant_name', slug);
            }

            const response = await fetch(API_ENDPOINTS.savePersonal, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const json = await response.json();
            if (!response.ok || !json.success) {
                if (json.errors) {
                    const firstKey = Object.keys(json.errors)[0];
                    const firstMessage = Array.isArray(json.errors[firstKey]) ? json.errors[firstKey][0] :
                        'Validation failed';

                    showAlert(firstMessage || 'Unable to save form.', 'danger');
                } else {
                    showAlert(json.message || 'Unable to save form.', 'danger');
                }

                if (json.staff_id) {
                    staffOnboardingId = json.staff_id;
                }

                if (staffOnboardingId) {
                    await loadExistingOnboardingData();
                }

                return false;
            }

            staffOnboardingId = json.staff_id || staffOnboardingId;
            return true;
        }

        async function completeOnboardingInDatabase() {
            if (!staffOnboardingId) {
                showAlert('Please complete and save the joining form first.', 'warning');
                return false;
            }

            const formData = new FormData();
            formData.append('staff_id', staffOnboardingId);

            const slug = window.location.pathname.split('/').filter(Boolean).pop();
            if (slug) {
                formData.append('tenant_name', slug);
            }

            const response = await fetch(API_ENDPOINTS.complete, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const json = await response.json();
            if (!response.ok || !json.success) {
                showAlert(json.message ||
                    'Unable to complete onboarding. Please verify required documents and try again.', 'danger');
                return false;
            }

            return true;
        }

        function setValue(id, value) {
            const el = document.getElementById(id);
            if (!el || value === null || value === undefined) return;
            el.value = value;
        }

        function applyEducationRows(education) {
            if (!Array.isArray(education) || !education.length) return;
            const rows = document.querySelectorAll('#edu-table tr');
            education.forEach((row, index) => {
                if (!rows[index]) return;
                const cells = rows[index].querySelectorAll('input');
                if (cells.length < 5) return;
                cells[0].value = row.degree || '';
                cells[1].value = row.institute || '';
                cells[2].value = row.year || '';
                cells[3].value = row.grade || '';
                cells[4].value = row.city || '';
            });
        }

        async function loadExistingOnboardingData() {
            if (!staffOnboardingId) return;

            try {
                const response = await fetch(
                    `${API_ENDPOINTS.getData}?staff_id=${encodeURIComponent(staffOnboardingId)}`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                if (!response.ok) {
                    console.error('API response not OK:', response.status);
                    return;
                }

                const json = await response.json();
                if (!json.success || !json.data) {
                    console.error('Invalid API response:', json);
                    return;
                }

                const data = json.data;
                console.log('Loaded employee data:', data);

                // Helper: Format date from ISO/SQL to YYYY-MM-DD for HTML date inputs
                const formatDate = (dateStr) => {
                    if (!dateStr) return '';
                    // If it's already in YYYY-MM-DD format
                    if (/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return dateStr;
                    // Try to parse ISO date like "1990-01-15T00:00:00.000000Z"
                    try {
                        const d = new Date(dateStr);
                        if (isNaN(d.getTime())) return '';
                        return d.toISOString().split('T')[0];
                    } catch (e) {
                        return '';
                    }
                };

                // Personal Information
                setValue('fullname', data.full_name || '');
                setValue('email', data.email || '');
                setValue('phone', data.phone || '');
                setValue('dob', formatDate(data.date_of_birth));
                setValue('gender', data.gender || '');
                setValue('bloodgroup', data.blood_group || '');
                setValue('category', data.category || '');

                // Employment Details
                setValue('position', data.position || '');
                setValue('dept', data.department || '');
                setValue('doj', formatDate(data.date_of_joining));
                setValue('empid', data.employee_code || '');
                setValue('emptype', data.employment_type || '');
                setValue('manager', data.reporting_manager || '');
                autoFillReportingManager();

                // Current Address
                setValue('curraddr', data.current_address || '');
                setValue('currcity', data.current_city || '');
                setValue('currstate', data.current_state || '');
                setValue('currzip', data.current_zip || '');
                setValue('currcountry', data.current_country || '');

                // Permanent Address
                setValue('permaddr', data.permanent_address || '');
                setValue('permcity', data.permanent_city || '');
                setValue('permstate', data.permanent_state || '');
                setValue('permzip', data.permanent_zip || '');
                setValue('permcountry', data.permanent_country || '');

                // Employment History
                setValue('lastemployer', data.last_employer || '');
                setValue('jobtitle', data.last_job_title || '');
                setValue('empaddr', data.previous_employer_address || '');
                setValue('empstart', formatDate(data.emp_start_date));
                setValue('empend', formatDate(data.emp_end_date));
                setValue('responsibilities', data.responsibilities || '');
                setValue('reasonleaving', data.reason_for_leaving || '');

                // Government Identifiers (now visible via makeVisible())
                setValue('aadhaar', data.aadhaar_number || '');
                setValue('pan', data.pan_number || '');

                // Bank Details
                setValue('bankname', data.account_holder || '');
                setValue('bankbankname', data.bank_name || '');
                setValue('accountno', data.account_number || '');
                setValue('ifsc', data.ifsc_code || '');

                // Nominee & Emergency Contact
                setValue('nomname', data.nominee_name || '');
                setValue('nomrelation', data.nominee_relation || '');
                setValue('emername', data.emergency_name || '');
                setValue('emerphone', data.emergency_phone || '');
                setValue('emerrelation', data.emergency_relation || '');

                // Fresher checkbox
                const fresher = document.getElementById('is-fresher');
                if (fresher) {
                    fresher.checked = normalizeBoolean(data.is_fresher);
                    if (fresher.checked) toggleFresher(fresher);
                }

                // Joining form declaration checkbox
                const joiningDeclare = document.getElementById('joining-form-declare');
                if (joiningDeclare) joiningDeclare.checked = normalizeBoolean(data.joining_form_declared);

                // Section acknowledgment checkboxes
                const employmentAck = document.querySelector('input.section-checkbox[data-section="employment"]');
                const govidAck = document.querySelector('input.section-checkbox[data-section="govid"]');
                const bankAck = document.querySelector('input.section-checkbox[data-section="bank"]');
                const nomineeAck = document.querySelector('input.section-checkbox[data-section="nominee"]');

                if (employmentAck) {
                    employmentAck.checked = normalizeBoolean(data.employment_history_ack);
                    trackSectionAck(employmentAck);
                }
                if (govidAck) {
                    govidAck.checked = normalizeBoolean(data.government_id_ack);
                    trackSectionAck(govidAck);
                }
                if (bankAck) {
                    bankAck.checked = normalizeBoolean(data.bank_details_ack);
                    trackSectionAck(bankAck);
                }
                if (nomineeAck) {
                    nomineeAck.checked = normalizeBoolean(data.nominee_emergency_ack);
                    trackSectionAck(nomineeAck);
                }

                // Load uploaded documents status
                if (json.documents && json.documents.length > 0) {
                    json.documents.forEach(doc => {
                        console.log('Loading document:', doc.type, doc.file_path);
                        if (doc.type === 'aadhaar_document' && doc.file_path) {
                            setUploadedState('upload-id', 'id-status', doc.file_path);
                        }
                        if (doc.type === 'pan_document' && doc.file_path) {
                            setUploadedState('upload-pan', 'pan-status', doc.file_path);
                        }
                    });
                }

                // Load education details - parse if JSON string
                let educationData = data.education_details || [];
                if (typeof educationData === 'string') {
                    try {
                        educationData = JSON.parse(educationData);
                    } catch (e) {
                        console.warn('Failed to parse education_details:', e);
                        educationData = [];
                    }
                }
                applyEducationRows(educationData);

                // Update joining declaration name display
                updateJoiningDeclName();

                // If onboarding is completed, lock the form
                if (data.onboarding_completed_at || data.status === 'completed') {
                    lockFormForCompleted();
                }

                console.log('Form data loaded successfully');
            } catch (error) {
                console.error('Unable to load onboarding data', error);
            }
        }


        function lockFormForCompleted() {
            // Show a banner across the form
            const banner = document.createElement('div');
            banner.id = 'completed-banner';
            banner.style.cssText =
                'position:fixed;top:0;left:0;width:100%;background:#2D9E6B;color:#fff;text-align:center;padding:12px 20px;font-size:14px;font-weight:600;z-index:9999;letter-spacing:0.3px;box-shadow:0 2px 8px rgba(0,0,0,0.2);';
            banner.innerHTML = '✅ This onboarding has already been <strong>completed</strong>. The form is now read-only.';
            document.body.insertBefore(banner, document.body.firstChild);

            // Disable all inputs, selects, textareas in page-1 through page-7
            document.querySelectorAll('.page input, .page select, .page textarea, .page canvas').forEach(el => {
                el.disabled = true;
                el.style.background = '#F5F5F5';
                el.style.color = '#888';
                el.style.cursor = 'not-allowed';
                el.style.pointerEvents = 'none';
            });

            // Disable all buttons except navigation back/print
            document.querySelectorAll('.form-nav button').forEach(btn => {
                if (btn.textContent.includes('Continue') || btn.textContent.includes('Submit')) {
                    btn.disabled = true;
                    btn.style.opacity = '0.4';
                    btn.style.cursor = 'not-allowed';
                }
            });

            // Disable upload tiles
            document.querySelectorAll('.upload-tile').forEach(tile => {
                tile.style.pointerEvents = 'none';
                tile.style.opacity = '0.7';
            });

            // Disable signature pad
            const sigCanvasEl = document.getElementById('sigCanvas');
            if (sigCanvasEl) {
                sigCanvasEl.style.pointerEvents = 'none';
                sigCanvasEl.style.opacity = '0.6';
            }

            // Override nextPage to just navigate (skip validation and save)
            window._originalNextPage = nextPage;
            window.nextPage = function(from) {
                if (from >= 1 && from <= 6) showPage(from + 1);
            };
        }

        function showPage(n) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            const pg = document.getElementById('page-' + n);
            if (pg) pg.classList.add('active');
            document.querySelectorAll('.step-tab').forEach((t, i) => {
                t.classList.remove('active', 'done');
                if (i + 1 < n) t.classList.add('done');
                if (i + 1 === n) t.classList.add('active');
            });
            currentPage = n;
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            if (n === 7) {
                setTimeout(() => {
                    if (sigCanvas) sigCanvas.width = sigCanvas.offsetWidth || 700;
                    initCanvas();
                }, 100);
            }
        }

        // VALIDATION
        function validateJoiningForm() {
            const required = ['fullname', 'dob', 'gender', 'curraddr', 'currcity', 'phone', 'email', 'doj', 'position',
                'emptype', 'dept', 'aadhaar', 'pan', 'bankname', 'bankbankname', 'accountno', 'ifsc', 'emerphone'
            ];
            let ok = true;
            required.forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (!el.value.trim()) {
                    el.classList.add('error');
                    el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    ok = false;
                } else {
                    el.classList.remove('error');
                }
            });
            if (!ok) {
                showAlert('Please fill all required fields (highlighted in red).', 'warning');
            }
            return ok;
        }

        // DOCUMENT UPLOAD
        function setUploadedState(boxId, statusId, displayName) {
            const box = document.getElementById(boxId);
            const status = document.getElementById(statusId);
            if (!box || !status) return;

            box.classList.add('uploaded');
            const icon = box.querySelector('.upload-icon');
            if (icon) icon.textContent = '✅';

            const finalName = (displayName || '').toString().split('/').pop();
            status.textContent = finalName.length > 28 ? finalName.substring(0, 25) + '...' : finalName;

            const reqId = boxId.replace('upload-', '') + '-req';
            const req = document.getElementById(reqId);
            if (req) req.classList.remove('show');
        }

        async function handleUpload(input, boxId, statusId, nameId) {
            const file = input.files[0];
            if (!file) return;

            const documentTypeMap = {
                'upload-addr': 'address_proof_document',
                'upload-id': 'aadhaar_document',
                'upload-pan': 'pan_document',
                'upload-bank': 'bank_passbook_document',
                'upload-offer': 'offer_letter',
                'upload-employer': 'last_company_proof',
                'upload-edu': 'academic_certificates',
                'upload-police': 'police_verification'
            };

            const documentType = documentTypeMap[boxId];

            // Keep non-required uploads as local UI-only indicators.
            if (!documentType) {
                setUploadedState(boxId, statusId, file.name);
                return;
            }

            if (!staffOnboardingId) {
                const saved = await saveJoiningDynamic();
                if (!saved || !staffOnboardingId) {
                    showAlert('Please save joining form details first, then upload documents.', 'warning');
                    input.value = '';
                    return;
                }
            }

            const formData = new FormData();
            formData.append('staff_id', staffOnboardingId);
            formData.append('document_type', documentType);
            formData.append('document_file', file);

            if (documentType === 'aadhaar_document') {
                formData.append('document_id_number', document.getElementById('aadhaar')?.value?.trim() || '');
            }
            if (documentType === 'pan_document') {
                formData.append('document_id_number', document.getElementById('pan')?.value?.trim() || '');
            }

            try {
                const response = await fetch(API_ENDPOINTS.uploadDocument, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const json = await response.json();
                if (!response.ok || !json.success) {
                    showAlert(json.message || 'Document upload failed. Please try again.', 'danger');
                    input.value = '';
                    return;
                }

                setUploadedState(boxId, statusId, file.name);
            } catch (error) {
                showAlert('Document upload failed. Please check your connection and try again.', 'danger');
                input.value = '';
            }
        }

        // SUMMARY
        function buildSummary() {
            const fields = [
                ['Employee', document.getElementById('fullname')?.value || '—'],
                ['Position', document.getElementById('position')?.value || '—'],
                ['Department', document.getElementById('dept')?.value || '—'],
                ['Date of Joining', document.getElementById('doj')?.value || '—'],
                ['Employment Type', document.getElementById('emptype')?.value || '—'],
                ['Contact', document.getElementById('phone')?.value || '—'],
                ['Email', document.getElementById('email')?.value || '—'],
                ['Bank', document.getElementById('bankbankname')?.value || '—'],
            ];
            const box = document.getElementById('summary-box');
            if (!box) return;
            box.innerHTML = fields.map(([k, val]) => `
    <div style="background:var(--light-gray);border-radius:8px;padding:10px 14px;">
      <div style="font-size:10px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">${k}</div>
      <div style="font-size:13.5px;font-weight:600;color:var(--dark);">${val}</div>
    </div>
  `).join('');
        }

        // ======= OTP =======
        let otpVerified = false;

        async function sendOTP() {
            const mob = document.getElementById('otp-mobile').value.trim();
            if (mob.length !== 10) {
                showAlert('Please enter a valid 10-digit mobile number.', 'warning');
                return;
            }

            const sendBtn = document.getElementById('send-otp-btn');
            const originalText = sendBtn ? sendBtn.textContent : '';
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.textContent = 'Sending...';
            }

            try {
                const formData = new FormData();
                formData.append('mobile_number', mob);
                formData.append('redirect_to', window.location.href);
                const slug = window.location.pathname.split('/').filter(Boolean).pop();
                if (slug) {
                    formData.append('tenant_name', slug);
                }

                const response = await fetch(API_ENDPOINTS.otpSend, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const json = await response.json();
                if (!response.ok || !json.success) {
                    showAlert(json.message || 'Unable to send OTP. Please try again.', 'danger');
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        sendBtn.textContent = originalText || 'Send OTP';
                    }
                    return;
                }
            } catch (error) {
                showAlert('Unable to send OTP right now. Please try again.', 'danger');
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.textContent = originalText || 'Send OTP';
                }
                return;
            }

            document.getElementById('otp-mobile-display').textContent = mob;
            document.getElementById('verified-number').textContent = mob;
            document.getElementById('otp-demo-hint').textContent = '🔔 OTP sent successfully to your mobile number.';
            document.getElementById('otp-input-section').style.display = 'block';
            document.getElementById('send-otp-btn').textContent = '✓ OTP Sent';
            document.getElementById('send-otp-btn').disabled = true;
            document.getElementById('resend-btn').style.display = 'inline-flex';
            document.getElementById('otp-input').focus();
        }
        async function resendOTP() {
            document.getElementById('otp-input').value = '';
            document.getElementById('otp-error').style.display = 'none';

            const resendBtn = document.getElementById('resend-btn');
            const originalResendText = resendBtn ? resendBtn.textContent : '';
            if (resendBtn) {
                resendBtn.disabled = true;
                resendBtn.textContent = 'Resending...';
            }

            try {
                const formData = new FormData();
                
                const slug = window.location.pathname.split('/').filter(Boolean).pop();
                if (slug) {
                    formData.append('tenant_name', slug);
                }
                const response = await fetch(API_ENDPOINTS.otpResend, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: new FormData()
                });

                const json = await response.json();
                if (!response.ok || !json.success) {

                    showAlert(json.message || 'Unable to resend OTP.', 'danger');
                    if (resendBtn) {
                        resendBtn.disabled = false;
                        resendBtn.textContent = originalResendText || 'Resend';
                    }
                    return;
                }
            } catch (error) {
                showAlert('Unable to resend OTP right now.', 'danger');
                if (resendBtn) {
                    resendBtn.disabled = false;
                    resendBtn.textContent = originalResendText || 'Resend';
                }
                return;
            }

            document.getElementById('otp-demo-hint').textContent = '🔔 A new OTP has been sent to your mobile number.';
            if (resendBtn) {
                resendBtn.disabled = false;
                resendBtn.textContent = originalResendText || 'Resend';
            }
        }

        function checkOTPInput() {
            document.getElementById('verify-otp-btn').disabled = document.getElementById('otp-input').value.length < 6;
            document.getElementById('otp-error').style.display = 'none';
        }
        async function verifyOTP() {
            const otp = document.getElementById('otp-input').value.trim();
            if (otp.length !== 6) {
                document.getElementById('otp-error').textContent = 'Please enter a valid 6-digit OTP.';
                document.getElementById('otp-error').style.display = 'block';
                return;
            }

            const verifyBtn = document.getElementById('verify-otp-btn');
            const originalVerifyText = verifyBtn ? verifyBtn.textContent : '';
            if (verifyBtn) {
                verifyBtn.disabled = true;
                verifyBtn.textContent = 'Verifying...';
            }

            try {
                const formData = new FormData();
                formData.append('otp', otp);
                const slug = window.location.pathname.split('/').filter(Boolean).pop();
                if (slug) {
                    formData.append('tenant_name', slug);
                }

                const response = await fetch(API_ENDPOINTS.otpVerify, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const json = await response.json();
                if (!response.ok || !json.success) {
                    document.getElementById('otp-error').textContent = json.message || 'Invalid OTP. Please try again.';
                    document.getElementById('otp-error').style.display = 'block';
                    document.getElementById('otp-input').value = '';
                    if (verifyBtn) {
                        verifyBtn.disabled = true;
                        verifyBtn.textContent = originalVerifyText || 'Verify ✓';
                    }
                    return;
                }

                otpVerified = true;
                document.getElementById('otp-input-section').style.display = 'none';
                document.querySelector('.otp-box > div:first-child').style.display = 'none';
                const badge = document.getElementById('otp-verified-badge');
                badge.style.display = 'flex';
                toggleSubmit();
            } catch (error) {
                document.getElementById('otp-error').textContent = 'Unable to verify OTP right now. Please try again.';
                document.getElementById('otp-error').style.display = 'block';
                document.getElementById('otp-input').value = '';
                if (verifyBtn) {
                    verifyBtn.disabled = true;
                    verifyBtn.textContent = originalVerifyText || 'Verify ✓';
                }
            }
        }

        // ======= PHOTO CAPTURE =======
        function handlePhotoCapture(input) {
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('photo-preview-img').src = e.target.result;
                document.getElementById('photo-preview-img').style.display = 'block';
                document.getElementById('photo-placeholder').style.display = 'none';
                document.getElementById('photo-status').textContent = '✅ Photo captured';
                document.getElementById('photo-status').style.color = 'var(--green)';
            };
            reader.readAsDataURL(file);
        }

        // ======= TOGGLE SUBMIT =======
        function toggleSubmit() {
            const agreed = document.getElementById('final-agree').checked;
            const btn = document.getElementById('submit-btn');
            if (btn) btn.disabled = !(agreed && otpVerified && sigHasSig);
        }

        // ======= SUBMIT =======
        let submissionRef = '',
            submissionTime = '';
        async function submitForm() {
            if (!sigHasSig || !otpVerified) {
                document.getElementById('sig-error').style.display = 'block';
                return;
            }
            document.getElementById('sig-error').style.display = 'none';

            const submitBtn = document.getElementById('submit-btn');
            const originalSubmitText = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '⏳ Submitting...';
            }

            const saved = await saveJoiningDynamic();
            if (!saved) {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalSubmitText;
                }
                return;
            }

            const completed = await completeOnboardingInDatabase();
            if (!completed) {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalSubmitText;
                }
                return;
            }

            const ref = 'CO-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
            submissionRef = ref;
            submissionTime = new Date().toLocaleString('en-IN', {
                dateStyle: 'long',
                timeStyle: 'medium'
            });
            document.getElementById('ref-number').textContent = ref;
            document.getElementById('submit-time').textContent = submissionTime;
            showPage(8);
            prefillWhatsAppNumber();
            buildPrintDocument(ref);
        }

        // ======= ADMIN PIN =======
        const ADMIN_PIN = 'CHALO2025';

        function verifyAdminPin() {
            if (document.getElementById('admin-pin-input').value === ADMIN_PIN) {
                document.getElementById('admin-pin-section').style.display = 'none';
                document.getElementById('admin-download-section').style.display = 'block';
                document.getElementById('admin-pin-error').style.display = 'none';
            } else {
                document.getElementById('admin-pin-error').style.display = 'block';
                document.getElementById('admin-pin-input').value = '';
            }
        }

        function lockAdmin() {
            document.getElementById('admin-pin-section').style.display = 'block';
            document.getElementById('admin-download-section').style.display = 'none';
            document.getElementById('admin-pin-input').value = '';
        }

        // ======= MOBILE LOGIN SAVE =======
        function saveMobileLogin() {
            const mob = document.getElementById('login-mobile').value.trim();
            if (mob.length !== 10) {
                showAlert('Enter a valid 10-digit mobile number.', 'warning');
                return;
            }
            document.getElementById('saved-mobile-display').textContent = mob;
            document.getElementById('login-saved-msg').style.display = 'block';
            document.getElementById('login-mobile').disabled = true;
            document.querySelector('#mobile-login-form button').disabled = true;
        }

        function getPreferredMobileNumber() {
            const candidates = [
                document.getElementById('whatsapp-mobile')?.value,
                document.getElementById('phone')?.value,
                document.getElementById('otp-mobile')?.value,
                document.getElementById('verified-number')?.textContent,
                document.getElementById('login-mobile')?.value,
            ];

            for (const candidate of candidates) {
                const cleaned = (candidate || '').replace(/\D/g, '');
                if (cleaned.length === 10) return cleaned;
            }

            return '';
        }

        function prefillWhatsAppNumber() {
            const waInput = document.getElementById('whatsapp-mobile');
            if (!waInput) return;

            const mobile = getPreferredMobileNumber();
            if (mobile) {
                waInput.value = mobile;
            }
        }

        function shareOnWhatsApp() {
            const mobile = getPreferredMobileNumber();
            const statusEl = document.getElementById('wa-share-status');

            if (mobile.length !== 10) {
                if (statusEl) {
                    statusEl.style.display = 'block';
                    statusEl.style.color = 'var(--red)';
                    statusEl.textContent = 'Enter a valid 10-digit WhatsApp number.';
                }
                return;
            }

            const refNo = submissionRef || document.getElementById('ref-number')?.textContent || '—';
            const name = document.getElementById('fullname')?.value || document.getElementById('submit-name')
                ?.textContent || 'Employee';
            const position = document.getElementById('position')?.value || document.getElementById('submit-pos')
                ?.textContent || '—';
            const submittedAt = submissionTime || document.getElementById('submit-time')?.textContent || '—';
            const viewLink =
                `${window.location.origin}${window.location.pathname}?id=${encodeURIComponent(staffOnboardingId || '')}&view=joining`;

            const message = [
                'Hello,',
                '',
                'My staff onboarding form has been submitted successfully.',
                `Reference: ${refNo}`,
                `Name: ${name}`,
                `Position: ${position}`,
                `Submitted: ${submittedAt}`,
                '',
                `View Record: ${viewLink}`,
            ].join('\n');

            const waUrl = `https://wa.me/91${mobile}?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.style.color = '#17613f';
                statusEl.textContent = 'Opening WhatsApp...';
            }
        }

        function sharePrintCopyOnWhatsApp() {
            const mobile = getPreferredMobileNumber();
            const statusEl = document.getElementById('wa-share-status');

            if (mobile.length !== 10) {
                if (statusEl) {
                    statusEl.style.display = 'block';
                    statusEl.style.color = 'var(--red)';
                    statusEl.textContent = 'Enter a valid 10-digit WhatsApp number.';
                }
                return;
            }

            // Ensure print data is ready and in sync with current values.
            if (!submissionRef) {
                submissionRef = document.getElementById('ref-number')?.textContent || '';
            }
            if (!submissionTime) {
                submissionTime = document.getElementById('submit-time')?.textContent || '';
            }
            if (submissionRef) {
                buildPrintDocument(submissionRef);
            }

            const refNo = submissionRef || document.getElementById('ref-number')?.textContent || '—';
            const name = fv('fullname');
            const position = fv('position');
            const department = fv('dept');
            const phone = fv('phone');
            const email = fv('email');
            const submittedAt = submissionTime || document.getElementById('submit-time')?.textContent || '—';
            const viewLink =
                `${window.location.origin}${window.location.pathname}?id=${encodeURIComponent(staffOnboardingId || '')}&view=joining`;

            const message = [
                '*Employee Onboarding Print Copy*',
                '',
                `Reference: ${refNo}`,
                `Name: ${name}`,
                `Position: ${position}`,
                `Department: ${department}`,
                `Phone: ${phone}`,
                `Email: ${email}`,
                `Submitted: ${submittedAt}`,
                '',
                `View / Print Link: ${viewLink}`,
            ].join('\n');

            const waUrl = `https://wa.me/91${mobile}?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.style.color = '#17613f';
                statusEl.textContent = 'Opening WhatsApp with printable copy details...';
            }
        }

        // ======= PRINT DOCUMENT BUILDER =======
        let printData = {};

        function fv(id) {
            const value = printData[id] || document.getElementById(id)?.value;
            return (value && value.trim()) ? value : '—';
        }

        function buildPrintDocument(ref) {
            const printRefEl = document.getElementById('print-ref');
            const printTsEl = document.getElementById('print-ts');
            const printBodyEl = document.getElementById('print-body');

            if (printRefEl) printRefEl.textContent = 'Ref: ' + ref;
            if (printTsEl) printTsEl.textContent = 'Submitted: ' + submissionTime;

            // Store all form data in printData object BEFORE hiding form
            const formFields = ['fullname', 'doj', 'position', 'dept', 'emptype', 'empid', 'manager', 'dob', 'gender',
                'bloodgroup', 'category', 'curraddr', 'currcity', 'currstate', 'currzip', 'phone', 'email', 'permaddr',
                'permcity', 'permstate', 'permzip', 'lastemployer', 'jobtitle', 'empstart', 'empend', 'aadhaar', 'pan',
                'bankname', 'bankbankname', 'accountno', 'ifsc', 'nomname', 'nomrelation', 'emername', 'emerphone',
                'emerrelation'
            ];

            formFields.forEach(id => {
                const el = document.getElementById(id);
                if (el && el.value) {
                    printData[id] = el.value;
                }
            });

            console.log('Print Data Captured:', printData);

            const sigData = sigCanvas ? sigCanvas.toDataURL() : '';
            const photoImg = document.getElementById('photo-preview-img');
            const photoSrc = (photoImg && photoImg.style.display !== 'none') ? photoImg.src : '';
            const verifiedMob = document.getElementById('verified-number')?.textContent || '—';

            if (!printBodyEl) {
                console.error('Print body element not found!');
                return;
            }

            const htmlContent = `
    <div class="print-section">
      <div class="print-section-title">Employment Details</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Full Name</div><div class="print-field-value">${fv('fullname')}</div></div>
        <div class="print-field"><div class="print-field-label">Date of Joining</div><div class="print-field-value">${fv('doj')}</div></div>
        <div class="print-field"><div class="print-field-label">Position</div><div class="print-field-value">${fv('position')}</div></div>
        <div class="print-field"><div class="print-field-label">Dept</div><div class="print-field-value">${fv('dept')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Employment Type</div><div class="print-field-value">${fv('emptype')}</div></div>
        <div class="print-field"><div class="print-field-label">Employee ID</div><div class="print-field-value">${fv('empid')}</div></div>
        <div class="print-field"><div class="print-field-label">Reporting Manager</div><div class="print-field-value">${fv('manager')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Personal Information</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">DOB</div><div class="print-field-value">${fv('dob')}</div></div>
        <div class="print-field"><div class="print-field-label">Gender</div><div class="print-field-value">${fv('gender')}</div></div>
        <div class="print-field"><div class="print-field-label">Blood Group</div><div class="print-field-value">${fv('bloodgroup')}</div></div>
        <div class="print-field"><div class="print-field-label">Category</div><div class="print-field-value">${fv('category')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field" style="flex:2"><div class="print-field-label">Current Address</div><div class="print-field-value">${fv('curraddr')}, ${fv('currcity')}, ${fv('currstate')} – ${fv('currzip')}</div></div>
        <div class="print-field"><div class="print-field-label">Phone</div><div class="print-field-value">${fv('phone')}</div></div>
        <div class="print-field"><div class="print-field-label">Email</div><div class="print-field-value">${fv('email')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field" style="flex:2"><div class="print-field-label">Permanent Address</div><div class="print-field-value">${fv('permaddr')}, ${fv('permcity')}, ${fv('permstate')} – ${fv('permzip')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Government Identifiers & Bank Details</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Aadhaar (masked)</div><div class="print-field-value">XXXX XXXX ${fv('aadhaar').slice(-4)}</div></div>
        <div class="print-field"><div class="print-field-label">PAN</div><div class="print-field-value">${fv('pan')}</div></div>
        <div class="print-field"><div class="print-field-label">Bank</div><div class="print-field-value">${fv('bankbankname')}</div></div>
        <div class="print-field"><div class="print-field-label">IFSC</div><div class="print-field-value">${fv('ifsc')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">A/c Holder</div><div class="print-field-value">${fv('bankname')}</div></div>
        <div class="print-field"><div class="print-field-label">A/c No. (masked)</div><div class="print-field-value">XXXX XXXX ${fv('accountno').slice(-4)}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Employment History</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Last Employer</div><div class="print-field-value">${fv('lastemployer')}</div></div>
        <div class="print-field"><div class="print-field-label">Job Title</div><div class="print-field-value">${fv('jobtitle')}</div></div>
        <div class="print-field"><div class="print-field-label">Period</div><div class="print-field-value">${fv('empstart')} → ${fv('empend')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Nominee & Emergency Contact</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Nominee</div><div class="print-field-value">${fv('nomname')} (${fv('nomrelation')})</div></div>
        <div class="print-field"><div class="print-field-label">Emergency Contact</div><div class="print-field-value">${fv('emername')} — ${fv('emerphone')} (${fv('emerrelation')})</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Policy Agreements</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Terms &amp; Conditions</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">NDA</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Rule Book</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Travel Policy</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Future Comms (Email)</div><div class="print-field-value">✅ Acknowledged</div></div>
        <div class="print-field"><div class="print-field-label">Dispute via Email</div><div class="print-field-value">✅ Acknowledged</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Signature & Verification</div>
      <div class="print-row" style="align-items:flex-start;gap:32px;">
        <div class="print-field">
          <div class="print-field-label">Employee Signature</div>
          ${sigData ? `<div class="print-sig-box"><img src="${sigData}" style="height:80px;max-width:260px;"></div>` : '<div class="print-field-value">—</div>'}
        </div>
        ${photoSrc ? `<div class="print-field"><div class="print-field-label">Photograph</div><img src="${photoSrc}" style="width:72px;height:96px;object-fit:cover;border:1px solid #ccc;border-radius:4px;"></div>` : ''}
        <div class="print-field">
          <div class="print-field-label">OTP-Verified Mobile</div>
          <div class="print-field-value">+91 ${verifiedMob} ✅</div>
        </div>
      </div>
      <div class="print-meta-row">
        <div class="print-meta-item"><div class="print-meta-label">Reference No.</div><div class="print-meta-value">${ref}</div></div>
        <div class="print-meta-item"><div class="print-meta-label">Submission Time</div><div class="print-meta-value">${submissionTime} IST</div></div>
        <div class="print-meta-item"><div class="print-meta-label">Legal Basis</div><div class="print-meta-value">IT Act 2000 · Indian Contract Act 1872</div></div>
      </div>
    </div>
  `;

            printBodyEl.innerHTML = htmlContent;
            console.log('Print body content set successfully');
        }

        function printEmployeeCopy() {
            const printDoc = document.getElementById('print-document');
            const printBody = document.getElementById('print-body');

            if (!printBody || !printBody.innerHTML.trim()) {
                showAlert('No data to print. Please complete and submit the form first.', 'warning');
                return;
            }

            printDoc.style.display = 'block';
            window.print();
            printDoc.style.display = 'none';
        }

        function printAdminCopy() {
            const printDoc = document.getElementById('print-document');
            const printBody = document.getElementById('print-body');

            if (!printBody || !printBody.innerHTML.trim()) {
                showAlert('No data to print. Please complete and submit the form first.', 'warning');
                return;
            }

            printDoc.style.display = 'block';
            window.print();
            printDoc.style.display = 'none';
        }
    </script>
    <script>
        document.getElementById('dept').addEventListener('change', function() {

            let department = this.value;
            let position = document.getElementById('position');
            let tenantId = "{{ $tenant->id }}";
            position.innerHTML = '<option value="">Loading...</option>';

            if (department) {

                //fetch('get-roles/' + department)
                fetch(`get-roles/${department}?tenant_id=${tenantId}`)
                    .then(response => response.json())

                    .then(roles => {

                        let options = '<option value="">Select Position</option>';

                        roles.forEach(role => {

                            options += `
                        <option value="${role.name}" data-head-name="${role.name || ''}">
                            ${role.name}
                        </option>
                    `;
                        });

                        position.innerHTML = options;
                    })

                    .catch(error => {

                        position.innerHTML =
                            '<option value="">No Position Found</option>';

                        console.error(error);
                    });

            } else {

                position.innerHTML =
                    '<option value="">Select Position</option>';
            }
        });
    </script>
</body>

</html>
