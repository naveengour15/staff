<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Product Verification | {{ $serial->serial_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --accent: #3b82f6;
            --success: #10b981;
            --warning: #f5c400;
            --danger: #ef4444;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #334155;
            --muted: #94a3b8;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 480px;
            margin-top: 20px;
        }
        .card {
            background: var(--card);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .header {
            background: var(--primary);
            color: white;
            padding: 32px 24px;
            text-align: center;
            position: relative;
        }
        .verified-icon {
            width: 56px;
            height: 56px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        .verified-icon svg { width: 28px; height: 28px; fill: white; }
        .header h1 { font-size: 18px; font-weight: 600; margin-bottom: 4px; opacity: 0.9; }
        .header p { font-size: 13px; opacity: 0.7; }
        
        .serial-box {
            background: #f1f5f9;
            margin: -24px 24px 24px;
            padding: 16px;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
            text-align: center;
            position: relative;
        }
        .serial-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); font-weight: 600; margin-bottom: 8px; }
        .serial-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 1px;
        }
        .copy-btn {
            margin-top: 10px;
            background: white;
            border: 1px solid #cbd5e1;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .copy-btn:active { transform: scale(0.95); background: #f8fafc; }

        .content { padding: 0 24px 24px; }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .info-item {
            background: #f8fafc;
            padding: 14px;
            border-radius: 10px;
        }
        .info-item.full-width { grid-column: 1 / -1; }
        .info-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted); font-weight: 600; margin-bottom: 6px; }
        .info-value { font-size: 14px; font-weight: 600; color: var(--primary); word-break: break-word; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-in_stock { background: #d1fae5; color: #065f46; }
        .status-dispatched { background: #fef3c7; color: #92400e; }
        .status-installed { background: #dbeafe; color: #1e40af; }
        .status-in_service { background: #fee2e2; color: #991b1b; }

        .footer {
            background: #f8fafc;
            padding: 16px 24px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer-text { font-size: 12px; color: var(--muted); display: flex; align-items: center; justify-content: center; gap: 6px; }
        .footer-text svg { width: 14px; height: 14px; fill: var(--success); }

        @media (max-width: 480px) {
            .info-grid { grid-template-columns: 1fr; }
            body { padding: 16px; }
        }
    </style>
    <script>
        function copySerial() {
            const serial = document.querySelector('.serial-number').innerText;
            navigator.clipboard.writeText(serial).then(() => {
                const btn = document.querySelector('.copy-btn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '✓ Copied!';
                btn.style.borderColor = '#10b981';
                btn.style.color = '#10b981';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.borderColor = '#cbd5e1';
                    btn.style.color = '#334155';
                }, 2000);
            });
        }
    </script>
</head>
<body>

    <div class="container">
        <div class="card">
            <div class="header">
                <div class="verified-icon">
                    <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </div>
                <h1>Genuine Product Verified</h1>
                <p>This product is registered in our official database.</p>
            </div>
            
            <div class="serial-box">
                <div class="serial-label">Serial Number</div>
                <div class="serial-number">{{ $serial->serial_no }}</div>
                <button class="copy-btn" onclick="copySerial()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    Copy Number
                </button>
            </div>

            <div class="content">
                <div class="info-grid">
                    <div class="info-item full-width">
                        <div class="info-label">Product Name</div>
                        <div class="info-value">{{ $serial->product->product_name ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Product Code</div>
                        <div class="info-value">{{ $serial->product->serial_no ?? 'N/A' }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Model</div>
                        <div class="info-value">{{ $serial->product->model_name ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Category</div>
                        <div class="info-value">{{ $serial->product->category->name ?? 'N/A' }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Registered On</div>
                        <div class="info-value">{{ \Carbon\Carbon::parse($serial->created_at)->format('d M Y') }}</div>
                    </div>

                    @if($serial->dealer)
                    <div class="info-item full-width">
                        <div class="info-label">Authorized Dealer</div>
                        <div class="info-value">{{ $serial->dealer->service_center_name ?? 'N/A' }}</div>
                    </div>
                    @endif

                    <div class="info-item full-width">
                        <div class="info-label">Current Status</div>
                        <div class="info-value">
                            <span class="status-badge status-{{ $serial->status }}">
                                {{ str_replace('_', ' ', ucfirst($serial->status)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer">
                <div class="footer-text">
                    <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    100% Authentic Guarantee
                </div>
                <div style="font-size: 11px; color: #cbd5e1; margin-top: 6px;">
                    Scanned on {{ now()->format('d M Y, h:i A') }}
                </div>
            </div>
        </div>
    </div>

</body>
</html>