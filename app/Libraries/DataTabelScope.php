<?php

namespace App\Libraries;

/**
 * Aturan scoping filter desa untuk halaman Data Tabel.
 *
 * Dipakai oleh DataTabelController ketika tombol "Tabel" di kartu desa
 * (role kecamatan) mengirim `?id_desa=…`. Filter hanya boleh dipakai bila
 * desa tersebut berada dalam wewenang role si pengguna, sehingga tidak
 * membocorkan data desa di luar wilayahnya.
 *
 * Dipisah sebagai fungsi murni agar mudah diuji unit tanpa perlu HTTP/DB.
 */
final class DataTabelScope
{
    /**
     * Tentukan id_desa yang sah dipakai sebagai filter.
     *
     * @param string   $scope           'desa' | 'kecamatan' | 'dinas'
     * @param int|null $sessionKecamatan id_kecamatan milik user (scope kecamatan)
     * @param int|null $sessionDesa      id_desa milik user (scope desa)
     * @param int      $requestedIdDesa  id_desa dari query string
     * @param array|null $desaRow        baris desa (butuh 'id_kecamatan') atau null bila tak ada
     *
     * @return int|null id_desa yang boleh difilter, atau null bila harus diabaikan
     */
    public static function resolveDesaFilter(
        string $scope,
        $sessionKecamatan,
        $sessionDesa,
        int $requestedIdDesa,
        ?array $desaRow
    ): ?int {
        // Butuh desa yang ada dan id yang masuk akal.
        if ($requestedIdDesa <= 0 || $desaRow === null) {
            return null;
        }

        switch ($scope) {
            case 'dinas':
                // Dinas pusat: boleh melihat desa mana pun.
                return $requestedIdDesa;

            case 'kecamatan':
                // Hanya desa di kecamatan milik user.
                if ((int) ($desaRow['id_kecamatan'] ?? 0) === (int) $sessionKecamatan) {
                    return $requestedIdDesa;
                }
                return null;

            case 'desa':
            default:
                // Role desa sudah terkunci ke desanya oleh scope query;
                // filter id_desa tambahan tidak diperlukan dan diabaikan.
                return null;
        }
    }
}
