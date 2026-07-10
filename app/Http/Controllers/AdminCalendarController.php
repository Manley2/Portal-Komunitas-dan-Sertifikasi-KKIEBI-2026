<?php

namespace App\Http\Controllers;

use App\Models\SertifikasiRegistration;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $monthInput = (string) $request->query('month', $today->format('Y-m'));
        $month = $this->resolveMonth($monthInput, $today);

        $calendarStart = $month->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $eventsByDate = $this->getEventsByDate($calendarStart, $calendarEnd);

        $weeks = [];
        $week = [];

        foreach (CarbonPeriod::create($calendarStart, $calendarEnd) as $date) {
            $isoDate = $date->toDateString();

            $week[] = [
                'date' => $isoDate,
                'day' => (int) $date->format('j'),
                'is_current_month' => $date->isSameMonth($month),
                'is_today' => $date->isSameDay($today),
                'events' => $eventsByDate->get($isoDate, collect()),
            ];

            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }

        $scheduleSection = $this->resolveScheduleSection($today);

        return view('modules.admin.calendar', [
            'activeTab' => 'calendar',
            'monthLabel' => $month->locale('id')->translatedFormat('F Y'),
            'monthParam' => $month->format('Y-m'),
            'prevMonthParam' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonthParam' => $month->copy()->addMonth()->format('Y-m'),
            'todayLabel' => $today->locale('id')->translatedFormat('l, d F Y'),
            'weeks' => $weeks,
            'upcomingSchedules' => $scheduleSection['items'],
            'scheduleMode' => $scheduleSection['mode'],
        ]);
    }

    private function resolveMonth(string $value, Carbon $fallbackDate): Carbon
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $value)) {
            return $fallbackDate->copy()->startOfMonth();
        }

        try {
            return Carbon::createFromFormat('Y-m', $value, 'Asia/Jakarta')->startOfMonth();
        } catch (\Throwable) {
            return $fallbackDate->copy()->startOfMonth();
        }
    }

    private function getEventsByDate(Carbon $start, Carbon $end): Collection
    {
        return SertifikasiRegistration::query()
            ->whereNotNull('tanggal_pelaksanaan')
            ->whereBetween('tanggal_pelaksanaan', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal_pelaksanaan')
            ->get(['nama', 'program_studi', 'tanggal_pelaksanaan'])
            ->groupBy(function (SertifikasiRegistration $registration): string {
                return Carbon::parse($registration->tanggal_pelaksanaan)->toDateString();
            });
    }

    /**
     * @return array{items: \Illuminate\Support\Collection<int, SertifikasiRegistration>, mode: string}
     */
    private function resolveScheduleSection(Carbon $today): array
    {
        $upcoming = SertifikasiRegistration::query()
            ->whereNotNull('tanggal_pelaksanaan')
            ->whereDate('tanggal_pelaksanaan', '>=', $today->toDateString())
            ->orderBy('tanggal_pelaksanaan')
            ->limit(6)
            ->get(['nama', 'program_studi', 'tanggal_pelaksanaan']);

        if ($upcoming->isNotEmpty()) {
            return [
                'items' => $upcoming,
                'mode' => 'upcoming',
            ];
        }

        $latest = SertifikasiRegistration::query()
            ->whereNotNull('tanggal_pelaksanaan')
            ->orderByDesc('tanggal_pelaksanaan')
            ->limit(6)
            ->get(['nama', 'program_studi', 'tanggal_pelaksanaan']);

        if ($latest->isNotEmpty()) {
            return [
                'items' => $latest,
                'mode' => 'latest',
            ];
        }

        return [
            'items' => collect(),
            'mode' => 'empty',
        ];
    }
}
