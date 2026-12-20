<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pengajuan Penawaran / Kontak Baru</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1e293b; padding: 24px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="background-color: #0C2340; padding: 20px 24px; color: #ffffff;">
            <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #D98218; font-weight: bold;">
                Notifikasi Website B2B
            </p>
            <h1 style="margin: 6px 0 0; font-size: 18px;">
                Permintaan Penawaran / Pesan Baru
            </h1>
        </div>

        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <p style="margin-top: 0;">Halo Tim <strong>CV Sentra Artha Sejati</strong>,</p>
            <p>Anda menerima pengajuan baru melalui formulir kontak website dengan rincian berikut:</p>

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 13px;">
                <tr>
                    <td style="padding: 8px 12px; background-color: #f1f5f9; font-weight: bold; width: 35%; border: 1px solid #e2e8f0;">Nama Pengirim</td>
                    <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{{ $inquiryData['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 12px; background-color: #f1f5f9; font-weight: bold; border: 1px solid #e2e8f0;">Perusahaan / Instansi</td>
                    <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{{ $inquiryData['company'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 12px; background-color: #f1f5f9; font-weight: bold; border: 1px solid #e2e8f0;">Email Balasan</td>
                    <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{{ $inquiryData['email'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 12px; background-color: #f1f5f9; font-weight: bold; border: 1px solid #e2e8f0;">Subjek</td>
                    <td style="padding: 8px 12px; border: 1px solid #e2e8f0;">{{ $inquiryData['subject'] }}</td>
                </tr>
            </table>

            <p style="font-weight: bold; margin-bottom: 6px; color: #0C2340;">Rincian Kebutuhan / Pesan:</p>
            <div style="padding: 14px; background-color: #f8fafc; border-left: 4px solid #D98218; border-radius: 4px; white-space: pre-line;">{{ $inquiryData['message'] }}</div>

            <p style="margin-top: 20px; font-size: 12px; color: #64748b;">
                Anda dapat langsung membalas email ini (<em>Reply</em>) untuk menghubungi pengirim.
            </p>
        </div>
    </div>
</body>
</html>