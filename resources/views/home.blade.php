@extends('content')

@section('content')
    <div style="height:70vh; padding-top: 10vh;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @if(session('success'))
                        <div class="alert alert-success mt-3">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="table-responsive assessmentsTable">
                        <table class="table table-striped table-hover table-sm align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>

                                {{-- Identity --}}
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Date of Birth</th>
                                <th>Assessment Date</th>
                                <th>Height (cm)</th>
                                <th>Weight (kg)</th>

                                {{-- Goals --}}
                                <th>Goals</th>
                                <th>Primary Goal</th>
                                <th>Why Now</th>
                                <th>Timeline</th>
                                <th>Days/Week</th>
                                <th>Obstacles</th>
                                <th>Feelings</th>

                                {{-- Exercise History --}}
                                <th>Experience Level</th>
                                <th>Worked w/ Trainer</th>
                                <th>Exercise Duration</th>
                                <th>Days Last Month</th>

                                {{-- Preferences & Interests --}}
                                <th>Activities</th>
                                <th>Interests</th>

                                {{-- Lifestyle --}}
                                <th>Day in Life</th>
                                <th>Nutrition (1–10)</th>
                                <th>Sleep (1–10)</th>
                                <th>Stress (1–10)</th>
                                <th>Priority Support</th>

                                {{-- Medical & Orthopedic --}}
                                <th>Symptoms</th>
                                <th>Conditions</th>
                                <th>Ortho History</th>
                                <th>Medication</th>
                                <th>Contraindication</th>


                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($assessments as $index => $a)
                                <tr>
                                    <td>{{$index + 1 }}</td>

                                    {{-- Identity --}}
                                    <td>{{ $a->name }}</td>
                                    <td>{{ $a->email }}</td>
                                    <td>{{ $a->gender }}</td>
                                    <td>{{ optional($a->date_of_birth)->format('Y-m-d') ?? $a->date_of_birth }}</td>
                                    <td>{{ optional($a->assessment_date)->format('Y-m-d') ?? $a->assessment_date }}</td>
                                    <td>{{ $a->height_cm }}</td>
                                    <td>{{ $a->weight_kg }}</td>

                                    {{-- Goals --}}
                                    <td>
                                        @php
                                            $goals = is_array($a->goals) ? $a->goals : (is_string($a->goals) ? json_decode($a->goals, true) : []);
                                        @endphp
                                        {{ $goals ? implode(', ', $goals) : '' }}
                                    </td>
                                    <td>{{ $a->primary_goal }}</td>
                                    <td>{{ $a->why_now }}</td>
                                    <td>{{ $a->timeline }}</td>
                                    <td>{{ $a->days_per_week }}</td>
                                    <td>
                                        @php
                                            $obst = is_array($a->obstacles) ? $a->obstacles : (is_string($a->obstacles) ? json_decode($a->obstacles, true) : []);
                                        @endphp
                                        {{ $obst ? implode(', ', $obst) : '' }}
                                    </td>
                                    <td>
                                        @php
                                            $feel = is_array($a->feelings) ? $a->feelings : (is_string($a->feelings) ? json_decode($a->feelings, true) : []);
                                        @endphp
                                        {{ $feel ? implode(', ', $feel) : '' }}
                                    </td>

                                    {{-- Exercise History --}}
                                    <td>{{ $a->experience_level }}</td>
                                    <td>{{ $a->worked_with_trainer }}</td>
                                    <td>{{ $a->exercise_duration }}</td>
                                    <td>{{ $a->days_last_month }}</td>

                                    {{-- Preferences & Interests --}}
                                    <td>
                                        @php
                                            $acts = is_array($a->activities) ? $a->activities : (is_string($a->activities) ? json_decode($a->activities, true) : []);
                                        @endphp
                                        {{ $acts ? implode(', ', $acts) : '' }}
                                    </td>
                                    <td>
                                        @php
                                            $ints = is_array($a->interests) ? $a->interests : (is_string($a->interests) ? json_decode($a->interests, true) : []);
                                        @endphp
                                        {{ $ints ? implode(', ', $ints) : '' }}
                                    </td>

                                    {{-- Lifestyle --}}
                                    <td>
                                        @php
                                            $dil = is_array($a->day_in_life) ? $a->day_in_life : (is_string($a->day_in_life) ? json_decode($a->day_in_life, true) : []);
                                        @endphp
                                        {{ $dil ? implode(', ', $dil) : '' }}
                                    </td>
                                    <td>{{ $a->nutrition_rating }}</td>
                                    <td>{{ $a->sleep_rating }}</td>
                                    <td>{{ $a->stress_rating }}</td>
                                    <td>{{ $a->priority_support }}</td>

                                    {{-- Medical & Orthopedic --}}
                                    <td>
                                        @php
                                            $sym = is_array($a->symptoms) ? $a->symptoms : (is_string($a->symptoms) ? json_decode($a->symptoms, true) : []);
                                        @endphp
                                        {{ $sym ? implode(', ', $sym) : '' }}
                                    </td>
                                    <td>
                                        @php
                                            $cond = is_array($a->conditions) ? $a->conditions : (is_string($a->conditions) ? json_decode($a->conditions, true) : []);
                                        @endphp
                                        {{ $cond ? implode(', ', $cond) : '' }}
                                    </td>
                                    <td>{{ $a->ortho_history }}</td>
                                    <td>{{ $a->medication }}</td>
                                    <td>{{ $a->contraindication }}</td>


                                    <td>{{ optional($a->created_at)->format('Y-m-d H:i') }}</td>

                                    <td class="text-end">
                                        <form action="/delete/assessments/{{$a->id}}" method="POST"
                                              onsubmit="return confirm('Delete assessment #{{ $index + 1 }}?');"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash-can"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="999" class="text-center text-muted py-4">No assessments found.</td>
                                </tr>

                            @endforelse
                            </tbody>
                        </table>
                    </div>
                        <br>
                        {{ $assessments->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection
