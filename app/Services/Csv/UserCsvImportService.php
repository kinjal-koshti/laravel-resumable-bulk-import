<?php

namespace App\Services\Csv;

use App\Models\User;

class UserCsvImportService
{
    public function import(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);

        $stats = [
            'total' => 0,
            'created' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
        ];

        $seen = [];

        while (($row = fgetcsv($handle)) !== false) {
            $stats['total']++;

            $data = array_combine($header, $row);

            if (!isset($data['email'], $data['name'])) {
                $stats['invalid']++;
                continue;
            }

            // ✅ TRIM EMAIL ONCE
            $email = trim($data['email']);

            if ($email === '') {
                $stats['invalid']++;
                continue;
            }

            if (isset($seen[$email])) {
                $stats['duplicates']++;
                continue;
            }

            $seen[$email] = true;

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => trim($data['name']),
                    'profile_image_ref' => isset($data['profile_image_ref'])
                        ? trim($data['profile_image_ref'])
                        : null
                ]
            );

            $user->wasRecentlyCreated
                ? $stats['created']++
                : $stats['updated']++;
        }

        fclose($handle);

        return $stats;
    }
}
