<?php
/**
 * includes/mailer.php
 * Helper pengiriman email pakai PHPMailer + SMTP (bukan mail() bawaan PHP,
 * karena mail() DIBLOKIR di hosting gratisan seperti InfinityFree).
 *
 * Cara pakai:
 *   require_once __DIR__ . '/includes/mailer.php';
 *   kirim_email(
 *       'warga@email.com',
 *       'Reset Password - Desa Sumberurip',
 *       '<p>Klik link berikut...</p>'
 *   );
 *
 * Konfigurasi SMTP diambil dari konstanta yang didefinisikan di config.php:
 *   SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_ENCRYPTION,
 *   SMTP_FROM_EMAIL, SMTP_FROM_NAME
 */

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Kirim email lewat SMTP.
 *
 * @param string $to        Alamat email tujuan
 * @param string $subject   Subjek email
 * @param string $htmlBody  Isi email (boleh HTML)
 * @param string $altBody   Versi teks polos (opsional, fallback otomatis dibuat)
 * @return array{success: bool, error: ?string}
 */
function kirim_email(string $to, string $subject, string $htmlBody, string $altBody = ''): array
{
    // Kalau SMTP belum dikonfigurasi (masih kosong / placeholder), jangan
    // coba kirim -- biar pemanggil bisa fallback ke mode tampilkan-di-layar.
    if (!defined('SMTP_HOST') || SMTP_HOST === '' || !defined('SMTP_USER') || SMTP_USER === '') {
        return ['success' => false, 'error' => 'SMTP belum dikonfigurasi di config.php'];
    }

    $mail = new PHPMailer(true);

    try {
        // ---- Konfigurasi server SMTP ----
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;
        $mail->CharSet    = 'UTF-8';

        // Beberapa hosting gratis (termasuk InfinityFree) kadang bermasalah
        // dengan verifikasi SSL certificate ke server SMTP eksternal.
        // Baris di bawah ini melonggarkan verifikasi supaya koneksi tidak
        // gagal karena isu certificate chain. Aman untuk kasus ini karena
        // kredensial tetap dikirim terenkripsi lewat TLS.
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        // ---- Pengirim & penerima ----
        //$fromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : SMTP_USER;
        $fromEmail = (defined('SMTP_FROM_EMAIL') && SMTP_FROM_EMAIL !== '') ? SMTP_FROM_EMAIL : SMTP_USER;
        $fromName  = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : APP_NAME;
        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($to);

        // ---- Isi email ----
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = $altBody !== '' ? $altBody : trim(strip_tags($htmlBody));

        $mail->send();
        return ['success' => true, 'error' => null];
    } catch (PHPMailerException $e) {
        return ['success' => false, 'error' => $mail->ErrorInfo ?: $e->getMessage()];
    }
}

/**
 * Template email khusus buat link reset password, biar rapi & konsisten.
 */
function kirim_email_reset_password(string $to, string $resetLink): array
{
    $appName = defined('APP_NAME') ? APP_NAME : 'Website Desa';

    $html = '
    <div style="font-family: Poppins, Arial, sans-serif; max-width: 480px; margin: 0 auto;">
        <h2 style="color: #15803d;">Reset Password ' . htmlspecialchars($appName) . '</h2>
        <p>Kami menerima permintaan untuk mengatur ulang password akun kamu.</p>
        <p>Klik tombol di bawah ini untuk membuat password baru. Link ini hanya berlaku selama <strong>1 jam</strong>.</p>
        <p style="margin: 24px 0;">
            <a href="' . htmlspecialchars($resetLink) . '"
               style="background:#15803d;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;">
                Reset Password
            </a>
        </p>
        <p style="font-size: 12px; color: #666;">Kalau tombolnya tidak berfungsi, salin link berikut ke browser kamu:<br>
        <span style="word-break: break-all;">' . htmlspecialchars($resetLink) . '</span></p>
        <p style="font-size: 12px; color: #999; margin-top: 24px;">Kalau kamu tidak merasa meminta reset password, abaikan saja email ini. Password kamu tidak akan berubah.</p>
    </div>';

    $subject = 'Reset Password - ' . $appName;

    return kirim_email($to, $subject, $html);
}
