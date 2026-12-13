<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Throwable;

class StudentDashboardController extends Controller
{
    public function __invoke(): View
    {
        require_once base_path('legacy/backend/includes/database_storage.php');

        $today = CarbonImmutable::now('Asia/Jakarta');
        $weekdays = [
            1 => 'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu',
        ];
        $months = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        $scheduleByWeekday = [
            1 => [
                [
                    'code' => 'IF201',
                    'course' => 'Pemrograman Web',
                    'time' => '07:30 - 10:00',
                    'room' => 'R. 204',
                ],
                [
                    'code' => 'IF203',
                    'course' => 'Basis Data',
                    'time' => '13:00 - 15:00',
                    'room' => 'Lab. Komputer 2',
                ],
            ],
            2 => [
                [
                    'code' => 'IF204',
                    'course' => 'Jaringan Komputer',
                    'time' => '08:00 - 10:00',
                    'room' => 'R. 206',
                ],
            ],
            3 => [
                [
                    'code' => 'IF205',
                    'course' => 'Interaksi Manusia dan Komputer',
                    'time' => '10:20 - 12:00',
                    'room' => 'R. 301',
                ],
            ],
            4 => [
                [
                    'code' => 'IF207',
                    'course' => 'Rekayasa Perangkat Lunak',
                    'time' => '08:00 - 10:30',
                    'room' => 'R. 206',
                ],
            ],
            5 => [
                [
                    'code' => 'IF211',
                    'course' => 'Statistika',
                    'time' => '08:00 - 10:00',
                    'room' => 'R. 103',
                ],
            ],
        ];
        $databaseStorageValues = [];
        $databaseStorageError = null;
        $user = request()->user();

        try {
            $savedKrs = appStorageGet('sia-student-krs-user-'.$user->getAuthIdentifier());
            if ($savedKrs !== null && ! is_string($savedKrs)) {
                throw new \UnexpectedValueException('Data KRS mahasiswa memiliki format yang tidak valid.');
            }
            if (is_string($savedKrs)) {
                $databaseStorageValues['sia-student-krs'] = $savedKrs;
            }
        } catch (Throwable $error) {
            Log::error('Student dashboard data could not be loaded.', ['exception' => $error]);
            $databaseStorageError = 'Data KRS belum dapat dimuat dari penyimpanan.';
        }

        return view('student.dashboard', [
            'user' => $user,
            'databaseStorageValues' => $databaseStorageValues,
            'databaseStorageError' => $databaseStorageError,
            'todayLabel' => $weekdays[(int) $today->format('N')]
                .', '
                .$today->format('j')
                .' '
                .$months[(int) $today->format('n')]
                .' '
                .$today->format('Y'),
            'todaySchedule' => $scheduleByWeekday[(int) $today->format('N')] ?? [],
        ]);
    }
}
