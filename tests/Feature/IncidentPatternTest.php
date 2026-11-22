<?php

namespace Tests\Feature;

use App\Models\Incident;
use App\Models\Location;
use App\Models\User;
use App\Services\IncidentPattern;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidentPatternTest extends TestCase
{
    use RefreshDatabase;

    private function student(string $lrn): User
    {
        return User::create([
            'name' => 'Student ' . $lrn, 'lrn' => $lrn,
            'password' => 'Password#123', 'role' => 'student',
        ]);
    }

    private function report(User $reporter, string $role, ?string $aggressor = null): Incident
    {
        $loc = Location::firstOrCreate(['name' => 'Canteen']);

        $incident = Incident::create([
            'tracking_code' => 'SS-T-' . random_int(100000, 999999),
            'reporter_user_id' => $reporter->id,
            'report_mode' => 'confidential',
            'reporter_role' => $role,
            'incident_date' => now()->toDateString(),
            'location_id' => $loc->id,
            'description' => 'Test report text here',
            'status' => 'submitted',
            'risk_level' => 'low',
            'submitted_at' => now(),
        ]);

        if ($aggressor) {
            $incident->parties()->create(['name_text' => $aggressor, 'role' => 'aggressor']);
        }

        return $incident;
    }

    public function test_one_report_is_a_single_incident(): void
    {
        $r = $this->report($this->student('111111111111'), 'victim', 'Pedro Santos');

        $p = app(IncidentPattern::class)->for($r);

        $this->assertSame('single', $p['level']);
        $this->assertSame(1, $p['count']);
    }

    public function test_same_aggressor_three_times_is_flagged_even_from_different_reporters(): void
    {
        $this->report($this->student('111111111111'), 'victim', 'Pedro Santos');
        $this->report($this->student('222222222222'), 'witness', 'pedro  santos');
        $third = $this->report($this->student('333333333333'), 'victim', 'PEDRO SANTOS.');

        $p = app(IncidentPattern::class)->for($third);

        $this->assertSame('pattern', $p['level']);
        $this->assertSame(3, $p['count']);
        $this->assertSame('aggressor', $p['basis']);
    }

    public function test_same_victim_reporting_three_times_is_flagged(): void
    {
        $victim = $this->student('444444444444');
        $this->report($victim, 'victim', 'Ana');
        $this->report($victim, 'victim', 'Ben');
        $third = $this->report($victim, 'victim', 'Carlo');

        $p = app(IncidentPattern::class)->for($third);

        $this->assertSame('pattern', $p['level']);
        $this->assertSame('victim', $p['basis']);
    }

    public function test_two_reports_are_repeat_not_pattern(): void
    {
        $this->report($this->student('111111111111'), 'victim', 'Pedro Santos');
        $second = $this->report($this->student('222222222222'), 'victim', 'Pedro Santos');

        $this->assertSame('repeat', app(IncidentPattern::class)->for($second)['level']);
    }

    public function test_witness_reports_do_not_count_toward_the_victim_signal(): void
    {
        $student = $this->student('555555555555');
        $this->report($student, 'witness', 'Ana');
        $this->report($student, 'witness', 'Ben');
        $third = $this->report($student, 'witness', 'Carlo');

        $this->assertSame('single', app(IncidentPattern::class)->for($third)['level']);
    }
}
