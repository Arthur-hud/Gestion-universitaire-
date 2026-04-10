@props(['courses'])

@php
    $timeStr = function ($value): string {
        if ($value === null || $value === '') {
            return '';
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        return substr((string) $value, 0, 5);
    };
@endphp

<div class="table-responsive">
    <table class="table table-bordered text-center align-middle" style="border-color: var(--glass-border);">
        <thead style="background: rgba(15, 23, 42, 0.6); color: white;">
            <tr>
                <th style="width: 10%;">Heure</th>
                @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'] as $day)
                    <th style="width: 18%;">{{ $day }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody style="background: rgba(15, 23, 42, 0.3); color: var(--text-muted);">
            @php
                $timeSlots = [
                    '08:00' => '08:00 - 10:00',
                    '10:00' => '10:00 - 12:00',
                    '12:00' => '12:00 - 14:00',
                    '14:00' => '14:00 - 16:00',
                    '16:00' => '16:00 - 18:00',
                ];
            @endphp

            @foreach($timeSlots as $start => $label)
                <tr>
                    <td class="fw-bold" style="background: rgba(15, 23, 42, 0.5); color: white; font-size: 0.8rem;">{{ $label }}</td>
                    @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'] as $day)
                        @php
                            $courseAtSlot = $courses->first(function ($c) use ($day, $start, $timeStr) {
                                $st = $timeStr($c->start_time);
                                $en = $timeStr($c->end_time);
                                if ($st === '' || $en === '') {
                                    return false;
                                }

                                return $c->day_of_week === $day
                                    && $st <= $start
                                    && $en > $start;
                            });
                            $slotColor = $courseAtSlot ? ($courseAtSlot->color ?: '#34d399') : null;
                        @endphp
                        <td style="height: 80px; position: relative;">
                            @if($courseAtSlot)
                                <div class="p-2 rounded shadow-sm d-flex flex-column justify-content-center h-100"
                                     style="background: {{ $slotColor }}22; border-left: 4px solid {{ $slotColor }}; color: white;">
                                    <div class="fw-bold small" style="color: {{ $slotColor }};">{{ $courseAtSlot->name }}</div>
                                    <div class="extra-small opacity-75" style="font-size: 0.7rem;">{{ $timeStr($courseAtSlot->start_time) }} - {{ $timeStr($courseAtSlot->end_time) }}</div>
                                    @if($courseAtSlot->relationLoaded('teacher') && $courseAtSlot->teacher)
                                        <div class="extra-small mt-1 text-muted" style="font-size: 0.65rem;">Prof. {{ $courseAtSlot->teacher->name }}</div>
                                    @endif
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
