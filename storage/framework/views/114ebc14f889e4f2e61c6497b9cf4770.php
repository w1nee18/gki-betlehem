<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Email</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <h2 style="margin: 0 0 8px 0; font-size: 18px; color: #0f172a;">
            Verifikasi Email Akun Jemaat
        </h2>
        <p style="margin: 0 0 18px 0; font-size: 13px; color: #64748b;">
            GKI Betlehem RSUD DOK II Jayapura
        </p>

        <p style="font-size: 14px; line-height: 1.6; margin: 0 0 14px 0;">
            Shalom, <strong><?php echo e($nama); ?></strong>.
        </p>
        <p style="font-size: 14px; line-height: 1.6; margin: 0 0 20px 0;">
            Gunakan kode OTP berikut untuk memverifikasi alamat email pendaftaran akun jemaat Anda:
        </p>

        <div style="background: #fdf8f6; border: 1px solid #d6b899; border-radius: 10px; padding: 16px; text-align: center; margin-bottom: 20px;">
            <span style="font-size: 28px; font-weight: 700; letter-spacing: 6px; color: #8C643E; font-family: monospace;">
                <?php echo e($otpCode); ?>

            </span>
        </div>

        <p style="font-size: 13px; color: #475569; line-height: 1.5; margin: 0 0 12px 0;">
            Kode ini berlaku selama <strong><?php echo e($expiresInMinutes); ?> menit</strong>. Jangan bagikan kode ini kepada siapa pun.
        </p>
        <p style="font-size: 12px; color: #94a3b8; margin: 0;">
            Jika Anda tidak merasa melakukan pendaftaran akun, abaikan email ini.
        </p>
    </div>
</body>
</html>

<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/emails/otp-verification.blade.php ENDPATH**/ ?>