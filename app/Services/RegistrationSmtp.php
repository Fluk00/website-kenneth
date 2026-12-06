<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

/**
 * SMTP untuk email pendaftaran & aktivasi (data dari Pak Ivan, 4 Des 2026).
 *
 * Config server di-cache dan .env tidak bisa diubah, jadi nilai SMTP disimpan di sini
 * dan mailer "inchurch_smtp" didaftarkan saat runtime.
 *
 * >>> ISI KATA SANDI di konstanta PASSWORD sebelum upload (jangan dikirim lewat chat). <<<
 * Selama PASSWORD kosong, email memakai mailer bawaan Laravel seperti sebelumnya.
 */
class RegistrationSmtp
{
    const HOST       = 'integrated.church';
    const PORT       = 465;
    const ENCRYPTION = 'ssl';
    const USERNAME   = 'cc@integrated.church';
    const PASSWORD   = '_@cc12345!'; // <-- tempel kata sandi email cc@integrated.church di sini

    const FROM_ADDRESS = 'cc@integrated.church';
    const FROM_NAME    = 'inChurch Notification';

    public static function ready(): bool
    {
        return self::PASSWORD !== '';
    }

    /** Mailer yang dipakai untuk email pendaftaran. */
    public static function mailer()
    {
        if (!self::ready()) {
            return Mail::mailer();
        }
        config([
            'mail.mailers.inchurch_smtp' => [
                'transport'  => 'smtp',
                'host'       => self::HOST,
                'port'       => self::PORT,
                'encryption' => self::ENCRYPTION,
                'username'   => self::USERNAME,
                'password'   => self::PASSWORD,
                'timeout'    => 15,
            ],
        ]);
        return Mail::mailer('inchurch_smtp');
    }
}
