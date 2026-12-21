<?php

namespace App\Libraries;

/**
 * Kebijakan & utilitas kata sandi akun.
 *
 * - isExpired()/daysLeft()/status(): kebijakan rotasi berbasis kolom
 *   users.password_changed_at (lihat migration 2026-12-20-000001).
 */
final class PasswordPolicy
{
    /** Batas umur sandi default (hari). Bisa diubah admin di /users. */
    public const DEFAULT_HARI = 90;

    /** Sandi default setelah reset massal/per akun oleh admin. */
    public const DEFAULT_RESET = 'DivG@nt3ng';

    /** Pilihan interval yang disediakan di UI. */
    public const OPSI_HARI = [30 => '1 bulan', 60 => '2 bulan', 90 => '3 bulan', 180 => '6 bulan', 0 => 'Nonaktif'];

    /** Batas umur sandi (hari) yang berlaku saat ini; 0 = nonaktif. */
    public static function maxAgeDays(): int
    {
        $setting = \Config\Database::connect()->table('settings')
            ->where('key', 'password_max_age_days')->get()->getRowArray();

        return $setting ? max(0, (int) $setting['value']) : self::DEFAULT_HARI;
    }

    public static function setMaxAgeDays(int $hari): void
    {
        $db = \Config\Database::connect();
        $exists = $db->table('settings')->where('key', 'password_max_age_days')->countAllResults();
        if ($exists) {
            $db->table('settings')->where('key', 'password_max_age_days')->update(['value' => (string) $hari]);
        } else {
            $db->table('settings')->insert(['key' => 'password_max_age_days', 'value' => (string) $hari]);
        }
    }

    /** Umur sandi user dalam hari (null bila belum pernah tercatat). */
    public static function ageDays(?string $changedAt): ?int
    {
        if (empty($changedAt)) {
            return null;
        }
        return (int) floor((time() - strtotime($changedAt)) / 86400);
    }

    /** Sisa hari sebelum sandi kedaluwarsa; null bila nonaktif, negatif = sudah lewat. */
    public static function daysLeft(?string $changedAt, ?int $maxAge = null): ?int
    {
        $maxAge ??= self::maxAgeDays();
        if ($maxAge <= 0) {
            return null;
        }
        $age = self::ageDays($changedAt);
        if ($age === null) {
            return 0; // tanggal tidak diketahui → anggap harus diganti
        }
        return $maxAge - $age;
    }

    public static function isExpired(?string $changedAt, ?int $maxAge = null): bool
    {
        $left = self::daysLeft($changedAt, $maxAge);

        return $left !== null && $left <= 0;
    }

    /** Status ringkas untuk badge di UI. */
    public static function status(?string $changedAt, ?int $maxAge = null): array
    {
        $left = self::daysLeft($changedAt, $maxAge);
        if ($left === null) {
            return ['key' => 'off', 'label' => 'Rotasi nonaktif', 'cls' => 'secondary'];
        }
        if ($left <= 0) {
            return ['key' => 'expired', 'label' => 'Harus diganti', 'cls' => 'danger'];
        }
        if ($left <= 7) {
            return ['key' => 'soon', 'label' => "Segera ({$left} hari)", 'cls' => 'warning'];
        }
        return ['key' => 'ok', 'label' => "Aman ({$left} hari)", 'cls' => 'success'];
    }
}
