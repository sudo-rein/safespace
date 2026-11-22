<?php

namespace App\Services;

use App\Models\Incident;
use App\Models\IncidentParty;

/**
 * Pattern check: tells the counselor whether a report looks like a single
 * incident (aggression) or part of a repeated pattern (possible bullying).
 *
 * It is a guide only: it never changes the severity level, never blocks
 * reporting, and the counselor always makes the decision.
 *
 * Two signals are counted (the current report is included):
 *  1. Aggressor: reports that name the same aggressor (matched by normalized name).
 *  2. Victim: reports filed by the same student (same LRN account) as the victim.
 * The larger count is used.
 */
class IncidentPattern
{
    public function for(Incident $incident): array
    {
        $threshold = max(2, (int) config('safespace.bullying_threshold', 3));

        $byAggressor = $this->byAggressor($incident);   // incident ids, includes this one
        $byVictim = $this->byVictim($incident);         // incident ids, includes this one

        $count = max(count($byAggressor), count($byVictim));
        $basis = count($byAggressor) >= count($byVictim) ? 'aggressor' : 'victim';

        if ($count >= $threshold) {
            $level = 'pattern';
            $label = 'Repeated pattern: possible bullying';
        } elseif ($count === 2) {
            $level = 'repeat';
            $label = 'Second report: repeated, keep monitoring';
        } else {
            $level = 'single';
            $label = 'Single incident: possible aggression';
        }

        $ids = collect($basis === 'aggressor' ? $byAggressor : $byVictim)
            ->reject(fn ($id) => $id === $incident->id)->values();

        return [
            'level' => $level,
            'label' => $label,
            'count' => $count,
            'threshold' => $threshold,
            'basis' => $count > 1 ? $basis : null,
            'related' => $ids->isEmpty() ? collect() : Incident::whereIn('id', $ids)
                ->orderBy('incident_date')->get(['id', 'tracking_code', 'incident_date', 'status']),
            'reporter_says_repeated' => (bool) $incident->repeated,
        ];
    }

    private function byAggressor(Incident $incident): array
    {
        $names = $incident->parties()->where('role', 'aggressor')->pluck('name_text')
            ->map(fn ($n) => $this->normalize($n))->filter()->unique()->values();

        if ($names->isEmpty()) {
            return [$incident->id];
        }

        $best = [$incident->id];

        foreach ($names as $name) {
            $ids = IncidentParty::where('role', 'aggressor')
                ->whereHas('incident', fn ($q) => $q->where('status', '!=', 'dismissed'))
                ->get(['incident_id', 'name_text'])
                ->filter(fn ($p) => $this->normalize($p->name_text) === $name)
                ->pluck('incident_id')->push($incident->id)->unique()->values()->all();

            if (count($ids) > count($best)) {
                $best = $ids;
            }
        }

        return $best;
    }

    private function byVictim(Incident $incident): array
    {
        if ($incident->reporter_role !== 'victim' || ! $incident->reporter_user_id) {
            return [$incident->id];
        }

        return Incident::where('reporter_user_id', $incident->reporter_user_id)
            ->where('reporter_role', 'victim')
            ->where('status', '!=', 'dismissed')
            ->pluck('id')->push($incident->id)->unique()->values()->all();
    }

    private function normalize(?string $name): string
    {
        $name = mb_strtolower(trim((string) $name));
        $name = preg_replace('/[^\p{L}\s]/u', '', $name);

        return trim(preg_replace('/\s+/u', ' ', $name));
    }
}
