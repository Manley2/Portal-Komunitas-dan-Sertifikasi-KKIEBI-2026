@extends('modules.admin.layouts.dashboard', [
    'activeTab' => 'calendar',
])

@section('title', 'Calendar Admin')

@section('content')
    <section class="card">
        <div class="card-header" style="align-items: center;">
            <div class="card-title">
                <h2>Calendar Admin</h2>
                <span>Hari ini: {{ $todayLabel }} (WIB)</span>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('admin.calendar', ['month' => $prevMonthParam]) }}" class="calendar-nav-link" aria-label="Bulan sebelumnya">Sebelumnya</a>
                <strong style="font-size: 1rem; color: #1e2a52;">{{ $monthLabel }}</strong>
                <a href="{{ route('admin.calendar', ['month' => $nextMonthParam]) }}" class="calendar-nav-link" aria-label="Bulan berikutnya">Berikutnya</a>
            </div>
        </div>

        <div class="calendar-wrapper">
            <div class="calendar-weekdays" role="presentation">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span>Min</span>
            </div>

            <div class="calendar-grid">
                @foreach ($weeks as $week)
                    @foreach ($week as $day)
                        @php
                            $dayClasses = 'calendar-cell';
                            if (! $day['is_current_month']) {
                                $dayClasses .= ' is-muted';
                            }
                            if ($day['is_today']) {
                                $dayClasses .= ' is-today';
                            }
                            $eventCount = $day['events']->count();
                        @endphp

                        <div class="{{ $dayClasses }}">
                            <div class="calendar-day-number">{{ $day['day'] }}</div>
                            @if ($eventCount > 0)
                                <div class="calendar-event-dot" title="{{ $eventCount }} jadwal">
                                    {{ $eventCount }} jadwal
                                </div>
                                <ul class="calendar-events">
                                    @foreach ($day['events']->take(2) as $event)
                                        <li>{{ $event->nama }} ({{ $event->program_studi }})</li>
                                    @endforeach
                                    @if ($eventCount > 2)
                                        <li>+{{ $eventCount - 2 }} lainnya</li>
                                    @endif
                                </ul>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>

    <section class="card">
        @php
            $scheduleMode = $scheduleMode ?? 'empty';
            $scheduleSubtitle = match ($scheduleMode) {
                'upcoming' => 'Menampilkan jadwal mendatang berdasarkan data sertifikasi saat ini.',
                'latest' => 'Belum ada jadwal mendatang. Menampilkan data jadwal sertifikasi terbaru.',
                default => 'Belum ada data tanggal pelaksanaan pada pendaftaran sertifikasi.',
            };
        @endphp

        <div class="card-header">
            <div class="card-title">
                <h2>Jadwal Sertifikasi Terdekat</h2>
                <span>{{ $scheduleSubtitle }}</span>
            </div>
        </div>

        @if ($upcomingSchedules->isEmpty())
            <p style="margin: 0; color: #4b5a86;">Belum ada data jadwal sertifikasi yang dapat ditampilkan.</p>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Program Studi</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Status Jadwal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($upcomingSchedules as $schedule)
                            @php
                                $scheduleDate = \Carbon\Carbon::parse($schedule->tanggal_pelaksanaan)->startOfDay();
                                $isUpcoming = $scheduleDate->greaterThanOrEqualTo(\Carbon\Carbon::now('Asia/Jakarta')->startOfDay());
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $schedule->nama }}</td>
                                <td>{{ $schedule->program_studi }}</td>
                                <td>{{ $scheduleDate->locale('id')->translatedFormat('d F Y') }}</td>
                                <td>
                                    @if ($isUpcoming)
                                        <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #15803d;">Akan Datang</span>
                                    @else
                                        <span class="badge" style="background: rgba(59, 130, 246, 0.12); color: #1d4ed8;">Terbaru (Sudah Lewat)</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <style>
        .calendar-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border-radius: 12px;
            border: 1px solid rgba(31, 77, 177, 0.2);
            background: #f7f9ff;
            color: #1f4db1;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .calendar-nav-link:hover {
            background: #eef3ff;
            transform: translateY(-1px);
        }

        .calendar-wrapper {
            border: 1px solid rgba(51, 86, 189, 0.14);
            border-radius: 20px;
            overflow: hidden;
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            background: linear-gradient(180deg, rgba(30, 75, 169, 0.08), rgba(30, 75, 169, 0.02));
            border-bottom: 1px solid rgba(51, 86, 189, 0.14);
        }

        .calendar-weekdays span {
            padding: 10px 8px;
            text-align: center;
            font-size: 0.82rem;
            font-weight: 700;
            color: #3a4a78;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            background: #ffffff;
        }

        .calendar-cell {
            min-height: clamp(78px, 9vw, 102px);
            padding: 8px;
            border-right: 1px solid rgba(51, 86, 189, 0.08);
            border-bottom: 1px solid rgba(51, 86, 189, 0.08);
            display: grid;
            gap: 6px;
            align-content: start;
        }

        .calendar-grid .calendar-cell:nth-child(7n) {
            border-right: none;
        }

        .calendar-day-number {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.88rem;
            color: #1f2a44;
            background: rgba(31, 77, 177, 0.08);
        }

        .calendar-cell.is-muted .calendar-day-number {
            color: #8a93a8;
            background: rgba(138, 147, 168, 0.16);
        }

        .calendar-cell.is-today .calendar-day-number {
            background: #1f4db1;
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(31, 77, 177, 0.28);
        }

        .calendar-event-dot {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            padding: 4px 8px;
            border-radius: 999px;
            background: rgba(34, 197, 94, 0.12);
            color: #187e4b;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .calendar-events {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 3px;
            font-size: 0.74rem;
            color: #42527f;
            line-height: 1.3;
        }

        @media (max-width: 900px) {
            .calendar-cell {
                min-height: 82px;
                padding: 7px;
            }

            .calendar-events {
                display: none;
            }
        }

        @media (max-width: 700px) {
            .calendar-weekdays span {
                font-size: 0.72rem;
            }

            .calendar-day-number {
                width: 24px;
                height: 24px;
                font-size: 0.74rem;
            }

            .calendar-cell {
                min-height: 72px;
                padding: 6px;
            }

            .calendar-event-dot {
                font-size: 0.66rem;
                padding: 2px 6px;
            }
        }
    </style>
@endsection
