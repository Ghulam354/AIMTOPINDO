<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Email Kerja Sama</title>
</head>

<body style="margin:0;padding:0;background:#f2f2f2;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:30px;">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;font-family:Arial,sans-serif;">

                    <!-- HEADER -->
                    <tr>
                        <td style="padding:30px;text-align:center;">
                            <h2 style="margin:15px 0 5px;">AIMTOPINDO NUANSA KIMIA</h2>
                            <p style="margin:0;font-weight:bold;">PESAN BARU</p>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="background:#00A36A;padding:30px;color:#fff;">
                            <h3 style="margin-top:0;text-align:center;">ISI PESAN</h3>

                            <!-- NAMA -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:15px;">
                                <tr>
                                    <td style="background:#fff;color:#000;padding:12px;border-radius:10px;">
                                        <strong>Nama</strong><br>
                                        {{ $data['full_name'] }}
                                    </td>
                                </tr>
                            </table>

                            <!-- EMAIL -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:15px;">
                                <tr>
                                    <td style="background:#fff;color:#000;padding:12px;border-radius:10px;">
                                        <strong>Email</strong><br>
                                        <a href="mailto:{{ $data['email'] }}"
                                            style="color:#000;text-decoration:none;">
                                            {{ $data['email'] }}
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- NO HP (KLIK → WHATSAPP) -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                                <tr>
                                    <td style="padding:0;">
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $data['no_telp']) }}"
                                            style="display:block;background:#fff;color:#000;
                                                  padding:12px;border-radius:10px;
                                                  text-decoration:none;">
                                            <strong>No HP (Klik untuk WhatsApp)</strong><br>
                                            {{ $data['no_telp'] }}
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- PESAN -->
                            <div style="background:#fff;color:#000;padding:15px;border-radius:12px;">
                                <strong>Pesan</strong><br><br>
                                {{ $data['message'] }}
                            </div>

                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td style="padding:15px;text-align:center;font-size:12px;color:#777;">
                            © {{ date('Y') }} AIMTOPINDO NUANSA KIMIA
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>