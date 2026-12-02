<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk Warga</title>
    <style>
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 24px;
            color: #1e293b;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #0B2247 0%, #153460 100%);
            padding: 28px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 6px 0;
            font-weight: 800;
            letter-spacing: -0.025em;
        }
        .header p {
            font-size: 12px;
            margin: 0;
            color: #93c5fd;
        }
        .body {
            padding: 28px;
        }
        .intro {
            font-size: 13px;
            color: #475569;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .detail-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .detail-row:last-child {
            margin-bottom: 0;
        }
        .detail-label {
            width: 140px;
            font-weight: 700;
            color: #64748b;
        }
        .detail-val {
            flex: 1;
            color: #0f172a;
            font-weight: 600;
        }
        .message-box {
            background-color: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 16px 20px;
            border-radius: 0 12px 12px 0;
            margin-bottom: 24px;
        }
        .message-title {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: #0369a1;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }
        .message-content {
            font-size: 13px;
            color: #0f172a;
            line-height: 1.7;
            white-space: pre-line;
        }
        .footer {
            background-color: #f8fafc;
            padding: 18px 28px;
            border-top: 1px solid #e2e8f0;
            font-size: 11px;
            color: #64748b;
            line-height: 1.5;
            text-align: center;
        }
        .reply-hint {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
            font-size: 11px;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pemerintah Kecamatan Mallusetasi</h1>
            <p>Portal Resmi Pelayanan Publik & Aspirasi Warga</p>
        </div>
        <div class="body">
            <div class="intro">
                Yth. <strong>Administrator / Pimpinan Kantor Kecamatan Mallusetasi</strong>,<br>
                Berikut adalah permohonan informasi / aspirasi baru yang dikirimkan oleh warga melalui formulir kontak di halaman utama website:
            </div>

            <div class="detail-box">
                <div class="detail-row">
                    <div class="detail-label">Nama Pengirim:</div>
                    <div class="detail-val">{{ $contactMessage->name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email Pengirim:</div>
                    <div class="detail-val">
                        <a href="mailto:{{ $contactMessage->email }}" style="color: #2563eb; text-decoration: none;">{{ $contactMessage->email }}</a>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Topik Pesan:</div>
                    <div class="detail-val">{{ $contactMessage->topic }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Waktu Kirim:</div>
                    <div class="detail-val">{{ $contactMessage->created_at ? $contactMessage->created_at->setTimezone('Asia/Makassar')->translatedFormat('l, d F Y - H:i') : now()->translatedFormat('l, d F Y - H:i') }} WITA</div>
                </div>
            </div>

            <div class="message-box">
                <div class="message-title">Isi Pesan Warga:</div>
                <div class="message-content">{{ $contactMessage->message }}</div>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <p style="font-size: 11px; color: #64748b; margin: 0 0 8px 0;">
                    Anda dapat membalas pesan ini langsung dengan menekan tombol <strong>Reply</strong> pada aplikasi email Anda. Balasan akan langsung ditujukan ke <em>{{ $contactMessage->email }}</em>.
                </p>
                <a href="mailto:{{ $contactMessage->email }}?subject=Re:%20{{ urlencode($contactMessage->topic) }}" class="reply-hint">
                    Balas Pesan via Email
                </a>
            </div>
        </div>
        <div class="footer">
            Email notifikasi otomatis dari Portal Resmi Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.<br>
            Jl. Poros Makassar - Parepare, Palanro, Mallusetasi.
        </div>
    </div>
</body>
</html>

