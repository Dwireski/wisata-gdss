<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Bantuan foto profil: inisial, warna cadangan, URL, simpan, dan hapus berkas. */
class Avatar
{
    /** Folder foto profil di dalam public/. */
    public const FOLDER = 'images/profil';

    /** Inisial: dua kata pertama (huruf depan) atau dua huruf pertama jika satu kata. */
    public static function inisial(string $nama): string
    {
        $kata = preg_split('/\s+/u', trim($nama), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($kata === []) {
            return '?';
        }
        if (count($kata) === 1) {
            return mb_strtoupper(mb_substr($kata[0], 0, 2));
        }

        return mb_strtoupper(mb_substr($kata[0], 0, 1).mb_substr($kata[1], 0, 1));
    }

    /** Hue 0-359 yang konsisten untuk satu nama (dipakai gradasi cadangan). */
    public static function hue(string $nama): int
    {
        return crc32($nama) % 360;
    }

    /** URL foto jika berkasnya ada, selain itu null. */
    public static function url(?string $berkas): ?string
    {
        if (! $berkas) {
            return null;
        }
        $nama = basename($berkas);
        $path = public_path(self::FOLDER.'/'.$nama);

        return is_file($path) ? asset(self::FOLDER.'/'.$nama).'?v='.filemtime($path) : null;
    }

    /** Simpan unggahan dengan nama buatan sendiri; kembalikan nama berkas. */
    public static function simpan(UploadedFile $berkas, string $nama): string
    {
        File::ensureDirectoryExists(public_path(self::FOLDER));
        $namaBerkas = Str::slug($nama).'-'.Str::lower(Str::random(6)).'.'.$berkas->extension();
        $berkas->move(public_path(self::FOLDER), $namaBerkas);

        return $namaBerkas;
    }

    public static function hapus(?string $berkas): void
    {
        if (! $berkas) {
            return;
        }
        $path = public_path(self::FOLDER.'/'.basename($berkas));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
