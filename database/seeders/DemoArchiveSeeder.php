<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoArchiveSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('demo') || !str_starts_with(config('database.connections.mysql.database'), 'filea_demo_')
            || config('database.default') !== 'mysql') {
            throw new RuntimeException('Gunakan salinan demo terpisah dan database filea_demo_*.');
        }
        $password = getenv('FILEA_DEMO_PASSWORD');
        if (!$password || strlen($password) < 12) {
            throw new RuntimeException('Tetapkan FILEA_DEMO_PASSWORD minimal 12 karakter pada lingkungan demo.');
        }
        $this->call(PermissionSeeder::class);
        $admin = User::firstOrCreate(['email' => 'admin@example.test'], [
            'nama' => 'Nadia Pratiwi', 'role' => 'admin', 'password' => $password,
        ]);
        $staff = User::firstOrCreate(['email' => 'staff@example.test'], [
            'nama' => 'Dimas Putra', 'role' => 'karyawan', 'password' => $password,
        ]);
        $staff->permissions()->sync(\App\Models\Permission::where('slug', 'like', 'lpa.%')->pluck('id'));
        $objects = ['Ruko Kemang Pratama', 'Gudang Cibitung', 'Kantor Jatiasih', 'Rumah Harapan Indah', 'Tanah Bekasi Timur', 'Ruko Galaxy'];
        $keys = array_keys(Document::CATEGORIES);
        $i = 0;
        foreach ([4, 8, 6, 10, 7, 13] as $month => $count) {
            for ($j = 0; $j < $count; $j++) {
                $key = $keys[$i++ % 3];
                $code = sprintf('DEMO-%s-%03d', strtoupper($key), $i);
                $when = now('Asia/Jakarta')->toImmutable()->subMonthsNoOverflow(5 - $month)->startOfMonth()->addDays($j);
                $when = min($when, now('Asia/Jakarta')->toImmutable());
                $title = Document::CATEGORIES[$key].' '.$objects[($i + $month) % count($objects)];
                $pdf = $this->pdf($code, $title);
                $path = "demo/$code.pdf";
                Storage::disk('archives')->put($path, $pdf);
                Document::updateOrCreate(['path' => $path], [
                    'category' => $key, 'year' => $when->year, 'number' => $code, 'title' => $title,
                    'document_date' => $when->toDateString(), 'created_at' => $when->utc(),
                    'original_name' => "$code.pdf", 'mime_type' => 'application/pdf', 'size' => strlen($pdf),
                    'uploaded_by' => $key === 'lpa' ? $staff->id : $admin->id,
                ]);
            }
        }
    }

    private function pdf(string $code, string $title): string
    {
        $stream = "BT /F1 18 Tf 64 740 Td (FILEA - SIMULASI) Tj 0 -52 Td ($title) Tj 0 -32 Td ($code) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n$stream\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $pdf = "%PDF-1.4\n";
        $xref = "xref\n0 6\n0000000000 65535 f \n";
        foreach ($objects as $i => $object) {
            $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= ($i + 1)." 0 obj\n$object\nendobj\n";
        }

        return $pdf.$xref."trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n".strlen($pdf)."\n%%EOF\n";
    }
}
