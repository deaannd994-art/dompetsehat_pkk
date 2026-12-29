<?php

namespace App\Http\Controllers;

use App\Models\OjkEntity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OjkCheckController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        $rawQuery = (string) $request->query('q', '');
        $trimmed = trim(strip_tags($rawQuery));
        $ojk = config('dompetsehat.ojk');
        $disclaimer = "Penting: Data ini hanya simulasi referensi edukasi. Selalu konfirmasi legalitas resmi ke OJK {$ojk['phone']} atau WhatsApp {$ojk['whatsapp']} ({$ojk['email']}).";

        if ($trimmed === '') {
            return response()->json([
                'status' => 'empty',
                'title' => 'Ketik Nama Aplikasi atau Koperasi',
                'message' => 'Ketik dulu nama aplikasi pinjaman atau koperasi yang ingin dicek ya, Bu.',
                'disclaimer' => $disclaimer,
                'query' => '',
                'matches' => [],
            ]);
        }

        $normalized = Str::of($trimmed)
            ->lower()
            ->replaceMatches('/[^a-z0-9\s]+/', ' ')
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->toString();

        // Guard suspicious keywords so queries like "koperasi ilegal" are NEVER falsely marked official
        $dangerWords = ['ilegal', 'bodong', 'palsu', 'tipu', 'penipu', 'scam', 'teror', 'wa pribadi', 'tanpa izin'];
        $hasDangerKeyword = false;
        foreach ($dangerWords as $word) {
            if (str_contains($normalized, $word)) {
                $hasDangerKeyword = true;
                break;
            }
        }

        if ($hasDangerKeyword) {
            return response()->json([
                'status' => 'tidak_terdaftar',
                'title' => 'Waspada! Terindikasi Berisiko / Tidak Resmi',
                'message' => "Pencarian \"{$trimmed}\" mengandung tanda berisiko (ilegal/tanpa izin). Jangan klik tautan atau berikan akses kontak HP. Segera cek ke WhatsApp resmi OJK {$ojk['whatsapp']}.",
                'disclaimer' => $disclaimer,
                'query' => $trimmed,
                'matches' => [],
            ]);
        }

        // Safe parameterized Eloquent lookup: exact match first, then structured phrase LIKE
        $exact = OjkEntity::query()
            ->where('normalized_name', $normalized)
            ->first();

        $matches = $exact
            ? collect([$exact])
            : OjkEntity::query()
                ->where('normalized_name', 'like', '%'.$normalized.'%')
                ->orderByRaw("CASE status WHEN 'tidak_terdaftar' THEN 0 WHEN 'waspada' THEN 1 ELSE 2 END")
                ->limit(3)
                ->get();

        if ($matches->isEmpty()) {
            return response()->json([
                'status' => 'belum_ditemukan',
                'title' => 'Belum Terverifikasi di Referensi Edukasi',
                'message' => "Jangan langsung daftar atau kirim foto KTP! Kirim nama \"{$trimmed}\" ke WhatsApp resmi OJK {$ojk['whatsapp']} atau telepon {$ojk['phone']} untuk memastikan legalitasnya.",
                'disclaimer' => $disclaimer,
                'query' => $trimmed,
                'matches' => [],
            ]);
        }

        $primary = $matches->first();

        $title = match ($primary->status) {
            'resmi' => 'Contoh Referensi Resmi / Diawasi',
            'waspada' => 'Perlu Kehati-hatian Ekstra',
            default => 'Waspada! Tidak Terdaftar (Simulasi Edukasi)',
        };

        return response()->json([
            'status' => $primary->status,
            'title' => $title,
            'message' => $primary->description,
            'disclaimer' => $disclaimer,
            'query' => $trimmed,
            'matches' => $matches->map(fn (OjkEntity $e) => [
                'name' => $e->name,
                'category' => $e->category,
                'status' => $e->status,
                'description' => $e->description,
            ])->values(),
        ]);
    }
}
