<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chalo Online – Digital Employee Onboarding</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --yellow: #F5C400;
            --yellow-light: #FFF3B0;
            --yellow-dark: #C49A00;
            --black: #0D0D0D;
            --dark: #1A1A1A;
            --mid: #2C2C2C;
            --gray: #888;
            --light-gray: #F0F0F0;
            --white: #FFFFFF;
            --green: #2D9E6B;
            --red: #D94040;
            --border: #E0E0E0;
            --radius: 12px;
            --shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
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
            background: var(--black);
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
            background: var(--yellow);
            border-radius: 8px;
            padding: 5px 10px;
            font-weight: 700;
            font-size: 13px;
            color: var(--black);
            letter-spacing: 0.5px;
        }

        .nav-title {
            color: var(--white);
            font-size: 14px;
            font-weight: 500;
            opacity: 0.8;
        }

        .nav-badge {
            margin-left: auto;
            background: rgba(245, 196, 0, 0.15);
            border: 1px solid rgba(245, 196, 0, 0.3);
            color: var(--yellow);
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* STEP INDICATOR (lightweight, replaces old tab bar) */
        .step-indicator {
            max-width: 860px;
            margin: 18px auto 0;
            padding: 0 20px;
        }

        .step-indicator-bar {
            width: 100%;
            height: 6px;
            background: var(--light-gray);
            border-radius: 20px;
            overflow: hidden;
        }

        .step-indicator-fill {
            height: 100%;
            width: 6.66%;
            background: var(--yellow);
            border-radius: 20px;
            transition: width 0.3s ease;
        }

        .step-indicator-text {
            margin-top: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--mid);
        }

        .step-indicator-text span {
            color: var(--yellow-dark);
        }

        /* MAIN LAYOUT */
        .main {
            max-width: 860px;
            margin: 12px auto 32px;
            padding: 0 20px 80px;
        }

        /* SECTION CARD */
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: var(--black);
            color: var(--white);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header .icon {
            width: 32px;
            height: 32px;
            background: var(--yellow);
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
            border-color: var(--yellow-dark);
            background: var(--white);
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
            color: var(--yellow-dark);
            margin: 24px 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--yellow-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* TABLE FOR EDUCATION */
        .mini-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 560px;
        }

        .mini-table th {
            background: var(--black);
            color: var(--yellow);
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

        /* Stack the education table into cards on narrow screens instead of horizontal scroll */
        @media (max-width: 640px) {
            .mini-table {
                min-width: 0;
            }

            .mini-table thead {
                display: none;
            }

            .mini-table,
            .mini-table tbody,
            .mini-table tr,
            .mini-table td {
                display: block;
                width: 100%;
            }

            .mini-table tr {
                background: #FAFAFA;
                border: 1.5px solid var(--border);
                border-radius: 10px;
                padding: 12px 14px;
                margin-bottom: 12px;
            }

            .mini-table tr:last-child {
                margin-bottom: 0;
            }

            .mini-table td {
                padding: 6px 0;
                border-bottom: none;
            }

            .mini-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 10.5px;
                font-weight: 700;
                color: var(--mid);
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 4px;
            }

            .mini-table input {
                width: 100%;
            }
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
            border-color: var(--yellow-dark);
            background: var(--yellow-light);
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
            color: var(--black);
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
            background: var(--yellow-light);
            border: 1.5px solid var(--yellow);
            border-radius: 10px;
            margin-top: 14px;
            cursor: pointer;
        }

        .agree-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--yellow-dark);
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
            border-color: var(--yellow-dark);
            background: var(--yellow);
            color: var(--black);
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
            border-color: var(--yellow-dark);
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
            background: var(--yellow);
            color: var(--black);
        }

        .btn-primary:hover {
            background: var(--yellow-dark);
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
            background: var(--black);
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
            color: var(--yellow);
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
            background: var(--black);
            color: var(--yellow);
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
                margin-top: 16px;
            }

            .step-indicator {
                padding: 0 10px;
                margin-top: 14px;
            }

            .card-header {
                padding: 14px 16px;
            }

            .card-header h2 {
                font-size: 14px;
            }

            .form-nav {
                flex-direction: column-reverse;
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
            .step-indicator-text {
                font-size: 11px;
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
            background: var(--black);
            color: var(--white);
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
            color: var(--yellow-dark);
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
            text-align: left;
        }

        .print-doc-title {
            font-size: 16px;
            font-weight: 800;
            color: #0D0D0D;
            letter-spacing: 0.5px;
        }

        .print-ref {
            font-size: 12px;
            color: #F5C400;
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
            color: #C49A00;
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
            body * {
                visibility: hidden;
            }

            #print-document,
            #print-document * {
                visibility: visible;
            }

            #print-document {
                display: block !important;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                padding: 24px;
                font-family: 'DM Sans', Arial, sans-serif;
                background: white;
                z-index: 9999;
            }

            .top-nav,
            .step-indicator {
                display: none !important;
            }
        }

        /* SECTION ACKNOWLEDGEMENTS */
        .section-ack {
            display: flex;
            gap: 14px;
            background: #FFFBEB;
            border: 1.5px solid #F5C400;
            border-left: 4px solid #C49A00;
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
            color: var(--black);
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
            accent-color: var(--yellow-dark);
            width: 16px;
            height: 16px;
            cursor: pointer;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <!-- ALERTS -->
    <div id="alert-container"
        style="display: none; position: fixed; top: 80px; right: 20px; z-index: 1000; max-width: 400px;">
        <div id="alert-message" class="alert alert-dismissible fade show" role="alert">
            <span id="alert-text"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- TOP NAV -->
    <nav class="top-nav">
        <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCAY/B9ADASIAAhEBAxEB/8QAHQABAAICAwEBAAAAAAAAAAAAAAgJBgcCBAUDAf/EAE8QAQABAwMBAwUIDgkCBQUAAAABAgMEBQYRBwgSIRMxN1GxCSJBYXFzdJEUFRgyMzQ2U3KBk6GywRYXIzVCUlaS0VXCJCVidbNDgoOi8f/EABQBAQAAAAAAAAAAAAAAAAAAAAD/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCZYAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAATPEcywreHVLZO1b02dW1vHt3Y89FNcTVH6gZqNI6l2nuluHzEapduTH+W3Msb1btd7DsUc4NF7Iq9U0zAJJCIed20MC33vsbbnlPVzd45/c62H21LVd6Kcja8UUTPjMXuf5AmKNP9Mu0JsPek28enUKMLMq89u9Pdjn5ZbetXLd23TctV010VRzFUTzEg5AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA1N2pOoVzp/02ycvEnjOyIm3Yn1T8KtLX9a1HXNSu6hqOVdv37tU1VVV1TKfHb00DO1bplazcS1Vcpwrk13Ipj4J8Fe1UTTPExxMAd6fXL8AAAH1xsi9jXqb1i7VbuUzzTVTPEwmJ2QOv2TczsfZm6smblNfvcbIrnmefgpmUNna0nOyNN1GxnYlyq3es1xXRVE+MTALjaaoqpiqmeYnxiX6172et2Vbx6XaXqlyrvXabcWrk+uqmOJlsIAGJb+6ibU2ThV5Ou6pZs1UxzFrvR36vkgGWiHm/wDtl2ce7XZ2lo1GTEeHfyoqp+riWote7VHU7Ubs142fGn0/5bNXMfvgFkArPwe0z1Wx8iLle4L9+mPPRXMcT+5sHZ3bI3TiZNu1r2k4mTjzPv7kVVTXEfFAJ3jVXS3rxsTflui3iahGJlzxHkcjiiZn4vFtSmqKqYqpmJifNMA/RxuXKLdE13KoppiOZmZ4iGoOqPaF2FseqvHuZv2dmU8x5PH4r4n4/EG4RBbd/bL3LkXblnQdFw7Fjn3l2qqqK+Pka6z+011Vyb1Vy3r97Hpn/DRMcR+4Flwrf0PtUdT9PmJyM6M/ifNeq49kNsdPu2XF2/RY3do1uxbmYjymL3qp/XzIJkDE9gdQ9q73wacnQtTs3pmOZtd6O/T8sMsB1tTz8TTcK7m5t+izYtU96uuqeIiGkNzdqXpvpGfViWcqvNmiru1VW/CIn9cNWdvnqNqeHl4uz9Nyq7Ni7b7+R3J45+DhDOqqap5mZmfWC1Tpl1j2Tv8AnyWi6nROTx42avCYbDVA7L3DqO2tw4mq6bk3LN6xcirmmePDnxWpdIdy/wBLuneka/PHeyrEVVceuPD+QMsAAAAAAAAB+d6n/NH1g/QAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAJmI84A/O/R/mp+t+xMT5p5AAAAAAAAAAAAAAAH5NVMeeYj9ZFVM+aqJ/WD9AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAB0tc0vD1nS7+m59mm9j36ZprpqjmJhETqd2P68nVbubtTUe5auTNXkKoiO7+uZTIAQKwOxzu67X/4vULdmPi7ssn0jsW1TVTOfuaqmPhiLMT/ADTOARawexttW1+M6zev/wD4+P5tBdq3o9p3S7UNP+1d+u7j5cT4VR5phZEiJ7oxjTXpGg5EU/eVV8z9QIREP2fO/AWB9gHUKr/S67hVV8+Rv1Tx6uZSVRG9zry4uaNrOL3vG3MTx8spJ9Tt042ztlajr2TVERj2aqqY5++ngGsu051ww+m+kzp+m3KL2s36ZiiiJ58n8cq+t7bv13d2rXdR1rOu5Fy5VM8TV72Pkh9Oo+69Q3luvM1vUL1Vyu9cmaYmfNTz4MbAGSbB2Xr+9tat6VoWFcyb1UxzNMeFMeuUsdh9jTD+xbd7dmr1V3KqYmbePM0zT8U8ghXw/E/9T7HWwrmLNOFnahbvce9mu7zHP1I99Z+zRu/Y1m5qOBTGq6bTzVVXZpnm3Hx8g0dpmfmadl0ZWFfuWL1ueaaqJ4mE9exr1X3BuzQ8nA3Hbqqs4FrmnMr8ImI8OJlEbol0r1zqLuu3p2Lj10YtuuPsm9NPhRCS/aO1PS+i/SzG2Ptammxm5tHdv3aPCuY4++5/UDHu1T2jcvIzsjauzsnyePRzReyaJ8ap+JEnMysjLyKsjJu13btc81VVTzMuF65XduVXLlU1VVTzMz8MuAD94bd6IdBt2dSrkZVi19haXE8VZV2me7PxRwk5oPY52RYw4p1XUM2/kce+qtXOKef1wCA3D8Tc3v2NNMrxLlza2r12r0RM005MzVz8XgiX1F2LuDYutXNL17CuWLlMz3apjwrj1wD47H3lr+ztWtajomddsXKJ5mmKve1fLCx7szdUKupmx6M/Loi3n2J8neiJ++mPhVfpqe505VVWNrOJ3ve0U97j5ZBr/t/4c4/U/FvcTEXsfvfvRrS790VwI/pDo+fHwY/c/eiID9jzrKexVnTldENMszVz9j09z5PGZVrQsC9z7zZyel+oWJq58hk0UxHq97MgkqAAAADR3aT68aV020yvA065bytcu0zFFuJ5i38cg2pu3d23tq4NzM1vVMfFot08zTVcjvT8kc8yjN1G7Y2lYN29i7V0r7O4maab9dU0fr4mEQ9+b53JvXVruoa7qV/Iqrqmqmia5mmjn4Ij4IYyDfmu9q7qjnXavsTNsYlmfNRFqJmP1vDntIdVJq7328p555/Bw0+A35ofau6o4V6mcvOsZVqJ8aJtRHP625envbH0vMuWsXdOk/YXM8VX6Kpr5/VEIPALedm7x27u7TqM7QtSs5VuqOeIqjvR8sed76o/YG/Ny7J1WznaHqeRjxRXFVVqmuYorj1THwrBOzj140bqZgU4GXVTh63apiK7NUx/acR41QDdgANc9ofeeo7E6c5Ov6XFM5FquIiKvMiDPa/39z+AsfVCS/bT9CWd85SrVnzglDoPa131m6xi4t2xY7l25FM+EfDKdWhZVebo2Hl3I4rvWaa6vlmOVRG0fylwPn6fatv2j+S+mfRbf8MA9QABh/WbceZtLpvq+4MCInIxLXfoifNzyzBrTtP+g7cn0f8AnAIj1dr7f0VTHkLHhPqh9cHtd79vZlm1VYsd2uuKZ8I+GUZ7n4Sr5X30r+88b52n2gt02Hql7W9oaZquRERdybFNyqI9cvbYp0h9GuhfRKPYysAABontZdZMvpdpem0aPFu5n5d2qKqKv8NMU8xLetUxTTNVU8RHnlWl2xt6Ru7q7mU2bsVY+BTGNER5oqpmYkGVfdf7+/MWPqg+6/39+YsfVCNYCyfsp9YMvqfomXGrU26NQx7k800z/h9beKtvsX7z/ov1Wx8S7d7mPqP9lcmZ8IWR01RVTFUTzExzAP0ABjvUnWcjQNm6hq2JETex7c1U8/IyJhPXH0Y6z8xV7JBDO52vt/U3KqYsWPCZjzQ4/df7+/MWPqhG6/8Ahq/0p9rgC3XpprWRuLY+lazlxEXsrGouVxHrmIlkbB+hHom299BtfwwzgAAAAB4e7d2bf2rgV5muanj4lumJniuuIqn5I88tY9onrvonTTBrwcaunL1q7RPk7NMx7z45V+dRN/7l31q9zP13Ub1/mqZotTXPdoj1RAJddRu2No+BcuYu1NLnUJ5mmL9dU0cfHxx4tK6/2rOqGoXJjFzbOJamfCmLcTMfraEAbZjtDdUIu+U+3s8/oPc0XtT9U8C5T5XUrORaifGibUeP62igE2envbKw8i/bxd16P9i0c8VZNuqav/1iEm9j742zvLT6MzQNUsZNNcc9yKoiuPlp88Ki2R7F3ruLZerW9S0DUb2LcoqiqqmmuYpr4+CY+GAW6jQvZq7QOl9RsOjStZu2sPXqfDyfmi78n72+gAAAAAAH5XXTRRNddUU0x4zMzxEOtq2oYml6fez869RZx7NE1111TxEREcoNdpTtNahreZk7e2TlV42nUzNFeVbq4qufHEx8AJL9VOvmw9h03LGTqVGXnRTM02bPv4mfVMx5kad5dsjc2ZduU7f0u1p9Hmpqqq7/AOvxhFrLycjLv1X8m9Xdu1zzVVXPMzL5A3HqXaU6q51c1Xdbop5/yW4h8sLtG9U8SqKreuRMxPPvrcS1CAk1tXthb3wL1M63iWdSo8OYjij2QkV0t7TOxt4Taxc2/Gl51fEeTufe8/pT4K23K3XXbqiqiqaao80wC5HEybGXj0ZGNeovWq45proq5if1vqrh6AdorcWw86zgazk39R0eqqKaqK6uarcfFz5lgOxt16NvHQLGs6LlUX7F6mJ97PM0z6pB7oANEdrTqvrvTDSdOy9Fpoqqyb3cqiqPg45Ry+6/39+YsfVDZXujX5N6J9K/7ZQhBKPbva/3h9usWnUsWzXiVXKabsRxHhM8TPmTh2pruBuTb+HrWmXqb2NlW4uUVRPwKe0t+w11fjTMyNi63lT9j3qv/B1V1eFM+aKIBOEImJiJieYnzADzd1ZtzTds6pqNmIm5i4l29Rz66aJmPY9J4fUL8g9f/wDbcj/46gQYq7X2/oqmPIWPCfVD8+6/39+YsfVCNtz8JV8suMAtl6L7lzN3dPtP13PiIv5FPNUR8kMzav7LvoZ0b9D+UNoAjZ2tutu4+l+vaThaLbt1UZdmuuvveuJho77r/f35ix9UPd90c/K/bv0a7/FCJwJx9mztCbr6g9QaND1W3apsTR3uaYj1paq5Owx6ZbfzUe1Y2AAAxPq9uDL2t081bXcGInIxLXfo59fLLGuu0l6FtxfR/wCYIhXe17v6m7VTFixxEzHmhzxO15v25lWrdVixxVVET4QjVkfjFz9Kfa56f+PWPnI9oLc+nmr39e2VpWsZMRF7Lx6blcR65e8w/or6K9u/QqGYAin2oOv26enPUKrQtIt2qseLNFfvojzy1P8Adf7+/MWPqh1e316Z6votv2I6gmN0e7WOs6rvTE0zdFmzRhZNUW/KRPHdqnzSmdi37WTj28ixXTXbuUxVTVTPMTEqbbddduuK6KppqpnmJj4E/uxT1dt7n25RtPV8n/zLCpim1Nc/f0R5ogEmAAGt+0TvXUdh9Pb2u6ZTTVfor4iKvkbIaO7a3oYyvnP5AjZ91/v78xY+qHc0Ptbb7zdXxcW5ZsRRdu00T4R5pnhF+XqbT/KXT/pFH8UAt80y9VkabjZFf31y1TXPyzHLsOloP9yYP0e3/DDughn1w7Su8dm9RNR0HT7VmrHx7k00TMRzwwf7r/f35ix9UME7WPpq1v56r2tTAkp91/v78xY+qD7r/f35ix9UI2REz5omTu1f5Z+oEk/uv9/fmLH1Qfdf7+/MWPqhGzu1f5Z+o7tX+WfqBM/oT2k93706g4WhajZtRYv1RFUxEetMhWN2R6av65tK8J/CR7VnIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAACNHb+0+cjptYze7zGPX4z6uZSXaX7ZmHTl9D9U5p5miqiY+sFaE+d+P2uOKpj434CXnuc+ZFvXNexaqvv7dHEM390H13Jwtj6fpePXVRTkX+bnHwxxPg052CdSnG6q/YUTxGTbnmPXxDcnuheneW2FpudTTzVRkxTM/FxIIFvpi2qr+RbsURzVcqimPll85e5sK1bv7w0u1d+8qyaOfrBYf2TOmWDsvYOLn3saidTzaIuXa5jxp+Ju10tBtUWNGw7VuIimmzTxx8jugPll41jLx68fJtUXbVccVU1RzEw+oDwtq7S29ta3eo0TTrOJF6ua7k0x4zMzzKvLtlbmv6/1dzLVdyareF/YUx8EcTKyPUa5t4F+uPPTbmY+pVD1syLmT1Q167cmZmcyvz/KDDGZ9F9pV716h6ZoVMTNN25FVf6MeM/uYYkZ2C8Ozf6sU5Nzjylmiru8/HEgnttLQdP23oOLpGm2KLNjHtxREUxxzw9YAGne1J000/fGwczIjGp+2WJbm5ZriPGZj4G4nW1Wim5pmTRXETTVaqiYn5AU75uPcxcy7jXY4rtVzRV8sJc+5zXf/ADnXrfPh9j0z/wDsjP1Tx6Mbf2r2qIiKYyq/D9cpRe5z4nGRrmXxPvrUU8/JUDte6I24nD0q5x4xPCFaZ/uiWVTTTpOH8Mx30MAE6vc6blX9Dddo5979l0fwIKwnl7nbjzTsPWr0xx3sujj/AGSCUwAAONyum3bquVzxTTEzM+qAay7RvUvE6cbFv5vlafs+/E28ajnx70x51Ze6te1Hcmt5OrankV379+uapmqeePibe7ZXUK9vLqjlafZuc4Ok1VY1rifCviee9+9owBsjpH0c3f1GzKY0rCqt4cT7/JuRMUfqn1vp2dummZ1J33j6fTRVGDYqpryrnHhFPj/ws22nt7S9s6NY0vScS3j2LVEU8U0xHPxyCOmyux9tPAxqLmu51/NvzEd+jj3sT8TM6uzB0rmxFuNFiKo/xd6eZbuARV332PNu5mJdvbc1C7i5MRPk7dX3kz8coi9Uem25unmqzh69hV26Kqpi1eiJ7lfyStkYX1f6f6N1B2nk6VqeLTcudyZsXPNVTVx4cSCpt7Gz9w6ltfX8XWNLv12b+PciuJpnjnifNLM9y9Fd96ZruZgWdFyL1uzdmim5TTPFUet539Um/wD/AE/k/wC2f+AWN9BOomH1F2Ni6rauROVRTFGRR8MVR55bDQq7E2m722dvO9peraXk2NPzafGqqmeKZiE1QaS7afoSzvnKVas+dZV20/QlnfOUq1Z84PU2j+UuB8/T7Vt+0fyX0z6Lb/hhUhtH8pcD5+n2rb9o/kvpn0W3/DAPUAAa07T/AKDtyfR/5w2W1p2n/QduT6P/ADgFWlz8JV8r76V/eeN87T7XwufhKvlffSv7zxvnafaC2TpD6NdC+iUexlbFOkPo10L6JR7GVgAAwzrVuS1tXprrGq3LsWqqceqm1VM8e/mJ4VS6xnXtS1TJz8irvXci5NyufXMymj7oVvScbStO2li344yObl+mPPE0z4IRg/YiZniI5l+T4TxLanZd2b/TPqxp2LdseWxcauL1+mY8Jojwl0O0Ts6dk9UtU0iinix3/KWp44jirx4/eDB9Czrum6xiZ1m5NFdm7TXFUfFK2DpJuazu7p9pOu2aqZjIsRzxPwx4fyVJJze57bzqzdu5+1Mq73rmLVFePTz5qOPH98glkAAwnrj6MdZ+Yq9ks2YT1x9GOs/MVeyQVQX/AMNX+lPtcHO/+Gr/AEp9rgC2DoR6JtvfQbX8MM4YP0I9E23voNr+GGcAAANb9oXqTh9NtiZOp13aPs27TNGNamfGqqfDmI+JsiZiI5meIVs9sfqJd3n1NycLHuz9rtOnyVqjnw78eFX74BqTd+4dS3Pr+VrOqZFd7IyLk11TVPPHPqeQNn9nDpnk9St+4+n9yr7AsT5XKr80d2Jjmnn1zAPl0j6M7x6jZMTpeDXawuffZN2Jij9UpX7G7IG0tOxbdzXsu9n35j39E+FMT8SRW1dv6XtrRrGlaTi0Y+PZoimIpiI54+GfW9UGl47MvSeLXcnQKJq4++78sR3h2Q9k6lj1zpGRe067Ee9inxiZ/WksAq+6ydCt49OKrmVm432Tp3e97kWomYiPjaoXEbh0bT9e0m9pmp41vIx71M01U10xKtztSdJb/TXeVdWLRVVpOZM149fq9cT6gar27rOoaBq9jVNMyK7GTYqiqmqmeFl3Zn6o4vUbZFi5dv0zqmNTFGTRz4zPrVgNvdlPqBf2N1PwpquTGFnVxYvxM+FMTPn4BZ0PliX7eTi2si1PNu7RFdM+uJfUAAB+V1RTTNVU8REczL9ay7S+9Y2N0r1HUqKoi/ej7HtePExVVExEgjN20utWRqWqXdl7fzaqMOzPGVVbn7+fVyidMzM8z4y++o5mRqGdezMq5Ny9ermuuqfhmXxopqrriimJmqZ4iAfbTsLK1HMt4eFYrv37tUU0UURzMylB0i7JGsa5hWtR3ZlVadauRFVFqiPf/riWyOxr0Pw9G0OxvLcWNTd1LI99YtVxzFqPgn4+UqIiIiIiOIgGh9F7LHTHCtRTl6fVm1RHEzXMx7H31Tsu9LcqxNvH0j7Fq/z01TMt4gIWdT+x5cx8W7mbP1Gq/XTE1eRveH6oRP3Rt7V9tapc03WcG9iZFEzE03KeOVwbSPan6PYG/wDZ2Tn4GPRb1rEom5Zqpp4m7xH3sgrVb07KPWDM2DuyxpmdkTVo+Zcim5FdXhbmfhhpPUsPI0/Pv4WVbm3esXKrddM/BMTxL4UVTRXFdM8TTPMSC5DAyrGbh2svHri5au0xVTVE+ExL7o99iDqFVu7pzVo+Zc72ZpFVNmZqnxriYmeUhARF90a/JvRPpX/bKEKb3ujX5N6J9K/7ZQhAdrSc/J0zUbGfh3arV+zXFdFVM+MTDr2rdy7X3LdFVdXqpjmXEFm3Zb6p43UTY1mm/eo+2mHTFvIo58filuJVV0D6i5vTnfWLqlmur7FrrijIo58JpmfGePkWg7V1zB3HoGJrOnXabmPk26a6ZifNzHPAPUeH1C/IPX//AG3I/wDjqe48PqF+Qev/APtuR/8AHUCoW5+Eq+WXGHK5+Eq+WXGAWkdl30M6N+h/KG0Gr+y76GdG/Q/lDaAIMe6Oflft36Nd/ihE5LH3Rz8r9u/Rrv8AFCJwN+9hj0y2/mo9qxtXJ2GPTLb+aj2rGwAAGuu0l6FtxfR/5titddpL0Lbi+j/zBVhkfjFz9Kfa56f+PWPnI9rhkfjFz9Kfa56f+PWPnI9oLYeivor279CoZgw/or6K9u/QqGYArx7fXpnq+i2/YjqkV2+vTPV9Ft+xHUBkXTvdepbN3Xha5pl6q1dsXImeJ89Pwx9TwKbdyqia6aKppjzzEeEOALaekW+NO6gbLw9fwLlEzdojy1uJ8bdXqll6ujsb9V6tkbyo0XUb0zpeoVxRxNXhRXPERUsUx71vIsUX7NUV266YqpmPhiQc2ju2t6GMr5z+TeLR3bW9DGV85/IFbEvU2n+Uun/SKP4oeXL1Np/lLp/0ij+KAW76D/cmD9Ht/wAMO66Wg/3Jg/R7f8MO6CsDtY+mrW/nqva1M2z2sfTVrfz1XtamBKnsP9Ptpb1s6t/STSred5GKfJ96ZjjxSd+5/wClH+lbH++WjPc5vwGufo0+1MUGrfuf+lH+lbH++T7n/pR/pWx/vltIBgG2ujnTzbuq29T0fb9nGy7U80XIqnmGfgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA1/wBoXTKtW6T6ziU096fIzXx8kctgPP3JiRn6BnYfd73lrFdER8scAp8yaZoyLlExxNNUx+98mR9StKr0XfOraZXTNM2MmuniflY4DaPZd16nb3WPR82uvu26q5tz4/5vD+acXa/0L7d9GdRu0096rDom/H1K2dCzK9P1jDzbczFVi/Rc5+SqJWk7WzsfqV0Vx79yaa41LA/tKY8eJnnw/cCqquJiqYnzw7mh5c4Or4uXE8eRu01/VL1eo+gZO2t56lpOVaqtV2b9XFNUceHPgx0Fs/Rvc2Luvp/pmq412Lnfs0xXxPmlmKvHsndda9g58aDrlc16PkVxxVP/ANOfWn1t3cGj7gwLebpOfYyrVymKom3XE8A9Qfk1RETMzERDWvV7rJtPp9pF69lZ9jIzopnyWNRXE1TV8cR4xANj5FuLti5anzVUzCq/tFabVpfVrXbNVE0xVlV1U8/DHKUXQLtQf0j3Vf0fdc28ejIuT9i3ZnwjmfCJ/cwDt7bLnF3Lh7uwLXew8u3FFVdMcxNXn55BFhuvsb7jx9v9Y9PnMuxbx7/eoqmZ8OZjiGlHZ0zNyNOz7Obi3JovWa4roqj4JieQXHUzFVMVRPMTHMP1Hjs1doPRN26Di6PuHMs4Wr2KIomq7X3Yu/HzPwpCWb1q9bi5auU10VRzE0zzEg5vF3zq1jQ9p6jqeTXFFuxYqqmZn4nd1bVtN0rGrydRzbGNaojmarlcUwhT2u+v+Pr2Pc2jtW/FeJzMZGRRV4V/BxHwTAIx7z1GdV3TqOdzzF7Irqifi5lPHsFbdnTOllWp3rfdvZV+riePPT4TCAu39OvavreHp1mJquZN6m3HHrmeFq3TjSLWzOl2nYNdMWqsPBibvwe+inxBDHt/a7TqPUrF0+1c5jDsdyuI+CeUZ2c9ddyf0q6nazq9Ffet3L8xR8keDBgfsLGuwxpU6f0cs5U0TT9m1xcifXxzCuvT7U386xYpjma7lNPHyytZ6D6POg9KNB0yqjuVWsaOY49czP8AMGcAAMa6n6vToew9X1GqqKe5jVxEz65pmIZK1T2ssivF6F67eo++imiPrkFY2p5V3N1C/l36pru3a5qqmfhl1n7V55crNHlLtNH+aeAWJ9hrZ1jb/SqjVq7MU5uoXKpqr48Zt+E0pBMM6IYlvD6T7atW4450+1VPyzTDMwAAAAfndp/yx9R3af8ALH1P0B+RTTHjFMfU/QBpLtp+hLO+cpVqz51lXbT9CWd85SrVnzg9PalVNG48GqqYiIvU8zPyrXdp7g0WnbOmU1aniRMYtuJibtP+WPjVH0zNMxNMzEx8MO9TrOr00xTTqeXER5oi9V/yC3X+kOif9UxP2tP/ACf0h0T/AKpiftaf+VRf271j/qmZ+2q/5Pt3rH/VMz9tV/yC3T+kOif9UxP2tP8Ay1x2l9b0nI6Kbis2NQxrlyrH8KabkTM+KtL7d6x/1TM/bVf8uF7VtTvW5t3tQyrlFXnpquzMSDqXPwlXyvvpX9543ztPtdZ2dK/vPG+dp9oLZOkPo10L6JR7GVsU6Q+jXQvolHsZWA+eVeox8a5fuVRTTRTNUzPxPo1n2l92UbR6Tarmxdpt5F61NqxzPHNcwCAHaX3fXvHqzq2oRc71ii55K3THmju+E8fU1k+2Zfrysu7k3J5ru1zXV8szy+mk4lefqeNh26ZqqvXKaIiI8fGQTV9z12dOJpGo7ryLc03b0+RtTMeeifF0/dDtmxVh6Zu7FsxHk5m3lV8eeZmIpSS6LbZt7S6b6Po1FEU12senvzx4zM+LpdoXadrePSnWNJrtxXVTam/RH/qoiaoBVO2v2V95V7N6t6bk+U7lnMrpxr0zPhFNUxzLV2Zj3sTKuY2RRNF23V3a6ZjxiXHGv3cbIt37Nc0XLdUVU1R8EguRx7tF+xbv2qoqouUxVTMfDEubXnZ33ba3j0q0jUqK6JuW7MWLkU1czzREU8y2GAwnrj6MdZ+Yq9ks2YT1x9GOs/MVeyQVQX/w1f6U+1wc7/4av9Kfa4Atg6Eeibb30G1/DDOGD9CPRNt76Da/hhnAAAMX6sazVt/pzrusUV92vFxKrlM/HCprWcurP1fMzap5qyL9d2Z/Sqmf5rL+11mVYnRTWIp5/tbVVE/rhWLIP2ImZiI88rFuw5s2xt/pPZ1iqxFOVq0xeqqmPGOOYV3YNMVZtimfNNymJ+tbD0VxLWD0w0PGsxxRRjRwDMQAAAGmO2BtCjdPSLPqosxVk4ceWpr48aaafGW53gdRbEZOw9csT/8AUwbtP10yCoeqOKpj1S5412uzkW7tuuaK6KomKo88OxrVj7G1fLx/zd2qn6pdMFr/AEH1z+kPSzRNQmeZ+x6bcz65piIZy0X2Hcu5k9BtNpuzzNF27ET/APc3oAAAhV7oruWurP0XblmufJTbquXaefDvRVHCaqunt25lWR1kvY8+axTxH6+AR9Z/2ftrRu/qrouk3aZqx6simb3HwUsASK7AmHZyusV6u7HM2MOblHy96AWDabiWsDAsYdimKbdm3TRTEeqI4dgAAAAAVwdtraFrbXVvIy8S1Tbxc6imumIjj33HNU/XLQyZnukWDTEbYzaKYiqZuxXPwz4RwhmCQvYS3LXo3V2NPuV8Y2Zj1xNPPnr8IhYmqr7OWXcxOsGgVW/PXk0UT8k1QtUBEX3Rr8m9E+lf9soQpve6Nfk3on0r/tlCEGx+zbgY2qdXdJwMy3TcsX4rorpmPgmmYel2mel+T0537k2bFiuNKyapuYlfHh3fV7XX7K/pv0H9Or2J9dofpth9RthZODVbp+zrNua8avjx70R4RyCrRLbsNdYKtO1Cdja7l841+ecOqufvap88fJxCLO4tJzND1nJ0vOtVWr+PcmiqmqOJ8JfHSc/J0zUbGfiXKrd+zXFVFUT4xMAuNpmKqYqieYmOYeJ1C/IPX/8A23I/+Opr7swdUcfqLsTHqv3qPtpi0xbyKOfGZj4WweoX5B6//wC25H/x1AqFufhKvllxhyufhKvllxgFpHZd9DOjfofyhtBq/su+hnRv0P5Q2gCDHujn5X7d+jXf4oROSx90c/K/bv0a7/FCJwN+9hj0y2/mo9qxtXJ2GPTLb+aj2rGwAAGuu0l6FtxfR/5titddpL0Lbi+j/wAwVYZH4xc/Sn2uen/j1j5yPa4ZH4xc/Sn2uen/AI9Y+cj2gth6K+ivbv0KhmDD+ivor279CoZgCvHt9emer6Lb9iOqRXb69M9X0W37EdQb67IuztO3xqOs6FqFqium9jVeTmqPvauPCWruqOztQ2PvDN0LPtV0eSuT5OqqPvqefCW+vc9vSDmfMz7G6+2Z0ip3ltSvcOk4/wD5rg096YpjxuU+qfkgFedquq1cpuUTMVUzzEwsF7FnVuN3bXjbWr5Pe1PApimiqurxuU/Bx8kK+rtFVu5VbrpmmqmeJifgZL0y3hqOyN3Yeu6dertzZuR5SI/xUc+MAtxaO7a3oYyvnP5NldMN4advjZ+Fr2nXaK6b1uPKU0zz3KuPGJa17a3oYyvnP5ArYl6m0/yl0/6RR/FDy5eptP8AKXT/AKRR/FALd9B/uTB+j2/4Yd10tB/uTB+j2/4Yd0FYHax9NWt/PVe1qZtntY+mrW/nqva1MCZvud2VjY9jW/L5Fm1zTTx364p58fjTA+2em/8AUMT9tT/yp7w9QzsLn7EzL9jnz+TuTTz9Ts/b7W/+r537er/kFvf2z03/AKhiftqf+T7Z6b/1DE/bU/8AKoT7fa3/ANXzv29X/J9vtb/6vnft6v8AkFwdm7avUd+zdouU+uiqJj9zm0h2LsnIyujWDdyb1y9XPnqrqmZ+H1t3gAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAArt7cmz69v9TatUt2+MfUKfKTVEeHemZmYR5WRdszp/wD0w6ZX8/Ftd/O02JvW4iPGr4OP3q4L1uq1drt1xxVTMxMeqYBxhNTsAdQ6bmHmbK1C/wC/pnyuN3qv8PER3YQqZH053TnbP3dg67g3JpuY92Kpjnwqj1SCXvbf6O3tVtf010HF79+3H/i6KI8ao9f6kIbtFdu5VbrpmmqmeJiY8y2fpxunR+oexsXU7FdrJs5NmIvUefiePGJRs7RnZbqzL2RuHYtEeVqma7uH8NX6MQCFMeEsl23vvde3uI0nW83HojzUU3qop+rl09x7X1/b2bVh6zpeTh36Z8ablDyJoqjz0zANhZvWnqLl402Lu4summY45ouVRPtYPquqahquRORqOZfyrs/4rtc1T+91OJ9T7Y+HlZFym3Yx7lyqqeIimmZ5Bwx712xepvWa6qLlM801UzxMSlx0E1/Uesuw8/p3uXGuZEWbPONnVRz3J80Rz5+WtujfZv3rvTNtZGp4F3StM5iZu36ePKR/6eE8ulXTjb3TzQ6NO0bGppr4jyl2Y99XPxyCsfqhsTWth7lyNJ1XGrt9yuYt1zHhVHwTDElrnVzpbtrqPpFeJq+LTF+KeLV+mIiqmflQW6vdm7e+zc67d03Au6tpsTM03bFPPdp+PkGkcbIv416m9j3a7VymeYqoniYZrpHVvf8ApePFjG3HndyPCIqvVTx+9huVg5eLeqs5GNdt3KZ4qpqpnwfHu1R/hkGTbg3/ALv12Jp1LX8+9RV56Jv1d36uWMTMzPMzzL9iiurzUzPyQynpvsjW957lxNJ07CvV+VuRFdfd8KI588g3R2IemN3cm9adzahjzOm4HjTzH31fnpmP1wkp2xeoNvZvTPIw8e93M/UIm1Z4nxp9f7mb9PdtaL0v6d28X3lizi2PKZFyfDmYjmVfHaY6lZPULqBl36L01adj1zbxqYn3s0xPhUDVd6uq5cruVTzVVMzM/HLgANjdnXa1zdnVLScCm337VN2K7k8eERHitMwbFONh2cemIiLdEUxEfFCJnYD6fVYml5O8M/Gmm5enydjvR8Hn5hLkAABqntZ49zK6Fa7atxzVNNE/VU2sxzqXo9Gu7G1bTbkcxcxq5iPjimZgFRdXnl+2q/J3Ka4/wzy7Gr4d/T9TyMLJomi9ZuTTXTPwS6oLZOh2Zbzek227tueeNPtUz8sUwzRHnsK7xs690qjSLt+mrO0+7VFVHPjFvwin+aQwAAAAA4TesxPE3bcT8dUPzy9j89b/AN0A+g4U3bVU8U3aKp9UVQ5g0l20/QlnfOUq1Z86yrtp+hLO+cpVqz5wc8e1cv3qLNqnvV1zxEeuWdWOj3UK/ZovWtv5FVFdMVUz64li20fylwPn6fatr2lZs/0X0z+yt/itv/DH+WAVgf1M9Rf9O5B/Uz1F/wBO5C1PyFn8zb/2weQs/mbf+2AVWf1M9Rf9O5Dp6z0s3xo+m3tR1DQ79nGsxzXXPmiFr/kLP5m3/thrXtPWrVPQ/ccxaoifsfzxTHrBVtMcTw7Glf3njfO0+18Ln4Sr5X30r+88b52n2gtk6Q+jXQvolHsZWxTpD6NdC+iUexlYCE3uhu8pvalpu0ca/FVq3T5e9THwVxPHEpn6xmW9P0rKzbtUU0WLVVyZn4omVUnWnddzefUjWNdquTXav5FVVmOfvafVAMMbk7IO0a91dYNPqqtxXi4NUXciJjmOJ5iP3tNpJ9kHqbsXpph6jm67TcnUcv8As+aZjwpieY84LA7dEW7dNFPmpiIh+X7VF+xXZuRzRXTNNUeuJaB+6y6a+vJ/3Un3WXTX15P+6kEQu1dtGdpdXtUtUWpt2My5VkWvV3ZlqVIztedSdk9SKcDUNv8AlIz7U9y7Ncx40/qRzBMP3PLedVvN1PaWXdjydVMV4tHPw8zNSaqqLoPuu9s/qdpOrWp4jy0W6+fNxV4StU0vLtZ+nY+ZYriu3etxXTVHmnmAdlhPXH0Y6z8xV7JZswnrj6MdZ+Yq9kgqgv8A4av9Kfa4Od/8NX+lPtcAWwdCPRNt76Da/hhnDB+hHom299BtfwwzgAAGo+1vh15fRTWZpomryNmq5PHwcQrDlbn1R0adw9Pta0Wmjv1ZeLVapj45VM67h1afrWdg1RMTj5Fy1MT/AOmqY/kD4YNUU5tiqfNFymf3rYOimXazumGh5NmeaK8aOFTUTxPMLEuwvvOzr/Sq3odd6mcnSJps93n30xMTVyCQoAAADH+pF+jF2Drt+uqKYowbs8//AGyyBpHtk7zsbW6T5eNTeinLzo8lRb58aqZ8JBXBrN+MnVcrIpnmLl2qqJ+WXUfszzMz630xbNy/k27Nqia666oimmPPMgsi7EOHXi9BdLm5HFVd27PHxd5vFg/QnQY270t0XTuO7P2PTcmPVNURLOAAAFdnbwwZxusFeTMTEZFE1RPr44WJoXe6L7ZvTlaJuWxa/sKLdVq9Vx/iqq8PYCHCQ/YHzrWH1juUXPPkYk26fH4e9CPDOug+5v6J9UtE1eu7FuxbyafKzPm7oLXh19My7edp+PmWqoqovW6a4mPN4xy7AAAAEzERzPgCGHukWdRXd2xg0V+/t+VmuPliOENm8O2dvO1uvq9l2sO9TdwsKmm1RxPmriOKv3w0eDY3ZvxK8vrDoNNEczRk01z8kTC1JXh2Dds3NX6tTql213sTDx6+auPNX4TCw8ERfdGvyb0T6V/2yhCm97o1+TeifSv+2UIQbR7K/pv0H9Or2LRqfGiIn1Kueyv6b9B/Tq9i0an72PkBDztzdH4vW/6daFie/jwzKKKfP6p4QsmJieJ864vWtNxNX0vI07NtRcsX6JorpmPgmOFZfaZ6X5fTjfmRZptTOm5VU3Ma5Ee9iJmZ7vyxAPP7PXUXM6d7/wAPUaL1UYV2uLeVRz4TRM+Ph61kevaxh690p1XVcC7TcsZGk3q6ZiefPanwVKRPE8wlR2WusNNjZOv7D17L4or07InCrrq8InydUzHsBFm5+Eq+WXGHKv7+r5XGAWkdl30M6N+h/KG0Gr+y76GdG/Q/lDaAIMe6Oflft36Nd/ihE5LH3Rz8r9u/Rrv8UInA372GPTLb+aj2rG1cnYY9Mtv5qPasbAAAa67SXoW3F9H/AJtitddpL0Lbi+j/AMwVYZH4xc/Sn2uen/j1j5yPa4ZH4xc/Sn2uen/j1j5yPaC2Hor6K9u/QqGYMP6K+ivbv0KhmAK8e316Z6votv2I6pFdvr0z1fRbfsR1BKP3Pb0g5nzM+xPK9bovWa7VymKqK6ZpqifhiUDfc9vSDmfMz7E9QV69tDpFVs/dde5NIxeNKz65qqiinwtVz8H7kcVuPU3aGnb22jm6HqFqmum9bmKKpjxpq48JhVr1O2jqGyd452g6hZqt12Lk9zmPPT8E/UDcXYz6uXdmbtp27ql+ftTn1RTHenwtVzPPKTfbPvW7/RG/etVRVRXXFVMx8MTCt6xdrs3qLtuqaa6JiqmY+CUl8jq3b3h2b7+29UyedVwaoinvz765REecEZZeptP8pdP+kUfxQ8uXqbT/ACl0/wCkUfxQC3fQf7kwfo9v+GHddLQf7kwfo9v+GHdBWB2sfTVrfz1XtambZ7WPpq1v56r2tTAyjZewt0bwpu1aBpteXFr7/uz5mSf1FdTf9OXv90JC+50U01WNc71MT72nzx8aYnkrX5uj/bAKtv6iupv+nL3+6D+orqb/AKcvf7oWk+Stfm6P9sHkrX5uj/bANSdk3burbZ6U4em6zi1Y2TR56J+Bt5+UxFMcRERHxP0AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAHyzMe1lYtzHvURXbuUzTVEx51Z3an6aX9g9QMmbFmr7W5dc3LFfHh4+f98rNmr+0b01xeouxcnEizTOfZomvGq+HvR5o5BVuPS3LoudoGs5OlajYrs5GPcmiqmqOPNLzQb17KfWXJ6d7kp03ULtVej5dUU3ImfCifglYvoup4WsaZY1DAv0X8e/RFVFVM8xMSpzSF7M3aC1LYmbZ0XXb9zJ0Wurj308za+T4gT517au39ctTb1PSsW/E+eZtxz9bXmq9nHpPqN2q9e27xcq8803qo/m2LtLc2jbp0izqejZtvJsXaeYmmrxj5YewDS2L2YekNmuK6tvVXJieY5yK/8AlnO2umeyduxTGl6DjW+75u/TFftZgA42rdu1RFFqimimPNTTHEQ5AA43Ldu5RNFyimumfPFUcw5AMT3F052Zr8zOpaFi3Jq8800RT7GHZPZv6SX65rr234z5+L9X/LboDVWk9nvpTpd6L2JtumK4+Gq7VV7ZZ1pG3tvbdx5rwdPxcSiiOZriiImI+V6epZ2Jp2Hcy83It2LNunvVV11RERH60Lu1J2kZzvL7Y2Xk1U2fGi/k0zxz8UA+PbH68TqV29srbWRxjUVcZN6ifvpj4IlEeZmZ5lzv3rt+9VdvV1V11zzVVM+My+YDLek2z8ze29cHQ8S1VXFy5E3JiPNTE+P7mLY1m7kX6LNm3VcuVzxTTTHMzKwnsbdIKdmbap3FrGNEavm0xVT3o8bdHwcermJBvDYu3sTa21cDQ8OiKbWLZpo8Ph4+F7YAAAPy5RTXRVRVHNNUcTHxP0BW92zun93aPVDK1OzZmnB1WurIomI8KZmeOP3NELT+0H01w+pGx8jTq7dMZtqJrxrnHjFUQrI3ht3U9r69k6RqmNXYv2K5p99Txz8cAzPs89Tc7ppvixqNuqasG/VTRl2vgqp//srNNnbk0rdWh4+raTlW79i7RE+9mJmmfVKoBsbpH1h3f05zqa9Kzq68OfCvGuTzRx8UesFqQirsztjbby8e3b1/Tb2HdiOK7kTzE/qhmFfas6WRjzXGpXJrjzUeSq8f3A30wXrP1E0bp7tHK1LUcmmm/NuYsWonmqqrjw8Ggt99sjSLGNcsbZ0u5evzTPcvVz72mfklEzqX1D3Lv/V6tQ17OuXvH+ztc+8o+SAdvc3VLeGsa7l6j9uMqzF+7NcUUXJiKY58zzv6f7v/AOu5v7Wf+WLvd2NtjU93bjxdF0qxXdvX7kU+EcxTHPnkEoOw1i7r3Pu6/uDVNSy7uDg08RFy5PdrmfD9abbBeiGwMLp5sbD0XHtxF6KYqv1fDNcx4s6BpLtp+hLO+cpVqz51lXbT9CWd85SrVnzg9TaP5S4Hz9PtW37R/JfTPotv+GFSG0fylwPn6fatv2j+S+mfRbf8MA9QABrTtP8AoO3J9H/nDZbWnaf9B25Po/8AOAVaXPwlXyvvpX9543ztPtfC5+Eq+V99K/vPG+dp9oLZOkPo10L6JR7GVsU6Q+jXQvolHsZWDSvbE3r/AER6T5dqxd8nm539nZ+OP8X7pVpVTzVMz8M8pO9vzeMatvrG29jZHlMfBtxVMRPhFUx4wjCANmdn3pbk9Ut11aVRkfYti3RNVd6aeYiYjwhIb7i23/qOj/ZIIWiaX3Ftv/UdH+yT7i23/qOj/ZIIWiaX3Ftv/UdH+yUcevXTbK6Zbxq0W9c8taqjvWrvHEVwDX1q5Xau03Lc8VUzzE+qVmvZH3lb3d0h0+Zrib+DH2Nc5nxmaYjxVjpS+5/b0+1m9MvbOXe4x8y3/YUTPnuTP/EAnmwnrj6MdZ+Yq9ks2YT1x9GOs/MVeyQVQX/w1f6U+1wc7/4av9Kfa4Atg6Eeibb30G1/DDOGiujnWHp9pnTbQ8HN161ayLOJbouUTHmmKYZd/Xf00/1HZ+oGxxrj+u/pp/qOz9TtaT1f6f6rqFrAwdetXci9PdooiPPIM9Vy9tLpvXs7qNd1fDszTpmpz36Jj4K+Oa+f1ysZpmKqYqjzTHMMA679O8LqNsbK0m/bo+yqaZqx7kx401R8EfKCqdsvs8dTMzppvmxqVFdU4V6fJ5Nv4JpmY5nj18MR3xtfVNo7iytF1bHrtXrFc081UzEVcfDDwgW/7O3LpW6tDx9X0nKt37F6iKve1RM08/BPxvZVWdI+sG7unOdTXpWdXXic++xrk80cfFCVGyu2LtvMs029wabdwrkeFVyJ5if1QCVY0ZT2p+k02+9Os1xVx5vI1f8ADEN49sPaWDYrp0LBvZ93zU1c92P3gkburX9M21ouRq2q5NFjHsUzVM1Txz8UK1u011Vyupm97l+1dqjSsSZoxLfHHEfDPx8ut1k617t6j5ddObmV2NP595jW54p4+OPhauAbm7JXT+9vTqdhX7tia8HAri9emY97PE+Zq3a+haluPWcfStKxrmRkXqopimmOePlWX9mvpfi9NtkWseq1H2yyaYuZVc+fvceaAbSx7VuxYos2qe7bt0xTTHqiHMAAAGue0Rsaxv3pnqGlV0d69bp8vY48810xPENjFURMTE+MSCnLV8DI0vU8jT8qiaL2Pcm3XE/BMOrTM01RVE8TE8wlv20eiGThahe3ttzDm5jXZ72XbtxzNMz/AIuESKommZiqJiY88SCcnYx644mfpNnZe5cyLeZZ8Ma7cniK49XKWVNUVUxVTMTE+aYU34OXkYOXbysW7XavWqoqorpniYmEkukXax3Jty3bwdz2J1XDoiKaZieK4+WQT/Ee9F7WfTXLx6a87Iu4Vc+eiaJq4+qHZ1HtW9LcezNeNqNzJr48KYtVR/IG+2hu1b1nwdh7Vv6VpeRRd1rLomimmmrnyUTH30/G0r1S7YGo6ljXMLaGnzg880zeuT3pmPXHqRb3Dreqa/qVzUNWzLuVkXJmZruVcyDq6hlXs7Ov5mRVNd2/cquVzPwzM8y+Vuiq5cpopjmqqYiI+Nxb/wCyP0cy987ps63qeNVTo2Fciqrv0+F2Y+CASc7FHTyrZvTb7ZZlmbedq003q6ao8aYiJjhv188Wxbxse3j2aYpt26YppiPgiH0BEX3Rr8m9E+lf9soQpve6Nfk3on0r/tlCEG0eyv6b9B/Tq9i0an72PkVc9lf036D+nV7Fo1P3sfID9a17Q/TXD6kbDyNOrt0xnWKZuYt34aav/wCQ2UAp43Jo+boOtZWlZ9mq1fx7k0VU1RxPhLpWbtyzX37VdVFXExzE8eEpodubpDF2xO+tExvf0z/4uiinzx/mQsmJieJ8JB+EBALSOy76GdG/Q/lDaDV/Zd9DOjfofyhtAEGPdHPyv279Gu/xQiclj7o5+V+3fo13+KETgb97DHplt/NR7Vjas7sgbi0jbPVOjUdZy6cbGi1xNc/KnV/Xf00/1HZ+oGxxrj+u/pp/qOz9R/Xf00/1HZ+oGx2uu0l6FtxfR/5so2hu3Qd2YteVoOdRl2qJ4qqp+Bi/aS9C24vo/wDMFWGR+MXP0p9rnp/49Y+cj2uGR+MXP0p9rnp/49Y+cj2gth6K+ivbv0KhmDD+ivor279CoZgCvHt9emer6Lb9iOqRXb69M9X0W37EdQSj9z29IOZ8zPsT1QK9z29IOZ8zPsT1ARx7aHSKneG2J3LpNmn7aYFM1VxEfhKPPP1RCRzhftW79muzeoiu3XTNNVMx4TE/ACmy7brtXKrdymaa6Z4mJjxiSmuumJimuqInz8T50gu2V0mubK3hXr2mY0xpGoVzVzTHhRcnxmPihHsB6m0/yl0/6RR/FDy3qbT/ACl0/wCkUfxQC3fQf7kwfo9v+GHddLQf7kwfo9v+GHdBWB2sfTVrfz1XtambZ7WPpq1v56r2tTAmn7nN+A1z9Gn2pioIdh/qDtTZdnVo3FqdOHN6Ke5zTM8+KTv9f/Sz/UlH7OQbSGrf6/8ApZ/qSj9nJ/X/ANLP9SUfs5BtIYBtvrF0+3FqtrTNJ1ynIyrs8UURRMcs/AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABGTtd9CKN3Yde6duY1NOqWaJm9RTH4WIQKz8TIwcu5i5dmuzet1d2uiqOJiVx9URVTNNURMTHExKL3ar7PWPuaze3PtXGos6jRE1XrVMcRc+QECR3dY0zN0nPu4OoY9di/aq7tVFccTDpA2J0k6vbu6cZ9FzSM+5Vid6JuYtdXvK/lTa6RdpnZu78ezjatkW9K1GY4qi7VxRVPxK4XK3crt1xXbrqoqjzTTPEwC47BzcTOsU38TIt3rdUcxVRVzEuwqo2D1h33sy7ROla1f8nE+NFye/E/W35s7tl6jYoos6/otORMffXaa+P3QCbYjVp3bA2Fdpp+y7GTZqn76IomeHsUdrDpdVTz9k5cf/hkG/RHHUO1507sxV9i05d6Y83NuY5YHuztmx5Kq3oWhe++C5VX5v1AmPdu27VE13a6aKY8ZmZ4aq6pdetjbHxbsXNRt5ubTE8WLNUTPPxoN9Qu0F1C3fFdnI1avGxqvDydqO7PHyw1TlZORlXZuZN+5ermeZqrqmqf3g3F1t7Qe7+oV67h28qvT9JmePsa1VMRXHwd7lpiqZqmZmeZl6GhaLqmuZtOHpeFey71U8RTbp5luLafZf6la5Zpv1YNrFtTHP9rXxV9QNGOVFFVdcU0xMzM8REJAa/2UOpGnY837FjHyKafPFNzxZ92cezDqH24t65vexTbx7FXet4/w1THrB8ex10Hrz8yxvPc+HNNizVFeLZuU/fT603LdFNu3TbopimmmOIiPgh88LFsYeLbxsa1RatW6YppppjiIh9gAAAAAAGlu0b0L0jqbpdWXiW7eLrduP7O/Ecd/4pbpAVJ9Run259h6xc07X9OvWJiqYou92e7cj1x8TE1vm79p6BuvTrmDrmm2Mu1XTxM1UR3o+SfPCOO/+x3tzUa6r+2dQr0yeefJTE1xP65kEERI7X+yJ1ExblX2tnFy7cT56rkUy8GOy51Vm95L7XY3Pr8r4A0eJH6H2Q+ouTdp+2NWJi2589VNyKpht3p72O9A067Rlbl1KvUZiYnyMU92I/XAIgdOenu5t96vbwND069eiao793uT3aI9crBezn0M0XpjptOZfooytbvU/wBpfqjxt8x400/E2ZtTaug7X0+3haJptjFtURxE00R3p+WfPL2gAAaS7afoSzvnKVas+dal2htmajvvpzk6Bpc0RkXK4mO9PEIgz2P+oHP4XF/aQCP+0fylwPn6fatv2j+S+mfRbf8ADCDuhdknfuFrGLlXLuL3LVyKp4rjzRKdOhYteFouHiXOO/Zs00VceuI4B3QAGtO0/wCg7cn0f+cNlsP6z7czd29NtX2/p80xk5druUd6eI55BUzc/CVfK++lf3njfO0+1IyrsgdQJqmfK4vjP5yH1weyHv6zmWbtV3F7tFcVT7+PgkE0+kPo10L6JR7Hq7x1i1oG2NQ1i9VEUYliq7PPxRy+WxNKvaJtHTdKyJibuNYpt1THrhi3aB23uPdnT7J0LbddFGRkz3a6qquI7nwwCsvqJr17cu89U1i9equxkZFddEzPmpmfCGPpKfcf9QPzuL+0h9Mfsgb9jItzcvYvciqJq9/HmBuTsB7NnSNg5O4sixEXNSribdUx4xFPhKTjwOnm3bO1dnadoVimKaca1FNUR5u9x4/ve+AAAir7oNs77Y7TwN0Y1ia8jEr8lXNMeaieZmZSqYz1Q2zb3fsXVdBrpp7+Vj127VU/4apjiJBUayTpnuG/tXfOla7j1TFeLkU1eH1fzbzvdj7fsXa4t3sWaO9Pdnvx4w409kDqDTVFUXsXmJ5j+0gE89uajY1bQsPUce5Tct37NNXeifCZ48WM9cfRjrPzFXsl1uge3dwbU6c4GgbirouZWJE09+mrnmJmZe71J0bJ3BszUNJxOPLZFuaaeZ8PMCoy/wDhq/0p9rgktc7IHUCq5VV5XF8ZmfwkOP3H/UD87i/tIBG2Kqo81U/Wd+v/ADVfWkl9x/1A/O4v7SD7j/qB+dxf2kAjb36/81X1s97P1VU9XdA5qn8Yj4W1fuP+oH53F/aQyjpX2XN7bb35petZt3GnHxbvfr4rjngE2MX8VtfoR7H0cLNM0WaKJ89NMQ5g1F2g+iOg9UNMm/VRGLrFmifI5FERzV6qZ+JXz1N6Z7p2DqleJrWnXqLUVTFu9FE9yuPilbG8zcGgaPr+Fcw9W0/HyrVdM0z5S3EzET6pnzAp6E9uo3ZA2xq9+7l7bzqtKqqmavJcTXEz8stL6/2Q+omJVVOm1YuXbpnz1XIpmYBHEbr+5j6p97u/ayz5+Pwj29D7JPUvMu0zm28TGsz56ouxMx+oEeWV9PNgbm3zq9rT9D069emqqIquRRPdoj1ymB077Heg6dXZytz6lVqFXMVVWIp7sR8XMJJbU2poG18C3haJpuPi27ccRNNEd79c+eQas7N/QXSOmeDGoZ1FvM1y7Hv70xz5P4o/e3cAAAAAAAPhn4mPnYd3Ey7VN2zdpmmuiqOYmJjiUJu0l2X87DzcrcexMby2JXM114NuPfUT/wCmPUnATETExMRMT8Egpw1DBy9Pyq8XNx7li9bniqiuniYl1lpfU/ohsXflNd3UdLt2syqPe3rUd3ifXxHnRw3p2M9SsXK7m29apyonxpt3Ke7x8XIIhjemodljqpiXZp+wMa5HwTTd5cMTsudVMiriNOx6fHj313gGjnO1buXa4ot0VV1T5oiOZSo2j2N9zZVymdwapawaefGLfFaQ3S7s5bA2VVYzKsCnUNRtcT5e74xM/oz4Aix2fOzXr+8c2xqm5ca9p2j0zFU0108VXY+Ln4E9tn7b0nauh4+j6Ni0Y+LYpimmmmOOePhetat27NuLdq3Tbop8IppjiI/U5AAAiL7o1+TeifSv+2UIVkXa06T671Q0jTsXRK7VNeNe79Xfq48OOEcfuP8AqB+dxf2kA152V/TfoP6dXsWjU/ex8iGHRTsy7z2h1H0zX9QuY842NVM1xTXEz4wmhT4REAAA6Wu6ZiazpGVpedapu42Tbm3coqjwmJVj9pTplldN9+5GJFuqdPyapuYtzj3sxPjMR8nK0VrXtB9L8Hqbsu7ptVFFGoW/fY16Y8aZ8/H6wVYkJKz2P+oHP4XF/aQ/PuP+oH53F/aQCWnZd9DOjfofyhtBhnRfbObtHp9p+hahNM5GPTxV3Z5jzQzMEGPdHPyv279Gu/xQicsE7WnRLcvVDX9KzdFrs028S1XRX36uPGZiWj/uP+oH53F/aQCNkTMeaeH736/81X1pJfcf9QPzuL+0g+4/6gfncX9pAI29+v8AzVfWd+v/ADVfWkl9x/1A/O4v7SD7j/qB+dxf2kA2/wC55TM7G1TmZn+1p/m3B2kvQtuL6P8AzY32VOmOtdM9tZmn6zXbqu364qp7k8+blnvV3b2Xunp5quhYM0xkZdruUd6fDnkFS+R+MXP0p9rnp/49Y+cj2pIXeyD1Aqu11RdxeJmZ/CQ5YvZD3/aybVyq7i8U1RM/2kAmf0V9Fe3foVDMHg9PNIyNB2TpOj5UxN7Ex6bdfHm5h7wK8e316Z6votv2I6p2dp/oBuvqP1Dq13SK7FOPNmij39fE8w1P9x/1A/O4v7SAd/3Pb0g5nzM+xPVGPsrdC9zdNN05Gp6zcs1W7luaYiirlJwAAGI9WtlabvzZeboWoWYr8pbnyVfHjRV64VcdRtqahs3dmboeo2ardyxcmKeY45j4FurQHam6Ez1LtY+p6LFqzqtqe7VM+EVU/GCuZ6m0/wApdP8ApFH8UJAfcf8AUD87i/tId7QuyRvzD1jEyrt3F7lq7TXVxXHmieQTp0H+5MH6Pb/hh3XX0yzVj6djY9f31u1TRPyxHDsArA7WPpq1v56r2tTJm9cOzTvLeXUPUde065jxj5FyaqYqriJYN9x/1A/O4v7SARsiZjzTJ3qvXP1pJ/cf9QPzuL+0g+4/6gfncX9pAI2d6r1z9Z3qvXP1pJ/cf9QPzuL+0g+4/wCoH53F/aQDCuyPM/1zaV4z+Ej2rOUOOhPZr3jsvqDha7qVzHnHsVRNXdriZ86Y4AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABMRMcTHMSANMddugO2eouFcycezbwNWpiZovUR3Yqn/ANURHigb1T6T7u6f6pXi6tpt6bHemLd+inmmuPX4eZay87XdD0rXMOrE1XCs5Vmrz010gqr2N0w3rvO73NC0PJyKeeJr47sR9bbuD2ROoF/Ei7evWMe5Mc+Tqp5mPqlNjWNW2X020KKsmvE0zFtx72iOImfkaa17te7Fws/yGJiZuRRE8TXFMcfq8QRj3l2bepm3cavJ+09eZYojmqu1MeEfJzy0/nYeTg5FWPl2Llm7TPE0108TCznpr132Fv25TiYmV9j5NfhFnI4iavkYp2mOgWjb30XJ1vRMejH1m1RNcTbjwu/ECup+8y7WrYGRpmpX8DKtzResVzRXTMeaYnh1AOQAGSdOdoapvbdGLoel2qq7t6uIqq45iiPhmWPUW7lcxFFFVUz6oTg7AewvsDSczdGoYk037s93Hqqp8Yp+EG4ujPSLavTPbdqr7FsV51NuKsjKuxEzE8ePEz5oePv/ALSnTraeTXh0Zsahk254qt2J44n5eOGtO3N1c1HQaqNlaLf8jcv2+9k10z492Y8PYhBduV3a5ruVVVVTPMzM8gsT2j2runet51OLm1XNL708RVenvRM/qhvfR9SwNWwLWdpuTbyMa7TFVFdE8xMSpziZieYniUoOxP1b1PSd2Y+zdSyar2nZk921Fc/g6viBPcflMxVTEx5pjl+gAAAAAAAAAAHEeoAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAOI9UAAAAAAAAAAAAAAAAcR6jiPUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAADp65n2tL0nK1C9VEUWLdVczPxQ7jDutFm/f6Z63bxombs488cecFcvX/qbq2/8AeeZfu5VyMC3cmmxZ73vYiPiayffPpmnNv01RMTFyrnn5XwB29K1HM0vOtZmDkXLF63VFVNVE8TEwsg7I/U291C6fxRqVUV6hgTFm7VPnr8POrUTM9zpx8njWcn332PFXdn1c8QDKus/ZWsbz3jka/pOqRgU5ER37UW445+GfP8LX9fYv1uLnFOv0TT6+5T/ynEAhVi9irLqrj7I3VNFPw8WYn+bLdA7Gu2cO5TVqetXc6mPPT5Lu8/VKVADVe1ugXTTb80V4ug2rlyj/ABXJ73P1tmafg4mn41ONhY1rHtUxxFFumKYj6nYAVr9ti1mW+tuZOXFfvrFE0TPm48eGj1gXbP6N5O9dLp3Podmbup4lH9pbpjxuUx5vq8UB9R0/MwMmvGy8e5Zu0TxVTVTMcSDqsy6LUZdzqVo1GF3vLTkU93u+diNqzeu1xRbt111T5opjlLnsWdFdTjXcfe+v4ddixZ99i0Vxx3p9YJq4PMYViKvvvJ08/U+xEREREeaAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAB8c3Ht5eJdxr0RNu7RNNUT6pfYBXF2pejGrbM3Rlavp+Hcu6PkVzXTcop8KPiloaaZj4Fxmpadg6ljVY2oYljKs1eei7biqPqlrXVOz90v1HMqysjQeLlU8zFu53afqgFbeyNpa1u7WrGmaPhXci7cqiJ7lPPdj1ysq7OfTW1022Na06vuzm3uLmRVH+bhlW0djbW2pYptaJo+Lj93zV+Tia/wDdxyyQAAAAAAH5VTTVTNNURMT54lgW8OkGwt03ar+qaDjV36vPXFPEs+Aay2x0L6caBkRk4u38eq9TPNNVUc8Nk41izjWabNi3Tbt0xxFNMcRD6AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAP//Z"
            alt="Chalo Online" style="height:36px;filter:invert(1);flex-shrink:0;">
        <div>
            <div class="nav-title" style="opacity:1;color:white;font-size:12px;">Digital Employee Onboarding Portal
            </div>
            <div style="color:rgba(255,255,255,0.5);font-size:10px;">83A Narendra Tiwari Marg, Sudama Nagar, Indore
                452010</div>
        </div>
        <div class="nav-badge">🔒 SECURE FORM</div>
    </nav>

    <!-- STEP INDICATOR -->
    <div class="step-indicator">
        <div class="step-indicator-bar">
            <div class="step-indicator-fill" id="step-fill"></div>
        </div>
        <div class="step-indicator-text" id="step-text">Step 1 of 15 <span>Mobile Verification</span></div>
    </div>


    <div class="main">

        <!-- ========== PAGE 1: MOBILE VERIFICATION ========== -->
        <div class="page active" id="page-1">

            <!-- LEGAL NOTICE (shown only on this first step) -->
            <div class="legal-notice">
                <div class="icon">⚖️</div>
                <div>
                    <strong>Legal Notice:</strong> This digital onboarding form is legally binding. Your electronic
                    signature, IP address, device fingerprint, and submission timestamp will be recorded as evidence of
                    consent. All information submitted is governed by the laws of India. Submission constitutes full
                    acceptance of all policies and agreements herein.
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="icon">📱</div>
                    <div>
                        <h2>Mobile Number Verification</h2>
                        <p>Let's start by verifying your mobile number with an OTP</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="otp-box" id="otp-section">
                        <div class="otp-top">
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Verify your mobile number
                                </div>
                                <div style="font-size:12.5px;color:var(--gray);line-height:1.5;">An OTP will be sent to
                                    your mobile number. This verifies your identity before you begin the onboarding
                                    form.</div>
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
                                style="height:42px;white-space:nowrap;">Send OTP</button>
                        </div>

                        <!-- OTP Input (hidden until sent) -->
                        <div id="otp-input-section" style="display:none;margin-top:16px;">
                            <div
                                style="background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 16px;margin-bottom:14px;font-size:13px;color:#1e7a52;">
                                <strong>🔔 OTP Sent!</strong> <span id="otp-sent-msg">A 6-digit OTP has been sent to +91
                                    <span id="otp-mobile-display"></span>. Valid for 10 minutes.</span>
                                <div id="otp-demo-hint"
                                    style="margin-top:6px;padding:8px 10px;background:rgba(0,0,0,0.06);border-radius:6px;font-family:monospace;font-size:13px;color:#1e7a52;">
                                </div>
                            </div>
                            <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
                                <div class="field" style="flex:1;min-width:160px;">
                                    <label>Enter OTP <span class="req">*</span></label>
                                    <input type="text" id="otp-input" maxlength="6" placeholder="XX XX XX"
                                        style="font-size:22px;letter-spacing:10px;text-align:center;font-family:'DM Mono',monospace;font-weight:700;"
                                        oninput="this.value=this.value.replace(/\D/g,'');checkOTPInput()">
                                </div>
                                <button class="btn btn-success" id="verify-otp-btn" onclick="verifyOTP()"
                                    style="height:42px;" disabled>Verify ✓</button>
                                <button class="btn btn-secondary btn-sm" onclick="resendOTP()" id="resend-btn"
                                    style="height:42px;display:none;">Resend</button>
                            </div>
                            <div id="otp-error" style="color:var(--red);font-size:12px;margin-top:6px;display:none;">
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

                </div>
            </div>
            <div class="form-nav">
                <div></div>
                <div class="right">
                    <button class="btn btn-primary" id="otp-continue-btn" onclick="nextPage(1)" disabled>Continue to
                        Employment Details →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 2: EMPLOYMENT DETAILS ========== -->
        <div class="page" id="page-2">
            <div class="card">
                <div class="card-header">
                    <div class="icon"></div>
                    <div>
                        <h2>Employment Details</h2>
                        <p>A few basic details about your role at Chalo Online</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Date of Joining <span class="req">*</span></label>
                            <input type="date" id="doj" required>
                        </div>
                        <div class="field">
                            <label>Employment ID</label>
                            <input type="text" id="empid" placeholder="Assigned by HR">
                        </div>

                        <div class="field">
                            <label>Department <span class="req">*</span></label>
                            <select id="dept" required>
                                <option value="">Select Department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        dept-head="{{ $department->head_name ?? '' }}"
                                        {{ old('dept') == $department->id ? 'selected' : '' }}> {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Reporting Manager</label>
                            <input type="text" id="manager" placeholder="Name of your reporting manager">
                        </div>
                        <div class="field">
                            <label>Position / Designation <span class="req">*</span></label>
                            <select id="position" required>
                                <option value="">Select Position</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Employment Type <span class="req">*</span></label>
                            <select id="emptype" required>
                                <option value="">Select Type</option>
                                <option value="Full-Time">Full-Time</option>
                                <option value="Part-Time">Part-Time</option>
                                <option value="Contractual">Contractual</option>
                                <option value="Intern">Intern</option>
                                <option value="Probation">Probation</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(2)"> ← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(2)">Continue to Personal Information →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 3: PERSONAL INFORMATION ========== -->
        <div class="page" id="page-3">
            <div class="card">
                <div class="card-header">
                    <div class="icon"></div>
                    <div>
                        <h2>Personal Information</h2>
                        <p>Tell us a little about yourself</p>
                    </div>
                </div>
                <div class="card-body">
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
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Non-Binary">Non-Binary</option>
                                <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Category</label>
                            <select id="category">
                                <option value="">Select</option>
                                <option value="General">General</option>
                                <option value="OBC">OBC</option>
                                <option value="SC">SC</option>
                                <option value="ST">ST</option>
                                <option value="EWS">EWS</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Blood Group</label>
                            <select id="bloodgroup">
                                <option value="">Select</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="Not Sure">Not Sure</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(3)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(3)">Continue to Address →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 4: ADDRESS DETAILS ========== -->
        <div class="page" id="page-4">
            <div class="card">
                <div class="card-header">
                    <div class="icon"></div>
                    <div>
                        <h2>Address Details</h2>
                        <p>Your current and permanent address</p>
                    </div>
                </div>
                <div class="card-body">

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
                            <select id="currstate">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->name }}">{{ $state->name }}</option>
                                @endforeach
                            </select>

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
                            <input type="tel" id="phone" placeholder="+91 XXXXX XXXXX" required>
                        </div>
                        <div class="field">
                            <label>Email Address <span class="req">*</span></label>
                            <input type="email" id="email" placeholder="personal@email.com" required>
                        </div>
                    </div>

                    <div class="section-label" style="justify-content:space-between;">
                        <span>🏠 Permanent Address</span>
                        <label
                            style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;color:var(--mid);text-transform:none;letter-spacing:0;cursor:pointer;background:var(--yellow-light);border:1.5px solid var(--yellow);border-radius:20px;padding:4px 12px;">
                            <input type="checkbox" id="same-as-current" onchange="copyCurrentToPermanent(this)"
                                style="accent-color:var(--yellow-dark);width:14px;height:14px;cursor:pointer;">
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
                            <select>
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->name }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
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

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(4)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(4)">Continue to Educational Background
                        →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 5: EDUCATIONAL BACKGROUND ========== -->
        <div class="page" id="page-5">
            <div class="card">
                <div class="card-header">
                    <div class="icon">🎓</div>
                    <div>
                        <h2>Educational Background</h2>
                        <p>List your qualifications, most recent first</p>
                    </div>
                </div>
                <div class="card-body">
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
                                    <td data-label="Degree / Course"><input type="text"
                                            placeholder="B.Tech / MBA..."></td>
                                    <td data-label="University / Institute"><input type="text"
                                            placeholder="University Name"></td>
                                    <td data-label="Year of Completion"><input type="text" placeholder="2022">
                                    </td>
                                    <td data-label="Grade / %"><input type="text" placeholder="8.5 / 85%"></td>
                                    <td data-label="City"><input type="text" placeholder="City"></td>
                                </tr>
                                <tr>
                                    <td data-label="Degree / Course"><input type="text"
                                            placeholder="12th / HSC..."></td>
                                    <td data-label="University / Institute"><input type="text"
                                            placeholder="School / Board"></td>
                                    <td data-label="Year of Completion"><input type="text" placeholder="2018">
                                    </td>
                                    <td data-label="Grade / %"><input type="text" placeholder="85%"></td>
                                    <td data-label="City"><input type="text" placeholder="City"></td>
                                </tr>
                                <tr>
                                    <td data-label="Degree / Course"><input type="text"></td>
                                    <td data-label="University / Institute"><input type="text"></td>
                                    <td data-label="Year of Completion"><input type="text"></td>
                                    <td data-label="Grade / %"><input type="text"></td>
                                    <td data-label="City"><input type="text"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(5)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(5)">Continue to Employment History →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 6: EMPLOYMENT HISTORY ========== -->
        <div class="page" id="page-6">
            <div class="card">
                <div class="card-header">
                    <div class="icon">💼</div>
                    <div>
                        <h2>Employment History</h2>
                        <p>Tell us about your most recent job, if any</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="section-label" style="justify-content:space-between;">
                        <span>💼 Employment History</span>
                        <label
                            style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;color:var(--mid);text-transform:none;letter-spacing:0;cursor:pointer;background:var(--yellow-light);border:1.5px solid var(--yellow);border-radius:20px;padding:4px 12px;">
                            <input type="checkbox" id="is-fresher" onchange="toggleFresher(this)"
                                style="accent-color:var(--yellow-dark);width:14px;height:14px;cursor:pointer;">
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

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(6)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(6)">Continue to Government Identifiers
                        →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 7: GOVERNMENT IDENTIFIERS ========== -->
        <div class="page" id="page-7">
            <div class="card">
                <div class="card-header">
                    <div class="icon">🪪</div>
                    <div>
                        <h2>Government Identifiers</h2>
                        <p>Your Aadhaar and PAN details</p>
                    </div>
                </div>
                <div class="card-body">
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

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(7)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(7)">Continue to Bank Details →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 8: BANK DETAILS ========== -->
        <div class="page" id="page-8">
            <div class="card">
                <div class="card-header">
                    <div class="icon">🏦</div>
                    <div>
                        <h2>Bank Details</h2>
                        <p>For salary disbursement</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="field">
                            <label>Account Holder Name <span class="req">*</span></label>
                            <input type="text" id="account_holder_name" placeholder="As per bank records" required>
                        </div>
                        <div class="field">
                            <label>Bank Name <span class="req">*</span></label>
                            <input type="text" id="bankname" placeholder="e.g. SBI, HDFC, ICICI" required>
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
                                and are held in my name. I authorize Chalo Online to use these details for salary
                                disbursements. Any incorrect details leading to failed transactions will be my sole
                                responsibility.</div>
                            <label class="section-ack-check">
                                <input type="checkbox" class="section-checkbox" data-section="bank"
                                    onchange="trackSectionAck(this)">
                                I confirm the above bank details are correct and belong to me.
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(8)"> ← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(8)">Continue to Nominee & Emergency Contact
                        →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 9: NOMINEE & EMERGENCY CONTACT ========== -->
        <div class="page" id="page-9">
            <div class="card">
                <div class="card-header">
                    <div class="icon">🧑‍👧</div>
                    <div>
                        <h2>Nominee &amp; Emergency Contact</h2>
                        <p>Last step of the joining form — almost there!</p>
                    </div>
                </div>
                <div class="card-body">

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
                            <input type="tel" id="emerphone" placeholder="+91 XXXXX XXXXX" required>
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
                    <div style="background:var(--black);border-radius:12px;padding:20px 24px;margin-top:8px;">
                        <div
                            style="color:var(--yellow);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">
                            📜 Joining Form — Overall Declaration</div>
                        <div style="color:rgba(255,255,255,0.8);font-size:13px;line-height:1.8;margin-bottom:14px;">
                            I, <strong id="joining-decl-name" style="color:var(--yellow);">[Employee Name]</strong>,
                            hereby solemnly declare that all information furnished in this Joining Form is true,
                            correct, and complete to the best of my knowledge and belief. I understand that any
                            misrepresentation, concealment, or falsification of facts shall render me liable for
                            immediate dismissal and/or legal proceedings as deemed fit by <strong
                                style="color:var(--yellow);">Chalo Online</strong>.
                        </div>
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
                            <input type="checkbox" id="joining-form-declare"
                                style="accent-color:var(--yellow);width:16px;height:16px;flex-shrink:0;margin-top:2px;cursor:pointer;"
                                onchange="updateJoiningDeclName()">
                            <span style="color:rgba(255,255,255,0.9);font-size:13px;line-height:1.5;">I agree to the
                                above declaration and confirm this Joining Form is submitted voluntarily and in good
                                faith.</span>
                        </label>
                    </div>

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(9)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(9)">Continue to Terms & Conditions →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 10: TERMS & CONDITIONS ========== -->
        <div class="page" id="page-10">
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
                        style="background:var(--black);border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:20px;align-items:center;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📧</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    Official Email</div>
                                <div style="color:var(--yellow);font-weight:700;font-size:13px;">support@chaloonline.in
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📞</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    HR Team</div>
                                <div style="color:var(--yellow);font-weight:700;font-size:13px;">+91 78801 34001</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;">📍</span>
                            <div>
                                <div
                                    style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">
                                    Registered Office</div>
                                <div style="color:rgba(255,255,255,0.85);font-size:12px;">83A Narendra Tiwari Marg,
                                    Sudama Nagar, Indore 452010</div>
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
                            Chalo Online.</p>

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
                            <li>Represent Chalo Online professionally in all client interactions.</li>
                        </ul>

                        <h3>V. PROBATION PERIOD</h3>
                        <p>Employment will be subject to a probationary period of <strong>90 (ninety) days</strong>,
                            during which performance and suitability for the role will be evaluated. Upon successful
                            completion, the employee will be confirmed as a full-time employee of Chalo Online.</p>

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
                            <strong style="color:#3B5BDB;">📌 Note:</strong> If an employee joins Chalo Online
                            <strong>after the 20th of any calendar month</strong>, their salary for that month
                            <strong>will not be processed in the current salary cycle</strong>. The first salary will be
                            processed in the <strong>following month's salary cycle</strong>, inclusive of any prorated
                            amount for the joining month.
                        </div>

                        <h3>IX. AGREEMENT & ENFORCEMENT</h3>
                        <p>This agreement supersedes all prior agreements and representations. It can only be modified
                            in writing by both parties. The employee must formally accept this offer within the deadline
                            specified in their individual Offer Letter, after which the offer will lapse.</p>
                        <p>This document constitutes part of the entire agreement between the employee and Chalo Online,
                            and is governed by the <strong>laws of India</strong>.</p>

                        <h3>X. FUTURE COMMUNICATIONS & POLICY UPDATES</h3>
                        <div
                            style="background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:#3B5BDB;">📧 Communication Policy:</strong> All future official
                            communications, policy updates, HR notices, salary revisions, and amendments to employment
                            terms will be sent exclusively to the employee's <strong>registered email address</strong>.
                            The employee is responsible for keeping their registered email active and regularly checking
                            it. Chalo Online shall not be liable for any consequence arising from the employee's failure
                            to read official communications sent to their registered email.
                        </div>

                        <h3>XI. DISPUTE RESOLUTION</h3>
                        <div
                            style="background:#FFF8E7;border:1.5px solid #FFE082;border-left:4px solid #F5C400;border-radius:8px;padding:12px 16px;margin:8px 0;">
                            <strong style="color:#7A5C00;">⚖️ Dispute Resolution:</strong> Any grievance, complaint, or
                            dispute arising in connection with employment, compensation, conduct, or separation must be
                            raised <strong>in writing via email to <a href="mailto:support@chaloonline.in"
                                    style="color:#C49A00;">support@chaloonline.in</a></strong>. Disputes raised
                            verbally or through any other channel will not be officially recognised or processed. Chalo
                            Online will acknowledge and respond to all email disputes within <strong>7 working
                                days</strong>. If unresolved, the matter shall be escalated to arbitration as per the
                            Arbitration and Conciliation Act, 1996, with jurisdiction in Indore, Madhya Pradesh.
                        </div>

                        <h3>XII. BACKGROUND VERIFICATION</h3>
                        <p>Employment at Chalo Online is subject to satisfactory background verification, including but
                            not limited to educational credentials, previous employment records, and police/character
                            verification. Any negative finding during background verification may result in immediate
                            termination without notice or compensation.</p>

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
                            <strong>support@chaloonline.in</strong>. HR contact: <strong>+91 78801 34001</strong>.
                        </div>
                    </div>

                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(10)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="tnc-next" onclick="nextPage(10)" disabled>Continue to NDA
                        →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 11: NDA ========== -->
        <div class="page" id="page-11">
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
                        <p>This Non Competence and Non-Disclosure Agreement (hereinafter referred to as this
                            "Agreement") is made between <strong>CHALO ONLINE</strong>, a firm registered in Indore
                            having its registered office at 83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010,
                            Madhya Pradesh, India (hereinafter referred to as the "Company") and the Employee
                            (hereinafter referred to as the "Employee").</p>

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
                            <strong>Future Amendments Notice:</strong> Chalo Online reserves the right to amend this
                            Agreement at any time. Any modifications will be communicated to you at your
                            <strong>registered email address</strong> at least 7 days prior to taking effect. Continued
                            employment after the effective date constitutes acceptance of the revised terms.
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(11)">← Back</button>

                <div class="right">
                    <button class="btn btn-primary" id="nda-next" onclick="nextPage(11)" disabled>
                        Continue to Rule Book →
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 12: RULE BOOK ========== -->
        <div class="page" id="page-12">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📖</div>
                    <div>
                        <h2>Official Rule Book & Code of Conduct</h2>
                        <p>Chalo Online — Company First | Process Driven | Growth Focused | People Respected</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="policy-scroll" id="rulebook-scroll" onscroll="checkScroll('rulebook')">
                        <h3>1. PURPOSE</h3>
                        <p>This Rule Book defines the standards of professional conduct, discipline, accountability, and
                            operational behavior expected from every individual associated with Chalo Online. The
                            objective is to ensure ethical conduct, operational consistency, long-term company growth,
                            and a respectful and professional work environment.</p>

                        <h3>2. COMPANY-FIRST PRINCIPLE</h3>
                        <p>All decisions, actions, and behaviors must prioritize the long-term interests, reputation,
                            sustainability, and growth of Chalo Online. Personal convenience, individual targets, or
                            short-term gains must never override organizational interests. Employees are expected to
                            evaluate decisions through the lens of company impact before execution.</p>

                        <h3>3. PROCESS COMPLIANCE</h3>
                        <p>Chalo Online operates on structured processes and systems. Adherence to approved Standard
                            Operating Procedures (SOPs) is mandatory across all functions. Any deviation must be:
                            Justified, Documented, and Approved by authorized leadership.</p>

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
                        <p>Customer support teams are the official voice of Chalo Online. They must handle queries
                            professionally, take ownership of issues until resolution, and escalate matters
                            appropriately. Ignoring customer concerns or providing misleading information is
                            unacceptable.</p>

                        <h3>9. HUMAN RESOURCES & WORKPLACE STANDARDS</h3>
                        <p>Chalo Online is committed to maintaining fairness, transparency, and equal opportunity. All
                            grievances, feedback, and disciplinary matters will be handled through defined HR processes.
                            Internal politics, favoritism, or toxic behavior will be addressed strictly.</p>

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
                                long-term interest of Chalo Online?"</em> Decisions that conflict with this principle
                            must not be pursued.</p>

                        <h3>15. AMENDMENTS</h3>
                        <p>Chalo Online reserves the right to modify, update, or amend this Rule Book at any time.
                            Revised versions will be communicated formally and shall supersede previous versions.</p>
                    </div>
                    <div class="scroll-prompt" id="rulebook-scroll-prompt">↓ Scroll to read the complete Rule Book
                        before accepting</div>

                    <div class="agree-box" id="rulebook-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="rulebook-agree" onchange="updateAgreement()">
                        <label for="rulebook-agree">I, <strong id="rulebook-name-display">[Employee Name]</strong>,
                            acknowledge that I have read and fully understood the Chalo Online Employee Rule Book & Code
                            of Conduct and agree to comply with all its terms.</label>
                    </div>
                    <div class="future-changes-notice">
                        <span style="font-size:16px;">📧</span>
                        <div>
                            <strong>Future Amendments Notice:</strong> The Rule Book may be updated by Chalo Online at
                            any time as the organisation evolves. All revisions will be formally communicated to you via
                            your <strong>registered email address</strong>. The revised version shall supersede all
                            prior versions upon the communicated effective date.
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(12)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="rulebook-next" onclick="nextPage(12)" disabled>Continue to
                        Travel Policy →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 13: TRAVEL POLICY ========== -->
        <div class="page" id="page-13">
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
                            performing official duties for Chalo Online. The policy ensures fairness, transparency, and
                            cost control while supporting business operations.</p>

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
                            <li>Two-Wheeler (Sales/Field Staff): Actuals or ₹ 4 per km</li>
                            <li>Four-Wheeler Personal (ASM/Approved roles): ₹ 6 per km</li>
                            <li>Auto/Taxi (when personal vehicle not used): Actuals with receipt</li>
                            <li>Public Transport (All employees): Actual ticket cost</li>
                        </ul>
                        <p><strong>Outstation Travel:</strong> Must be pre-approved. Eligible: Bus/Train (Sleeper/AC as
                            approved), Economy class airfare (Management only, with approval), Local conveyance at
                            destination.</p>

                        <h3>DAILY ALLOWANCE (DA)</h3>
                        <ul>
                            <li>Sales / Field Staff: ₹ 1,000 per day</li>
                            <li>ASM: ₹ 1,200 per day</li>
                            <li>Management: ₹ 1,500 per day</li>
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
                        <p>Chalo Online reserves the right to modify or withdraw this policy at any time. Final
                            interpretation lies with Management.</p>
                    </div>
                    <div class="scroll-prompt" id="travel-scroll-prompt">↓ Scroll to read the complete policy before
                        accepting</div>

                    <div class="agree-box" id="travel-agree-box" style="opacity:0.5;pointer-events:none;">
                        <input type="checkbox" id="travel-agree" onchange="updateAgreement()">
                        <label for="travel-agree">I, <strong id="travel-name-display">[Employee Name]</strong>,
                            acknowledge that I have read and fully understood the Chalo Online Travel Allowance Policy
                            and agree to comply with its terms.</label>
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
                <button class="btn btn-secondary" onclick="prevPage(13)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" id="travel-next" onclick="nextPage(13)" disabled>Continue to
                        Documents →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 14: DOCUMENTS ========== -->
        <div class="page" id="page-14">
            <div class="card">
                <div class="card-header">
                    <div class="icon">📁</div>
                    <div>
                        <h2>Document Uploads</h2>
                        <p>Upload clear scanned copies or photos — PDFs, JPG, PNG accepted (max 5MB each)</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="section-label">📜 Required Documents <span style="color:var(--red);">*</span></div>
                    <div class="upload-grid">
                        <div class="upload-item" id="upload-id">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-id','id-status','id-name')">
                            <div class="upload-icon">🪪</div>
                            <div>
                                <div class="upload-label">Copy of ID Proof <span style="color:var(--red)">*</span>
                                </div>
                                <div class="upload-status" id="id-status">Aadhaar / Voter ID / Passport</div>
                                <div class="upload-req" id="id-req">Required</div>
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
                                <div class="upload-label">Bank Document</div>
                                <div class="upload-status" id="bank-status">Cancelled cheque or passbook copy</div>
                                <div class="upload-req" id="bank-req"></div>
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
                                    style="width:100%;padding:8px;background:var(--black);color:var(--yellow);border:none;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;letter-spacing:0.5px;">📷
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
                                <div class="upload-status" id="offer-status">Signed offer letter from Chalo Online
                                </div>
                                <div class="upload-req" id="offer-req">Required</div>
                            </div>
                        </div>
                    </div>

                    <div class="section-label" style="margin-top:24px;">📎 Additional Documents (If Applicable)</div>
                    <div class="upload-grid">
                        <div class="upload-item" id="upload-employer">
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                onchange="handleUpload(this,'upload-employer','employer-status','employer-name')">
                            <div class="upload-icon">🏠 </div>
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
                        <strong style="color:var(--dark);">📜 Note:</strong> All uploaded files are stored securely and
                        encrypted. They are accessible only to the HR department. File size limit: 5MB per document.
                        Supported formats: PDF, JPG, PNG. For remote employees, digital/scanned copies are accepted for
                        initial processing. Originals must be presented upon first office visit.
                    </div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(14)">← Back</button>
                <div class="right">
                    <button class="btn btn-primary" onclick="nextPage(14)">Continue to Sign & Submit →</button>
                </div>
            </div>
        </div>

        <!-- ========== PAGE 15: SIGN & SUBMIT ========== -->
        <div class="page" id="page-15">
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
                        style="background:var(--black);color:rgba(255,255,255,0.85);border-radius:10px;padding:20px 24px;font-size:13px;line-height:1.8;margin-bottom:24px;">
                        <div
                            style="color:var(--yellow);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">
                            📜 Final Declaration</div>
                        I, <strong id="final-name" style="color:var(--yellow)">[Employee Name]</strong>, hereby
                        declare that:
                        <ul style="margin-top:10px;padding-left:18px;display:flex;flex-direction:column;gap:6px;">
                            <li>All information provided in this joining form is accurate and complete to the best of my
                                knowledge.</li>
                            <li>I have read, understood, and voluntarily agree to the NDA, Rule Book, and Travel Policy
                                of Chalo Online.</li>
                            <li>I understand that providing false information may result in immediate termination and/or
                                legal action.</li>
                            <li>I acknowledge that my digital signature, IP address, device information, and the
                                timestamp of this submission serve as legally valid electronic evidence under the
                                Information Technology Act, 2000 (India).</li>
                            <li>I authorize Chalo Online's HR department to complete any pending joining formalities on
                                my behalf as a remote employee.</li>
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
                            <div class="sig-hint" id="sig-hint">Sign here with your mouse or finger âœï¸</div>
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
                        <div class="ts-badge" id="timestamp-display">📌 Loading timestamp...</div>
                        <div class="ts-badge" id="ip-display">ðŸŒ Recording IP...</div>
                    </div>

                    <!-- Mobile already verified in Step 1 -->
                    <div
                        style="background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 16px;margin-top:24px;display:flex;align-items:center;gap:12px;">
                        <span style="font-size:24px;">✅</span>
                        <div>
                            <div style="font-weight:700;color:#1e7a52;font-size:14px;">Mobile Verified</div>
                            <div style="font-size:12px;color:#2D9E6B;margin-top:2px;">+91 <span
                                    id="verified-number-copy"></span> was verified in Step 1.</div>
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
                        draw your signature before submitting.</div>
                </div>
            </div>
            <div class="form-nav">
                <button class="btn btn-secondary" onclick="prevPage(15)">← Back</button>
                <div class="right">
                    <button class="btn btn-success" id="submit-btn" onclick="submitForm()" disabled
                        style="font-size:15px;padding:14px 32px;">
                        ✅ Submit Onboarding Form
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== SUCCESS PAGE ========== -->
        <div class="page" id="page-16">
            <div class="card">
                <div class="success-page" id="employee-success-view">
                    <div class="success-icon">✅</div>
                    <h2>Onboarding Complete!</h2>
                    <p>Your digital onboarding form has been successfully submitted to Chalo Online HR. Your data is
                        encrypted and securely stored.</p>
                    {{-- <div class="meta-row" style="margin-bottom:28px;">
                        <span id="submit-name">— </span>
                        <div class="meta-dot"></div>
                        <span id="submit-pos">— </span>
                        <div class="meta-dot"></div>
                        <span id="submit-time">— </span>
                    </div> --}}

                    <!-- Print for employee (no sensitive admin data) -->
                    {{-- <button class="btn btn-primary" onclick="printEmployeeCopy()" style="margin-bottom:12px;">🖨️
                        Print / Save My Copy</button> --}}

                    <div
                        style="margin-top:20px;padding:16px 20px;background:var(--yellow-light);border:1.5px solid var(--yellow);border-radius:10px;font-size:13px;color:var(--dark);line-height:1.6;max-width:500px;margin-left:auto;margin-right:auto;">
                        <strong>📜 What happens next?</strong><br>
                        The HR team will review your submission and reach out within <strong>2 working days</strong>.
                        Any additional document requests will be sent to your registered email. Policy changes will also
                        be communicated via your registered email.
                    </div>
                </div>
            </div>
        </div>

        <!-- PRINT TEMPLATE (hidden, rendered on print) -->
        <div id="print-document" style="display:none;">
            <div class="print-header">
                {{-- <div class="print-logo-block">
                    <div class="print-logo-co">CO</div>
                    <div>
                        <div class="print-co-name">CHALO ONLINE</div>
                        <div class="print-co-addr">83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010</div>
                    </div>
                </div> --}}
                <div class="print-title-block">
                    <div class="print-doc-title">EMPLOYEE JOINING RECORD</div>
                    <div class="print-ref" id="print-ref">Ref: — /div>
                        <div class="print-ts" id="print-ts">Submitted: — /div>
                        </div>
                    </div>
                    <div id="print-body"></div>
                    <div class="print-footer">
                        <div>This document is system-generated and constitutes a legally binding record under the
                            Information Technology Act, 2000 (India).</div>
                        <div style="margin-top:4px;opacity:0.6;font-size:9px;">Chalo Online · 83A Narendra Tiwari
                            Marg, Sudama Nagar, Indore 452010 · support@chaloonline.in · +91 78801 34001</div>
                    </div>
                </div>

            </div><!-- /main -->
            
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
                let staffId = '';

                const urlParams = new URLSearchParams(window.location.search);

                const sharedJoiningViewMode = urlParams.get('view') === 'joining';
                let staffOnboardingId = urlParams.get('id') || urlParams.get('staff_id') || '';

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                const API_ENDPOINTS = {
                    status: "{{ route('staff-onboarding.status') }}",
                    getData: "{{ route('staff-onboarding.get-data') }}",
                    complete: "{{ route('staff-onboarding.complete') }}",
                    uploadDocument: "{{ route('staff-onboarding.upload-document') }}",
                    otpSend: "{{ route('staff-onboarding.otp.send') }}",
                    otpVerify: "{{ route('staff-onboarding.otp.verify') }}",
                    otpResend: "{{ route('staff-onboarding.otp.resend') }}",
                    checkEmployeeCode: "{{ route('staff-onboarding.check-employee-code') }}",
                    getStaff: "{{ route('staff-onboarding.get-staff') }}",
                    complete: "{{ route('staff-onboarding.complete') }}",
                    
                    generatePdf: "{{ route('staff-onboarding.generate-pdf') }}"
                };

                // INIT
                window.onload = function() {
                    updateTimestamp();
                    setInterval(updateTimestamp, 1000);
                    initCanvas();
                    // buildSummary();
                };

                function updateTimestamp() {
                    const now = new Date();
                    const ts = now.toLocaleString('en-IN', {
                        dateStyle: 'long',
                        timeStyle: 'medium'
                    });
                    const el = document.getElementById('timestamp-display');
                    if (el) el.textContent = '📌 ' + ts + ' IST';
                    // fake IP for display
                    const ipEl = document.getElementById('ip-display');
                    if (ipEl && ipEl.textContent === 'ðŸŒ Recording IP...') ipEl.textContent = 'ðŸŒ IP: 103.xx.xx.xx (recorded)';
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
                        prompt.textContent = '↓ You have read the complete document';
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

                let currentStaffId = {{ isset($staffOnboarding) ? $staffOnboarding->id : 'null' }};

                async function nextPage(from) {
                    // Prevent re-entrancy of click handler
                    if (window.__nextPageLock) return;
                    window.__nextPageLock = true;

                    try {

                        // Page 1: Mobile Verification — gated by otpVerified (continue button stays disabled until then)
                        // Page 2: Employment Details
                        //
                        if (from === 1 && !otpVerified) return;

                        // Page 3: Employment Details
                        //
                        if (from === 2 && !validateRequired(['doj', 'position', 'emptype', 'dept'])) return;
                        if (from === 2) {
                            saveStep2(currentStaffId);
                        }
                        // Page 4: Personal Information
                        //
                        if (from === 3 && !validateRequired(['fullname', 'dob', 'gender'])) return;
                        if (from === 3) {
                            saveStep3(currentStaffId);
                        }
                        // Page 5: Address Details
                        if (from === 4 && !validateRequired(['curraddr', 'currcity', 'email'])) return;
                        if (from === 4) saveStep4(currentStaffId);

                        if (from === 5) saveStep5(currentStaffId);

                        if (from === 6) saveStep6(currentStaffId);

                        // Page 7: Government Identifiers
                        if (from === 7 && !validateRequired(['aadhaar', 'pan'])) return;
                        if (from === 7) saveStep7(currentStaffId);

                        // Page 8: Bank Details
                        if (from === 8 && !validateRequired(['bankname', 'account_holder_name', 'accountno', 'ifsc'])) return;
                        if (from === 8) saveStep8(currentStaffId);

                        // Page 9: Nominee & Emergency Contact — final joining-form page
                        if (from === 9) {
                            if (!validateRequired(['emerphone'])) return;

                            saveStep9(currentStaffId);
                        }


                        if (from === 10 && !document.getElementById('tnc-agree').checked) return;
                        if (from === 10) saveStep10(currentStaffId);

                        if (from === 11 && !document.getElementById('nda-agree').checked) return;
                        if (from === 11) saveStep11(currentStaffId);

                        if (from === 12 && !document.getElementById('rulebook-agree').checked) return;
                        if (from === 12) saveStep12(currentStaffId);

                        if (from === 13 && !document.getElementById('travel-agree').checked) return;
                        if (from === 13) saveStep13(currentStaffId);
                        
                        if (from === 15) buildSummary(currentStaffId);


                        showPage(from + 1);
                    } finally {
                        // Release lock after navigation or early return
                        window.__nextPageLock = false;
                    }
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
                        box.style.borderColor = '#F5C400';
                        box.style.borderLeftColor = '#C49A00';
                        box.style.background = '#FFFBEB';
                        box.querySelector('.section-ack-title').style.color = 'var(--black)';
                    }
                }

                // UPDATE JOINING DECLARATION NAME
                function updateJoiningDeclName() {
                    const name = document.getElementById('fullname')?.value || '[Employee Name]';
                    const el = document.getElementById('joining-decl-name');
                    if (el) el.textContent = name || '[Employee Name]';
                }


                const STEP_NAMES = [
                    'Mobile Verification', 'Employment Details', 'Personal Information', 'Address Details',
                    'Educational Background', 'Employment History', 'Government Identifiers', 'Bank Details',
                    'Nominee & Emergency Contact', 'Terms & Conditions', 'NDA', 'Rule Book', 'Travel Policy',
                    'Documents', 'Sign & Submit'
                ];
                const TOTAL_STEPS = STEP_NAMES.length;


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
                        setValue('account_holder_name', data.account_holder || '');
                        setValue('bankname', data.bank_name || '');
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
                        // let educationData = data.education_details || [];
                        // if (typeof educationData === 'string') {
                        //     try {
                        //         educationData = JSON.parse(educationData);
                        //     } catch (e) {
                        //         console.warn('Failed to parse education_details:', e);
                        //         educationData = [];
                        //     }
                        // }
                        //applyEducationRows(educationData);

                        // Update joining declaration name display
                        //updateJoiningDeclName();

                        // If onboarding is completed, lock the form
                        // if (data.onboarding_completed_at || data.status === 'completed') {
                        //     lockFormForCompleted();
                        // }

                        console.log('Form data loaded successfully');
                    } catch (error) {
                        console.error('Unable to load onboarding data', error);
                    }
                }

                function applyEducationRows(education) {

                    if (!Array.isArray(education) || education.length === 0) return;

                    const rows = document.getElementById('edu-table').rows;

                    education.forEach((item, index) => {

                        if (index >= rows.length) return;

                        const inputs = rows[index].querySelectorAll('input');

                        inputs[0].value = item.degree ?? '';
                        inputs[1].value = item.institute ?? '';
                        inputs[2].value = item.year ?? '';
                        inputs[3].value = item.grade ?? '';
                        inputs[4].value = item.city ?? '';
                    });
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
                    if (n >= 1 && n <= TOTAL_STEPS) {
                        const fill = document.getElementById('step-fill');
                        const text = document.getElementById('step-text');
                        if (fill) fill.style.width = ((n / TOTAL_STEPS) * 100) + '%';
                        if (text) text.innerHTML = 'Step ' + n + ' of ' + TOTAL_STEPS + ' · <span>' + STEP_NAMES[n - 1] +
                            '</span>';
                    }
                    currentPage = n;
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    if (n === 15) {
                        buildSummary(currentStaffId);
                        setTimeout(() => {
                            if (sigCanvas) sigCanvas.width = sigCanvas.offsetWidth || 700;
                            initCanvas();
                        }, 100);
                    }
                }

                // VALIDATION — reused across each small step
                function validateRequired(ids) {
                    let ok = true;
                    let firstBad = null;
                    ids.forEach(id => {
                        const el = document.getElementById(id);
                        if (!el) return;
                        if (!el.value.trim()) {
                            el.classList.add('error');
                            if (!firstBad) firstBad = el;
                            ok = false;
                        } else {
                            el.classList.remove('error');
                        }
                    });
                    if (!ok) {
                        if (firstBad) firstBad.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        alert('Please fill all required fields (highlighted in red).');
                    }
                    return ok;
                }


                async function saveJoiningDynamic() {
                    //const payload = payloadFromJoiningForm();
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
                // DOCUMENT UPLOAD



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
                        'upload-police': 'police_verification',
                        'sig-hint': 'signture'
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
                        showPage(14);
                        //setUploadedState(boxId, statusId, file.name);
                    } catch (error) {
                        showAlert('Document upload failed. Please check your connection and try again.', 'danger');
                        input.value = '';
                    }
                }

                // SUMMARY
                async function buildSummary(staffId) {
                    let fullName = document.getElementById('fullname')?.value || '—';
                    let position = document.getElementById('position')?.value || '—';
                    let department = document.getElementById('dept')?.value || '—';
                    let doj = document.getElementById('doj')?.value || '—';
                    let eType = document.getElementById('emptype')?.value || '—';
                    let phone = document.getElementById('phone')?.value || '—';
                    let email = document.getElementById('email')?.value || '—';
                    let bankName = document.getElementById('bankname')?.value || '—';

                    if (staffId) {

                        const formData = new FormData();
                        formData.append('staff_id', staffId);


                        const response = await fetch(API_ENDPOINTS.getStaff, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const json = await response.json();

                        if (response.ok && json.success) {

                            fullName = json.staff.full_name || fullName;
                            position = json.staff.position || position;
                            department = json.staff.department || department;
                            doj = json.staff.date_of_joining || doj;
                            eType = json.staff.employee_type || eType;
                            phone = json.staff.phone || phone;
                            email = json.staff.email || email;
                            bankName = json.staff.bank_name || bankName;
                        }
                    }

                    const fields = [
                        ['Employee', fullName],
                        ['Position', position],
                        ['Department', department],
                        ['Date of Joining', formatDate(doj)],
                        ['Employment Type', eType],
                        ['Contact', phone],
                        ['Email', email],
                        ['Bank', bankName],
                    ];

                    const box = document.getElementById('summary-box');

                    box.innerHTML = fields.map(([k, val]) => `
                <div style="background:var(--light-gray);border-radius:8px;padding:10px 14px;">
                    <div style="font-size:10px;font-weight:700;color:var(--gray);text-transform:uppercase;margin-bottom:3px;">
                        ${k}
                    </div>
                    <div style="font-size:13.5px;font-weight:600;color:var(--dark);">
                        ${val}
                    </div>
                </div>
            `).join('');
                }

                function formatDate(dateString) {
                    if (!dateString) return '—';

                    const [year, month, day] = dateString.substring(0, 10).split('-');
                    return `${day}-${month}-${year}`;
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

                function formatDate(dateString) {
                    if (!dateString) {
                        return '';
                    }

                    const date = new Date(dateString);

                    if (isNaN(date.getTime())) {
                        return '';
                    }

                    return date.toISOString().split('T')[0];
                }

                function setEmployeeDetails(data) {

                    setValue('fullname', data.full_name || '');
                    setValue('email', data.email || '');

                    setValue('phone', data.phone || '');

                    setValue('dob', formatDate(data.date_of_birth));

                    setValue('gender', data.gender || '');

                    setValue('bloodgroup', data.blood_group || '');
                    setValue('category', data.category || '');

                    // Employment Details
                    setValue('dept', data.department_id || '');
                    setValue('empid', data.employee_code || '');
                    setValue('emptype', data.employment_type || '');
                    setValue('manager', data.reporting_manager || '');
                    setValue('doj', formatDate(data.date_of_joining));
                    setValue('position', data.position || '');
                    // autoFillReportingManager();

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
                    console.log(data.aadhaar_number);
                    setValue('aadhaar', data.aadhaar_number || '');

                    console.log(data.pan_number);
                    setValue('pan', data.pan_number || '');

                    // Bank Details
                    setValue('account_holder_name', data.account_holder || '');
                    setValue('bankname', data.bank_name || '');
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

                    // // Joining form declaration checkbox
                    const joiningDeclare = document.getElementById('joining-form-declare');
                    if (joiningDeclare) joiningDeclare.checked = normalizeBoolean(data.joining_form_declared);

                    // // Section acknowledgment checkboxes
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
                    // if (json.documents && json.documents.length > 0) {
                    //     json.documents.forEach(doc => {
                    //         console.log('Loading document:', doc.type, doc.file_path);
                    //         if (doc.type === 'aadhaar_document' && doc.file_path) {
                    //             setUploadedState('upload-id', 'id-status', doc.file_path);
                    //         }
                    //         if (doc.type === 'pan_document' && doc.file_path) {
                    //             setUploadedState('upload-pan', 'pan-status', doc.file_path);
                    //         }
                    //     });
                    // }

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
                    //updateJoiningDeclName();

                    // If onboarding is completed, lock the form
                    // if (data.onboarding_completed_at || data.status === 'completed') {
                    //     lockFormForCompleted();
                    // }
                    console.log('comple');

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

                function setValue(id, value) {
                    const el = document.getElementById(id);
                    if (!el || value === null || value === undefined) return;
                    el.value = value;
                }

                function getValue(id) {
                    const el = document.getElementById(id);
                    return el ? el.value.trim() : '';
                }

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

                // ======= OTP =======
                let otpVerified = false;

                async function sendOTP() {
                    const mob = document.getElementById('otp-mobile').value.trim();
                    if (mob.length !== 10) {
                        showAlert('Please enter a valid 10-digit mobile number.', 'warning');
                        return;
                    }

                    const sendBtn = document.getElementById('send-otp-btn');
                    const originalText = sendBtn ? sendBtn.textContent : 'Send OTP';
                    if (sendBtn) {
                        sendBtn.disabled = true;
                        sendBtn.textContent = 'Sending...';
                    }

                    try {
                        const formData = new FormData();
                        formData.append('mobile_number', mob);
                        const slug = window.location.pathname.split('/').filter(Boolean).pop();
                        if (slug) {
                            formData.append('tenant_name', slug);
                        }

                        const response = await fetch("{{ route('staff-onboarding.otp.send') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const json = await response.json();
                        // Successful OTP send
                        if (json.success) {
                            // If the backend indicates the OTP is already verified, skip to next step
                            // if (json.status === 'verified') {

                            //     staffOnboardingId = json.employee.id;
                            //     staffId = json.employee.id;

                            //     currentStaffId = json.employee.id;

                            //     setEmployeeDetails(json.employee);
                            //     otpVerified = true;

                            //     const empId = document.getElementById('empid');
                            //     if (empId) {
                            //         empId.value = json.employee.employee_code;
                            //     }
                            //     $currentStep = json.employee.current_step + 1;
                            //     // if (json.employee.current_step == 15) {
                            //     //     $currentStep = 16;
                            //     // }
                            //     showPage($currentStep);
                            //     return;

                            // } else {

                                document.getElementById('otp-mobile-display').textContent = mob;
                                document.getElementById('verified-number').textContent = mob;
                                const hint = document.getElementById('otp-demo-hint');
                                //if (hint) hint.textContent = '🔔 OTP sent successfully to your mobile number.';
                                document.getElementById('otp-input-section').style.display = 'block';
                                if (sendBtn) {
                                    sendBtn.textContent = '✓ OTP Sent';
                                    sendBtn.disabled = true;
                                }
                                document.getElementById('resend-btn').style.display = 'inline-flex';
                                document.getElementById('otp-input').focus();
                                return;
                            //}
                        } else {
                            // Error handling
                            showAlert(json.message || 'Unable to send OTP. Please try again.', 'danger');
                            if (sendBtn) {
                                sendBtn.disabled = false;
                                sendBtn.textContent = originalText;
                            }
                        }
                    } catch (error) {
                        console.error('OTP Error:', error);
                        showAlert('Unable to send OTP right now. Please try again.', 'danger');
                        if (sendBtn) {
                            sendBtn.disabled = false;
                            sendBtn.textContent = originalText;
                        }
                        return;
                    }


                }

                async function resendOTP() {
                    const resendBtn = document.getElementById('resend-btn');
                    const originalText = resendBtn ? resendBtn.textContent : 'Resend';
                    if (resendBtn) {
                        resendBtn.disabled = true;
                        resendBtn.textContent = 'Resending...';
                    }

                    document.getElementById('otp-input').value = '';
                    document.getElementById('otp-error').style.display = 'none';
                    await sendOTP();

                    if (resendBtn) {
                        resendBtn.disabled = false;
                        resendBtn.textContent = originalText;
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
                    const originalText = verifyBtn ? verifyBtn.textContent : 'Verify ✓';
                    if (verifyBtn) {
                        verifyBtn.disabled = true;
                        verifyBtn.textContent = 'Verifying...';
                    }

                    try {
                        const formData = new FormData();
                        formData.append('mobile', document.getElementById('otp-mobile').value.trim());
                        formData.append('otp', otp);
                        const slug = window.location.pathname.split('/').filter(Boolean).pop();
                        if (slug) {
                            formData.append('tenant_name', slug);
                        }

                        const response = await fetch("{{ route('staff-onboarding.otp.verify') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const json = await response.json();
                        if (!response.ok || !json.success) {
                            throw new Error(json.message || 'Invalid OTP. Please try again.');
                        }
                        otpVerified = true;
                        // If backend indicates OTP already verified, skip OTP step
                        if (json.staff_id) {
                            currentStaffId = json.staff_id;
                            staffOnboardingId = json.staff_id;
                            if (typeof staffId !== 'undefined') staffId = json.staff_id;
                        } else if (json.employee && json.employee.id) {
                            currentStaffId = json.employee.id;
                            if (typeof staffId !== 'undefined') staffId = json.employee.id;
                        }
                        setEmployeeDetails(json.employee);
                                             
                        // Auto‑fill Employee ID after successful OTP verification
                        if (json.employee_code) {
                            const empEl = document.getElementById('empid');
                            if (empEl) empEl.value = json.employee_code;
                        }

                        document.getElementById('otp-input-section').style.display = 'none';
                        document.querySelector('.otp-box > div:first-child').style.display = 'none';
                        const badge = document.getElementById('otp-verified-badge');
                        if (badge) badge.style.display = 'flex';
                        const copyEl = document.getElementById('verified-number-copy');
                        if (copyEl) copyEl.textContent = document.getElementById('verified-number').textContent;
                        const continueBtn = document.getElementById('otp-continue-btn');
                        if (continueBtn) continueBtn.disabled = false;
                        toggleSubmit();
                        setTimeout(() => {
                            nextPage(json.current_step);
                        }, 900);
                    } catch (error) {
                        document.getElementById('otp-error').textContent = error.message ||
                            'Unable to verify OTP. Please try again.';
                        document.getElementById('otp-error').style.display = 'block';
                        document.getElementById('otp-input').value = '';
                        if (verifyBtn) {
                            verifyBtn.disabled = true;
                            verifyBtn.textContent = originalText;
                        }
                    }
                }

                // save step detail
                async function saveStep(formData, routeUrl, step) {
                    try {
                        const response = await fetch(routeUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const json = await response.json();

                        if (!response.ok || !json.success) {
                            console.error(`Step ${step} Save Error:`, json);
                            
                            if (json.message) {
                                alert(json.message);
                            }
                            if(step == 3){
                                document.getElementById('phone').value = json.phone;
                            }

                            return false;
                        }

                        console.log(`Step ${step} saved successfully.`);
                        return true;

                    } catch (error) {
                        console.error(`Save Step ${step} Failed:`, error);
                        alert(`Unable to save Step ${step}.`);
                        return false;
                    }
                }

                // staff detail
                async function saveStep2(currentStaffId) {

                    const formData = new FormData();
                    formData.append('staff_id', currentStaffId);
                    formData.append('date_of_joining', document.getElementById('doj').value);
                    formData.append('position', document.getElementById('position').value);
                    formData.append('emptype', document.getElementById('emptype').value);
                    formData.append('dept', document.getElementById('dept').value);
                    formData.append('manager', document.getElementById('manager').value);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step2') }}",
                        2
                    );
                }

                // Personal detail
                async function saveStep3(currentStaffId) {
                    const formData = new FormData();
                    formData.append('staff_id', currentStaffId);
                    formData.append('fullname', document.getElementById('fullname').value);
                    formData.append('dob', document.getElementById('dob').value);
                    formData.append('gender', document.getElementById('gender').value);
                    formData.append('category', document.getElementById('category').value);
                    formData.append('bloodgroup', document.getElementById('bloodgroup').value);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step3') }}",
                        3
                    );
                }

                // Address Detail
                async function saveStep4(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);
                    formData.append('curraddr', getValue('curraddr'));
                    formData.append('currcity', getValue('currcity'));
                    formData.append('currstate', getValue('currstate'));
                    formData.append('currzip', getValue('currzip'));
                    formData.append('currcountry', getValue('currcountry'));

                    formData.append('permaddr', getValue('permaddr'));
                    formData.append('permcity', getValue('permcity'));
                    formData.append('permstate', getValue('permstate'));
                    formData.append('permzip', getValue('permzip'));
                    formData.append('permcountry', getValue('permcountry'));

                    formData.append('email', getValue('email'));

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step4') }}",
                        4
                    );
                }

                // education detail
                async function saveStep5(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);
                    formData.append('education_details', JSON.stringify(collectEducationRows()));
                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step5') }}",
                        5
                    );
                }

                // last employeement detail
                async function saveStep6(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);
                    const fresher = document.getElementById('is-fresher');
                    formData.append('is_fresher', fresher.checked ? 1 : 0);


                    if (fresher.checked === false) {
                        formData.append('last_employer', getValue('lastemployer'));
                        formData.append('last_job_title', getValue('jobtitle'));
                        formData.append('previous_employer_address', getValue('empaddr'));
                        formData.append('previous_employment_start_date', getValue('empstart'));
                        formData.append('previous_employment_end_date', getValue('empend'));
                        formData.append('previous_responsibilities', getValue('responsibilities'));
                        formData.append('reason_for_leaving', getValue('reasonleaving'));
                    }

                    const employmentAck = document.querySelector('input.section-checkbox[data-section="employment"]');
                    let ehack = 1;

                    if (employmentAck.checked === false) {
                        ehack = 0;
                    }

                    formData.append('employment_history_ack', ehack);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step6') }}",
                        6
                    );
                }

                // government id detail
                async function saveStep7(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);
                    formData.append('aadhaar', getValue('aadhaar'));
                    formData.append('pan', getValue('pan'));

                    const govidAck = document.querySelector('input.section-checkbox[data-section="govid"]');
                    let ehack = 1;

                    if (govidAck.checked === false) {
                        ehack = 0;
                    }

                    formData.append('government_id_ack', ehack);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step7') }}",
                        7
                    );
                }

                // Bank Account detail
                async function saveStep8(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);

                    formData.append('account_holder_name', getValue('account_holder_name'));
                    formData.append('bank_name', getValue('bankname'));
                    formData.append('account_number', getValue('accountno'));
                    formData.append('ifsc_code', getValue('ifsc'));

                    const bankAck = document.querySelector('input.section-checkbox[data-section="bank"]');
                    let ehack = 1;

                    if (bankAck.checked === false) {
                        ehack = 0;
                    }

                    formData.append('bank_details_ack', ehack);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step8') }}",
                        8
                    );
                }

                // Nominee detail
                async function saveStep9(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);

                    formData.append('nominee_name', getValue('nomname'));
                    formData.append('nominee_relation', getValue('nomrelation'));
                    formData.append('emergency_name', getValue('emername'));
                    formData.append('emergency_phone', getValue('emerphone'));
                    formData.append('emergency_relation', getValue('emerrelation'));

                    const nomineeAck = document.querySelector('input.section-checkbox[data-section="nominee"]');
                    let ehack = 1;
                    if (nomineeAck.checked === false) {
                        ehack = 0;
                    }
                    formData.append('nominee_emergency_ack', ehack);

                    const joinAck = document.getElementById('joining-form-declare');
                    let joinCheck = 1;

                    if (joinAck.checked === false) {
                        joinCheck = 0;
                    }
                    formData.append('joining_form_declared', joinCheck);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step9') }}",
                        9
                    );
                }

                //tnc-agreement signed
                async function saveStep10(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);


                    const tncCheckbox = document.getElementById('tnc-agree');
                    formData.append('tnc_agree', tncCheckbox.checked ? 1 : 0);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step10') }}",
                        10
                    );
                }

                // nda agreement signed
                async function saveStep11(currentStaffId) {

                    const formData = new FormData();

                    formData.append('staff_id', currentStaffId);


                    const ndaCheckbox = document.getElementById('nda-agree');
                    formData.append('nda_agree', ndaCheckbox.checked ? 1 : 0);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step11') }}",
                        11
                    );
                }

                //rulebook-agreement signed
                async function saveStep12(currentStaffId) {

                    const formData = new FormData();
                    formData.append('staff_id', currentStaffId);

                    const ruleCheckbox = document.getElementById('rulebook-agree');
                    formData.append('rule_book_signed', ruleCheckbox.checked ? 1 : 0);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step12') }}",
                        12
                    );
                }

                //travel-agreement sign
                async function saveStep13(currentStaffId) {

                    const formData = new FormData();
                    formData.append('staff_id', currentStaffId);

                    const travelCheckbox = document.getElementById('travel-agree');
                    formData.append('travel_policy_signed', travelCheckbox.checked ? 1 : 0);

                    return await saveStep(
                        formData,
                        "{{ route('staff-onboarding.save.step13') }}",
                        13
                    );
                }

                async function completeOnboardingInDatabase() {
                    if (!staffId) {
                        showAlert('Please complete and save the joining form first.', 'warning');
                        return false;
                    }

                    const formData = new FormData();
                    formData.append('staff_id', staffId);

                    const slug = window.location.pathname.split('/').filter(Boolean).pop();
                    if (slug) {
                        formData.append('tenant_name', slug);
                    }

                    // Attach drawn signature as base64 image
                    if (sigCanvas && sigHasSig) {
                        const signatureDataUrl = sigCanvas.toDataURL('image/png');
                        formData.append('signature_image', signatureDataUrl);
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

                // ======= PHOTO CAPTURE =======
                function handlePhotoCapture(input) {
                    const file = input.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = e => {
                        document.getElementById('photo-preview-img').src = e.target.result;
                        document.getElementById('photo-preview-img').style.display = 'block';
                        document.getElementById('photo-placeholder').style.display = 'none';
                        document.getElementById('photo-status').textContent = '↓ Photo captured';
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

                    const completed = await completeOnboardingInDatabase();
                    if (!completed) {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalSubmitText;
                        }
                        return;
                    }

                    showPage(16);

                    // const refEl = document.getElementById('ref-number');
                    // const submitTimeEl = document.getElementById('submit-time');
                    
                    // if (refEl) refEl.textContent = ref;
                    // if (submitTimeEl) submitTimeEl.textContent = submissionTime;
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
                        alert('Enter a valid 10-digit mobile number.');
                        return;
                    }
                    document.getElementById('saved-mobile-display').textContent = mob;
                    document.getElementById('login-saved-msg').style.display = 'block';
                    document.getElementById('login-mobile').disabled = true;
                    document.querySelector('#mobile-login-form button').disabled = true;
                }

                // ======= PRINT DOCUMENT BUILDER =======
                function fv(id) {
                    return document.getElementById(id)?.value || '—';
                }

                let printData = {};

                function pv(key) {
                    return printData[key] ?? '—';
                }


                async function buildPrintDocument(ref) {

                    printData = {};
                    const printRefEl = document.getElementById('print-ref');
                    const printTsEl = document.getElementById('print-ts');
                    const printBodyEl = document.getElementById('print-body');

                    const formFields = ['fullname', 'doj', 'position', 'dept', 'emptype', 'empid', 'manager', 'dob', 'gender',
                        'bloodgroup', 'category', 'curraddr', 'currcity', 'currstate', 'currzip', 'phone', 'email',
                        'permaddr',
                        'permcity', 'permstate', 'permzip', 'lastemployer', 'jobtitle', 'empstart', 'empend', 'aadhaar',
                        'pan',
                        'account_holder_name', 'bankname', 'accountno', 'ifsc', 'nomname', 'nomrelation', 'emername', 'emerphone',
                        'emerrelation'
                    ];

                    if (printRefEl) printRefEl.textContent = 'Ref: ' + ref;
                    if (printTsEl) printTsEl.textContent = 'Submitted: ' + submissionTime;
                    if (staffId) {

                        const formData = new FormData();
                        formData.append('staff_id', staffId);

                        const response = await fetch(API_ENDPOINTS.getStaff, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const json = await response.json();

                        if (response.ok && json.success) {
                            printData['fullname'] = json.staff.full_name || '-';
                            printData['position'] = json.staff.position || '-';
                            printData['department'] = json.staff.department || '-';
                            printData['doj'] = json.staff.date_of_joining || '-';
                            printData['eType'] = json.staff.employee_type || '-';

                            printData['empid'] = json.staff.employee_code || '-';
                            printData['manager'] = json.staff.reporting_manager || '-';
                            printData['dob'] = json.staff.date_of_birth || '-';
                            printData['gender'] = json.staff.gender || '-';
                            printData['bloodgroup'] = json.staff.blood_group || '-';
                            printData['category'] = json.staff.category || '-';

                            printData['curraddr'] = json.staff.current_address || '-';
                            printData['currcity'] = json.staff.current_city || '-';
                            printData['currstate'] = json.staff.current_state || '-';
                            printData['currzip'] = json.staff.current_zip || '-';

                            printData['phone'] = json.staff.phone || phone;
                            printData['email'] = json.staff.email || email;

                            printData['permaddr'] = json.staff.permanent_address || '-';
                            printData['permcity'] = json.staff.permanent_city || '-';
                            printData['permstate'] = json.staff.permanent_state || '-';
                            printData['permzip'] = json.staff.permanent_zip || '-';

                            printData['lastemployer'] = json.staff.bank_name || '-';
                            printData['jobtitle'] = json.staff.bank_name || '-';
                            printData['empstart'] = json.staff.bank_name || '-';
                            printData['empend'] = json.staff.bank_name || '-';

                            printData['aadhaar'] = json.staff.aadhaar_number || '-';
                            printData['pan'] = json.staff.pan_number || '-';

                            printData['account_holder_name'] = json.staff.bank_name || '-';
                            printData['bankname'] = json.staff.account_holder || '-';
                            printData['accountno'] = json.staff.account_number || '-';
                            printData['ifsc'] = json.staff.ifsc_code || '-';

                            printData['nomname'] = json.staff.nominee_name || '-';
                            printData['nomrelation'] = json.staff.nominee_relation || '-';
                            printData['emername'] = json.staff.emergency_name || '-';
                            printData['emerphone'] = json.staff.emergency_phone || '-';
                            printData['emerrelation'] = json.staff.emergency_relation || '-';
                        }
                    }

                    //console.log('Print Data Captured:', printData);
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
                            <div class="print-field"><div class="print-field-label">Full Name</div><div class="print-field-value">${pv('fullname')}</div></div>
                            <div class="print-field"><div class="print-field-label">Date of Joining</div><div class="print-field-value">${formatDate(pv('doj'))}</div></div>
                            <div class="print-field"><div class="print-field-label">Position</div><div class="print-field-value">${pv('position')}</div></div>
                            <div class="print-field"><div class="print-field-label">Dept</div><div class="print-field-value">${pv('department')}</div></div>
                        </div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">Employment Type</div><div class="print-field-value">${pv('emptype')}</div></div>
                            <div class="print-field"><div class="print-field-label">Employee ID</div><div class="print-field-value">${pv('empid')}</div></div>
                            <div class="print-field"><div class="print-field-label">Reporting Manager</div><div class="print-field-value">${pv('manager')}</div></div>
                        </div>
                        </div>
                        <div class="print-section">
                        <div class="print-section-title">Personal Information</div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">DOB</div><div class="print-field-value">${formatDate(pv('dob'))}</div></div>
                            <div class="print-field"><div class="print-field-label">Gender</div><div class="print-field-value">${pv('gender')}</div></div>
                            <div class="print-field"><div class="print-field-label">Blood Group</div><div class="print-field-value">${pv('bloodgroup')}</div></div>
                            <div class="print-field"><div class="print-field-label">Category</div><div class="print-field-value">${pv('category')}</div></div>
                        </div>
                        <div class="print-row">
                            <div class="print-field" style="flex:2"><div class="print-field-label">Current Address</div><div class="print-field-value">${pv('curraddr')}, ${pv('currcity')}, ${pv('currstate')} – ${pv('currzip')}</div></div>
                            <div class="print-field"><div class="print-field-label">Phone</div><div class="print-field-value">${pv('phone')}</div></div>
                            <div class="print-field"><div class="print-field-label">Email</div><div class="print-field-value">${pv('email')}</div></div>
                        </div>
                        <div class="print-row">
                            <div class="print-field" style="flex:2"><div class="print-field-label">Permanent Address</div><div class="print-field-value">${pv('permaddr')}, ${pv('permcity')}, ${pv('permstate')} – ${pv('permzip')}</div></div>
                        </div>
                        </div>
                        <div class="print-section">
                        <div class="print-section-title">Government Identifiers & Bank Details</div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">Aadhaar (masked)</div><div class="print-field-value">XXXX XXXX ${String(pv('accountno')).slice(-4)}</div></div>
                            <div class="print-field"><div class="print-field-label">PAN</div><div class="print-field-value">${String(pv('pan')).slice(-4)}</div></div>
                            <div class="print-field"><div class="print-field-label">Bank</div><div class="print-field-value">${pv('bankname')}</div></div>
                            <div class="print-field"><div class="print-field-label">IFSC</div><div class="print-field-value">${pv('ifsc')}</div></div>
                        </div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">A/c Holder</div><div class="print-field-value">${pv('account_holder_name')}</div></div>
                            <div class="print-field"><div class="print-field-label">A/c No. (masked)</div><div class="print-field-value">XXXX XXXX ${pv('accountno').slice(-4)}</div></div>
                        </div>
                        </div>
                        <div class="print-section">
                        <div class="print-section-title">Employment History</div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">Last Employer</div><div class="print-field-value">${pv('lastemployer')}</div></div>
                            <div class="print-field"><div class="print-field-label">Job Title</div><div class="print-field-value">${pv('jobtitle')}</div></div>
                            <div class="print-field"><div class="print-field-label">Period</div><div class="print-field-value">${formatDate(pv('empstart'))} → ${formatDate(pv('empend'))}</div></div>
                        </div>
                        </div>
                        <div class="print-section">
                        <div class="print-section-title">Nominee & Emergency Contact</div>
                        <div class="print-row">
                            <div class="print-field"><div class="print-field-label">Nominee</div><div class="print-field-value">${pv('nomname')} (${pv('nomrelation')})</div></div>
                            <div class="print-field"><div class="print-field-label">Emergency Contact</div><div class="print-field-value">${pv('emername')} — ${pv('emerphone')} (${pv('emerrelation')})</div></div>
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

                    console.log(htmlContent);
                    printBodyEl.innerHTML = '';
                    printBodyEl.innerHTML = htmlContent;
                    console.log('Print body content set successfully');
                }

                async function printEmployeeCopy() {
                    try {
                        const response = await fetch(API_ENDPOINTS.generatePdf, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/pdf, application/json'
                            },
                            body: JSON.stringify({
                                staff_id: staffId
                            })
                        });

                        if (response.headers.get('content-type')?.includes('application/json')) {
                            const json = await response.json();
                            if (json.success === false) {
                                alert(json.message || 'Failed to generate PDF');
                            } else if (json.pdf_url) {
                                window.open(json.pdf_url, '_blank');
                            }
                            return;
                        }

                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }

                        const blob = await response.blob();
                        const url = window.URL.createObjectURL(blob);
                        window.open(url, '_blank');

                        // Optional: revoke the URL after a delay to free memory, 
                        // since window.open might take a moment to load it.
                        setTimeout(() => window.URL.revokeObjectURL(url), 10000);
                    } catch (error) {
                        console.error('Error generating PDF:', error);
                        alert('Error generating PDF. Please try again.');
                    }
                }

                function printAdminCopy() {
                    window.print();
                }


                document.addEventListener('DOMContentLoaded', () => {
                    const deptEl = document.getElementById('dept');
                    const positionEl = document.getElementById('position');
                    if (!deptEl) {
                        console.warn('Department select element not found.');
                        return;
                    }
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                    deptEl.addEventListener('change', function() {
                        const department = this.value.trim();

                        const departmentHead = this.options[this.selectedIndex].getAttribute('dept-head');
                        console.log(departmentHead);
                        document.getElementById('manager').value = departmentHead;
                        // document.getElementById('manager').value = departmentHead;
                        const tenantId = "{{ $tenant->id }}";

                        // Reset position dropdown while loading
                        positionEl.innerHTML = '<option value="">Loading...</option>';

                        if (!department) {
                            positionEl.innerHTML = '<option value="">Select Position</option>';
                            return;
                        }
                        const url = "{{ url('staff-onboarding/get-roles') }}/" + encodeURIComponent(department) +
                            "?tenant_id=" + tenantId;

                        //const url = `staff/get-roles/${department}?tenant_id=${tenantId}`;
                        fetch(url, {
                                method: 'GET',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    Accept: 'application/json',
                                },
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error(`HTTP ${response.status}`);
                                }
                                return response.json();
                            })
                            .then(roles => {
                                if (!Array.isArray(roles)) {
                                    throw new Error('Invalid roles payload');
                                }
                                let options = '<option value="">Select Position</option>';
                                roles.forEach(role => {
                                    const name = role.name ?? '';
                                    options += `
                                    <option value="${name}" data-head-name="${name}">${name}</option>`;
                                });
                                positionEl.innerHTML = options;
                            })
                            .catch(error => {
                                console.error('Failed to load positions:', error);
                                positionEl.innerHTML = '<option value="">No Position Found</option>';
                            });
                    });
                });
            </script>
</body>

</html>
