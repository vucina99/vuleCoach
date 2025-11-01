@extends("content")

@section("content")

    <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
        <div class="row py-5 h-100">
            <div class="col-12 pt-lg-5   d-flex align-items-center justify-content-center h-100">
                <div class="text-center d-flex align-items-center h-100">
                    <div>
                        <h1 class="display-4 text-white animated zoomIn">Get your plan</h1>
                        <a href="/" class="h5 text-white" title="Početna strana">Home</a>
                        <i class="far fa-circle text-white px-2"></i>
                        <a href="/get-your-plan" class="h5 text-white" title="Get your plan">Get your plan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <div class="container container-narrow py-4 formular">
        <header class="mb-4">
            <h1 class="h3 mb-1">Comprehensive Fitness Assessment</h1>
            <p class="text-muted mb-0">Please complete all required fields. Multi-selects are dropdowns with search and
                tags.</p>
        </header>


        <form id="assessmentForm" method="POST" action="/assessment" class="needs-validation bg-white" novalidate >
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- Ako treba: method="POST" action="{{ route('assessment.store') }}" @csrf --}}
            @csrf
            <!-- Identity -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Identity</h2>
                </div>
                <div class="card-body  bg-white ">
                    <div class="row g-4">

                        <div class="col-md-4">
                            <label class="form-label" for="name">Your name</label>
                            <div class="input-group">
                                <input type="text" min="30" max="300"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" placeholder="Your name"
                                       value="{{ old('name') }}" required/>
                                @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="name">Your email</label>
                            <div class="input-group">
                                <input type="text" min="30" max="300"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" placeholder="Your email"
                                       value="{{ old('email') }}" required/>
                                @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="gender">Gender</label>
                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender"
                                    required>
                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Choose…</option>
                                @foreach (['Female','Male','Non-binary','Prefer not to say'] as $g)
                                    <option
                                        value="{{ $g }}" {{ old('gender')===$g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="dob">Date of Birth</label>
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                   id="dob" name="date_of_birth" value="{{ old('date_of_birth') }}" required/>
                            @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="assessment_date">Assessment Date</label>
                            <input type="date" class="form-control @error('assessment_date') is-invalid @enderror"
                                   id="assessment_date" name="assessment_date" value="{{ old('assessment_date') }}"
                                   required/>
                            @error('assessment_date')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="height_cm">Height</label>
                            <div class="input-group">
                                <input type="number" min="100" max="250" step="0.1"
                                       class="form-control @error('height_cm') is-invalid @enderror"
                                       id="height_cm" name="height_cm" placeholder="e.g. 175"
                                       value="{{ old('height_cm') }}" required/>
                                <span class="input-group-text">cm</span>
                                @error('height_cm')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="weight_kg">Weight</label>
                            <div class="input-group">
                                <input type="number" min="30" max="300" step="0.1"
                                       class="form-control @error('weight_kg') is-invalid @enderror"
                                       id="weight_kg" name="weight_kg" placeholder="e.g. 68.5"
                                       value="{{ old('weight_kg') }}" required/>
                                <span class="input-group-text">kg</span>
                                @error('weight_kg')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Goals -->
            @php
                $goalOptions = ['Lose weight','Gain lean muscle mass','Increase overall strength','Get toned and defined','Improve cardiovascular fitness','Increase flexibility','Prepare for a life or athletic event','Recover from an injury','Learn a new movement or tool','Improve overall health'];
                $oldGoals = old('goals', []);
            @endphp
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Goals</h2>
                </div>
                <div class="card-body  bg-white">
                    <div class="row g-4">

                        <div class="col-12">
                            <label class="form-label" for="goals">What are your fitness goals? <span class="text-muted">(select up to 4)</span></label>
                            <select id="goals" name="goals[]" multiple
                                    class="form-select @error('goals') is-invalid @enderror">
                                @foreach($goalOptions as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldGoals) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Use the dropdown to add up to four items.</div>
                            @error('goals')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('goals.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="primary_goal">Primary goal</label>
                            <select id="primary_goal" name="primary_goal"
                                    class="form-select @error('primary_goal') is-invalid @enderror" required>
                                <option value="" disabled {{ old('primary_goal') ? '' : 'selected' }}>Choose…</option>
                                @foreach($goalOptions as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('primary_goal')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('primary_goal')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @php
                            $whyOpts = ['I want to maximize my health and wellness','I have an upcoming event','I recently set a goal','I am displeased with my current fitness/results'];
                        @endphp
                        <div class="col-md-4">
                            <label class="form-label" for="why_now">Why is this important now?</label>
                            <select id="why_now" name="why_now"
                                    class="form-select @error('why_now') is-invalid @enderror" required>
                                <option value="" disabled {{ old('why_now') ? '' : 'selected' }}>Choose…</option>
                                @foreach($whyOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('why_now')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('why_now')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @php $timeOpts = ['<1 Month','2-3 months','4-6 months','7-12 months']; @endphp
                        <div class="col-md-4">
                            <label class="form-label" for="timeline">When would you like to achieve this?</label>
                            <select id="timeline" name="timeline"
                                    class="form-select @error('timeline') is-invalid @enderror" required>
                                <option value="" disabled {{ old('timeline') ? '' : 'selected' }}>Choose…</option>
                                @foreach($timeOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('timeline')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('timeline')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="days_per_week">Days per week committed</label>
                            <input id="days_per_week" name="days_per_week" type="number" min="1" max="7"
                                   class="form-control @error('days_per_week') is-invalid @enderror"
                                   placeholder="1-7" value="{{ old('days_per_week') }}" required/>
                            @error('days_per_week')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @php
                            $obstOpts = ['Work','Family','Money','Time','School','Diet/Nutrition','Knowledge','Injury','No obstacles','Previous failures'];
                            $oldObst = old('obstacles', []);
                        @endphp
                        <div class="col-md-4">
                            <label class="form-label" for="obstacles">What obstacles might get in the way?</label>
                            <select id="obstacles" name="obstacles[]" multiple
                                    class="form-select @error('obstacles') is-invalid @enderror">
                                @foreach($obstOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldObst) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('obstacles')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('obstacles.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        @php
                            $feelOpts = ['Confident','Proud','Energized','Sense of accomplishment','Motivated'];
                            $oldFeel = old('feelings', []);
                        @endphp
                        <div class="col-md-4">
                            <label class="form-label" for="feelings">How will you feel when you achieve it?</label>
                            <select id="feelings" name="feelings[]" multiple
                                    class="form-select @error('feelings') is-invalid @enderror">
                                @foreach($feelOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldFeel) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('feelings')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('feelings.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Exercise History -->
            @php $expOpts = ['Novice','Intermediate','Advanced']; @endphp
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Exercise History</h2>
                </div>
                <div class="card-body  bg-white">
                    <div class="row g-4">

                        <div class="col-md-3">
                            <label class="form-label" for="experience_level">Experience level</label>
                            <select id="experience_level" name="experience_level"
                                    class="form-select @error('experience_level') is-invalid @enderror" required>
                                <option value="" disabled {{ old('experience_level') ? '' : 'selected' }}>Choose…
                                </option>
                                @foreach($expOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('experience_level')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('experience_level')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Worked with a trainer/coach?</label>
                            <div class="d-flex align-items-center gap-3 mt-1">
                                @foreach (['Yes','No'] as $yn)
                                    <div class="form-check">
                                        <input
                                            class="form-check-input @error('worked_with_trainer') is-invalid @enderror"
                                            type="radio" name="worked_with_trainer"
                                            id="trainer_{{ strtolower($yn) }}" value="{{ $yn }}"
                                            {{ old('worked_with_trainer')===$yn ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                               for="trainer_{{ strtolower($yn) }}">{{ $yn }}</label>
                                    </div>
                                @endforeach
                            </div>
                            @error('worked_with_trainer')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        @php $durOpts = ['<6 months of training experience','6 months – 2 years of training','2+ years of training']; @endphp
                        <div class="col-md-3">
                            <label class="form-label" for="exercise_duration">Exercise part of life</label>
                            <select id="exercise_duration" name="exercise_duration"
                                    class="form-select @error('exercise_duration') is-invalid @enderror" required>
                                <option value="" disabled {{ old('exercise_duration') ? '' : 'selected' }}>Choose…
                                </option>
                                @foreach($durOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('exercise_duration')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('exercise_duration')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @php $dlmOpts = ['Sometimes (1-2 days)','Often (3-4 days)','Frequently (5-7 days)']; @endphp
                        <div class="col-md-3">
                            <label class="form-label" for="days_last_month">Days/week last month</label>
                            <select id="days_last_month" name="days_last_month"
                                    class="form-select @error('days_last_month') is-invalid @enderror" required>
                                <option value="" disabled {{ old('days_last_month') ? '' : 'selected' }}>Choose…
                                </option>
                                @foreach($dlmOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('days_last_month')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('days_last_month')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Preferences & Interests -->
            @php
                $actOpts = ['Walking','Cardio','Strength Training','Running','Group Fitness','Yoga','Cycling','Pilates','Spa/Massage Therapy','Marial arts/boxing','Personal Training','Boutique Classes'];
                $oldActs = old('activities', []);
                $intOpts = ['Yoga','Marial arts/boxing','TRX','Stretching/Mobility','Swimming','Kettlebells','ViPR'];
                $oldInts = old('interests', []);
            @endphp
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Preferences & Interests</h2>
                </div>
                <div class="card-body  bg-white">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="activities">Physical activities you do weekly</label>
                            <select id="activities" name="activities[]" multiple
                                    class="form-select @error('activities') is-invalid @enderror">
                                @foreach($actOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldActs) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('activities')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('activities.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="interests">Training you’d like to learn</label>
                            <select id="interests" name="interests[]" multiple
                                    class="form-select @error('interests') is-invalid @enderror">
                                @foreach($intOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldInts) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('interests')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('interests.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lifestyle -->
            @php
                $dayOpts = ['Work - Sedentary/desk job','Commute','Work – travel/on the move','Meditation','Family/Children','School','Social events','Time to relax (books, TV)'];
                $oldDay = old('day_in_life', []);
            @endphp
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Lifestyle</h2>
                </div>
                <div class="card-body  bg-white">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="day_in_life">Day in life (check all that apply)</label>
                            <select id="day_in_life" name="day_in_life[]" multiple
                                    class="form-select @error('day_in_life') is-invalid @enderror">
                                @foreach($dayOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldDay) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('day_in_life')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('day_in_life.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-6 col-md-2">
                            <label class="form-label" for="nutrition_rating">Nutrition (1-10)</label>
                            <input type="number" class="form-control @error('nutrition_rating') is-invalid @enderror"
                                   id="nutrition_rating" name="nutrition_rating" min="1" max="10" step="1"
                                   placeholder="1-10" value="{{ old('nutrition_rating') }}"/>
                            @error('nutrition_rating')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-6 col-md-2">
                            <label class="form-label" for="sleep_rating">Sleep (1-10)</label>
                            <input type="number" class="form-control @error('sleep_rating') is-invalid @enderror"
                                   id="sleep_rating" name="sleep_rating" min="1" max="10" step="1"
                                   placeholder="1-10" value="{{ old('sleep_rating') }}"/>
                            @error('sleep_rating')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-6 col-md-2">
                            <label class="form-label" for="stress_rating">Stress (1-10)</label>
                            <input type="number" class="form-control @error('stress_rating') is-invalid @enderror"
                                   id="stress_rating" name="stress_rating" min="1" max="10" step="1"
                                   placeholder="1-10" value="{{ old('stress_rating') }}"/>
                            @error('stress_rating')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @php $prioOpts = ['Nutrition','Sleep','Stress']; @endphp
                        <div class="col-md-4">
                            <label class="form-label" for="priority_support">Which needs priority support?</label>
                            <select id="priority_support" name="priority_support"
                                    class="form-select @error('priority_support') is-invalid @enderror">
                                <option value="" disabled {{ old('priority_support') ? '' : 'selected' }}>Choose…
                                </option>
                                @foreach($prioOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ old('priority_support')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('priority_support')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Medical & Orthopedic -->
            @php
                $sympOpts = ['Chest discomfort with exertion','Unreasonable breathlessness','Dizziness','Fainting','Blackouts','Ankle swelling','Rapid or irregular heart rate','Burning or cramping sensation in lower legs when walking short distance','Known heart murmur','None'];
                $oldSymp = old('symptoms', []);
                $condOpts = ['Heart attack','Heart surgery','Cardiac catheterization','Pacemaker/implantable cardiac defibrillator/rhythm disturbance','Heart valve disease','Heart failure','Heart transplantation','Congenital heart disease','Diabetes','Renal Disease','None'];
                $oldCond = old('conditions', []);
                $oldOrtho = old('ortho_history');
                $oldMed   = old('medication');
                $oldCon   = old('contraindication');
            @endphp
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3">
                    <h2 class="h5 section-title mb-0">Medical & Orthopedic History</h2>
                </div>
                <div class="card-body  bg-white">
                    <div class="row g-4">

                        <div class="col-12">
                            <label class="form-label" for="symptoms">Recent signs/symptoms</label>
                            <select id="symptoms" name="symptoms[]" multiple
                                    class="form-select @error('symptoms') is-invalid @enderror">
                                @foreach($sympOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldSymp) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('symptoms')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('symptoms.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="conditions">Medical conditions</label>
                            <select id="conditions" name="conditions[]" multiple
                                    class="form-select @error('conditions') is-invalid @enderror">
                                @foreach($condOpts as $opt)
                                    <option
                                        value="{{ $opt }}" {{ in_array($opt, $oldCond) ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('conditions')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('conditions.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Any current/past injuries or surgeries?</label>
                            <div class="d-flex align-items-center gap-3 mt-1 mb-2">
                                @foreach (['Yes','No'] as $yn)
                                    <div class="form-check">
                                        <input class="form-check-input @error('ortho_history') is-invalid @enderror"
                                               type="radio" name="ortho_history" id="ortho_{{ strtolower($yn) }}"
                                               value="{{ $yn }}" {{ $oldOrtho===$yn ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                               for="ortho_{{ strtolower($yn) }}">{{ $yn }}</label>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Currently taking medications?</label>
                            <div class="d-flex align-items-center gap-3 mt-1 mb-2">
                                @foreach (['Yes','No'] as $yn)
                                    <div class="form-check">
                                        <input class="form-check-input @error('medication') is-invalid @enderror"
                                               type="radio" name="medication" id="med_{{ strtolower($yn) }}"
                                               value="{{ $yn }}" {{ $oldMed===$yn ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                               for="med_{{ strtolower($yn) }}">{{ $yn }}</label>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Any reason you should not do physical activity?</label>
                            <div class="d-flex align-items-center gap-3 mt-1 mb-2">
                                @foreach (['Yes','No'] as $yn)
                                    <div class="form-check">
                                        <input class="form-check-input @error('contraindication') is-invalid @enderror"
                                               type="radio" name="contraindication" id="con_{{ strtolower($yn) }}"
                                               value="{{ $yn }}" {{ $oldCon===$yn ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                               for="con_{{ strtolower($yn) }}">{{ $yn }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Resting Assessments -->
{{--            <div class="card mb-4 shadow-sm">--}}
{{--                <div class="card-header py-3">--}}
{{--                    <h2 class="h5 section-title mb-0">Resting Assessments</h2>--}}
{{--                </div>--}}
{{--                <div class="card-body  bg-white">--}}
{{--                    <div class="row g-4">--}}

{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="resting_hr">Resting HR</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" min="30" max="220"--}}
{{--                                       class="form-control @error('resting_hr') is-invalid @enderror"--}}
{{--                                       id="resting_hr" name="resting_hr" value="{{ old('resting_hr') }}"/>--}}
{{--                                <span class="input-group-text">bpm</span>--}}
{{--                                @error('resting_hr')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="est_max_hr">Estimated Max HR</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" class="form-control @error('est_max_hr') is-invalid @enderror"--}}
{{--                                       id="est_max_hr" name="est_max_hr" value="{{ old('est_max_hr') }}"/>--}}
{{--                                <span class="input-group-text">bpm</span>--}}
{{--                                @error('est_max_hr')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                            <div class="form-text">Auto: 220 − age</div>--}}
{{--                        </div>--}}

{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="bp_sys">Blood Pressure – Systolic</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" min="70" max="250"--}}
{{--                                       class="form-control @error('bp_sys') is-invalid @enderror"--}}
{{--                                       id="bp_sys" name="bp_sys" value="{{ old('bp_sys') }}"/>--}}
{{--                                <span class="input-group-text">mmHg</span>--}}
{{--                                @error('bp_sys')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="bp_dia">Blood Pressure – Diastolic</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" min="40" max="150"--}}
{{--                                       class="form-control @error('bp_dia') is-invalid @enderror"--}}
{{--                                       id="bp_dia" name="bp_dia" value="{{ old('bp_dia') }}"/>--}}
{{--                                <span class="input-group-text">mmHg</span>--}}
{{--                                @error('bp_dia')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <hr class="my-4"/>--}}

{{--                    <div class="row g-4">--}}
{{--                        @php--}}
{{--                            $metrics = [--}}
{{--                                ['smm','Skeletal Muscle Mass','kg'],--}}
{{--                                ['bfm','Body Fat Mass','kg'],--}}
{{--                                ['bfp','Body Fat %','%'],--}}
{{--                                ['lbm','Lean Body Mass','kg'],--}}
{{--                                ['dlm','Dry Lean Mass','kg'],--}}
{{--                                ['tbw','Total Body Water','kg'],--}}
{{--                                ['bmr','Basal Metabolic Rate','kcal'],--}}
{{--                            ];--}}
{{--                        @endphp--}}
{{--                        @foreach($metrics as [$id,$label,$unit])--}}
{{--                            <div class="col-md-3">--}}
{{--                                <label class="form-label" for="{{ $id }}">{{ $label }}</label>--}}
{{--                                <div class="input-group">--}}
{{--                                    <input type="number" step="{{ $id==='bmr' ? 1 : 0.1 }}"--}}
{{--                                           class="form-control @error($id) is-invalid @enderror"--}}
{{--                                           id="{{ $id }}" name="{{ $id }}" value="{{ old($id) }}"/>--}}
{{--                                    <span class="input-group-text">{{ $unit }}</span>--}}
{{--                                    @error($id)--}}
{{--                                    <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endforeach--}}
{{--                    </div>--}}

{{--                    <hr class="my-4"/>--}}

{{--                    <div class="row g-4">--}}
{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="chest_circ">Chest Circumference</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" step="0.1"--}}
{{--                                       class="form-control @error('chest_circ') is-invalid @enderror"--}}
{{--                                       id="chest_circ" name="chest_circ" value="{{ old('chest_circ') }}"/>--}}
{{--                                <span class="input-group-text">cm</span>--}}
{{--                                @error('chest_circ')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="waist_circ">Waist Circumference</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" step="0.1"--}}
{{--                                       class="form-control @error('waist_circ') is-invalid @enderror"--}}
{{--                                       id="waist_circ" name="waist_circ" value="{{ old('waist_circ') }}"/>--}}
{{--                                <span class="input-group-text">cm</span>--}}
{{--                                @error('waist_circ')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="hip_circ">Hip Circumference</label>--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="number" step="0.1"--}}
{{--                                       class="form-control @error('hip_circ') is-invalid @enderror"--}}
{{--                                       id="hip_circ" name="hip_circ" value="{{ old('hip_circ') }}"/>--}}
{{--                                <span class="input-group-text">cm</span>--}}
{{--                                @error('hip_circ')--}}
{{--                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-3">--}}
{{--                            <label class="form-label" for="whr">Waist-to-Hip Ratio</label>--}}
{{--                            <input type="text" class="form-control @error('whr') is-invalid @enderror"--}}
{{--                                   id="whr" name="whr" value="{{ old('whr') }}"/>--}}
{{--                            @error('whr')--}}
{{--                            <div class="invalid-feedback">{{ $message }}</div>@enderror--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <hr class="my-4"/>--}}

{{--                    @php--}}
{{--                        $skin = [--}}
{{--                            ['sk_triceps','Skinfold – Triceps'],--}}
{{--                            ['sk_abdomen','Skinfold – Abdomen'],--}}
{{--                            ['sk_suprailiac','Skinfold – Suprailiac'],--}}
{{--                            ['sk_midthigh','Skinfold – Mid-Thigh'],--}}
{{--                        ];--}}
{{--                    @endphp--}}
{{--                    <div class="row g-4">--}}
{{--                        @foreach($skin as [$id,$label])--}}
{{--                            <div class="col-md-2">--}}
{{--                                <label class="form-label" for="{{ $id }}">{{ $label }}</label>--}}
{{--                                <div class="input-group">--}}
{{--                                    <input type="number" step="0.1"--}}
{{--                                           class="form-control @error($id) is-invalid @enderror"--}}
{{--                                           id="{{ $id }}" name="{{ $id }}" value="{{ old($id) }}"/>--}}
{{--                                    <span class="input-group-text">mm</span>--}}
{{--                                    @error($id)--}}
{{--                                    <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endforeach--}}

{{--                        <div class="col-md-4">--}}
{{--                            <label class="form-label" for="sk_sum">Sum of Skin Folds</label>--}}
{{--                            <input type="number" step="0.1" class="form-control @error('sk_sum') is-invalid @enderror"--}}
{{--                                   id="sk_sum" name="sk_sum" value="{{ old('sk_sum') }}"/>--}}
{{--                            @error('sk_sum')--}}
{{--                            <div class="invalid-feedback d-block">{{ $message }}</div>@enderror--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

            <div class=" align-items-center mb-5">
                <button class="btn btn-primary w-100 px-auto py-2">Submit Assessment</button>
                <br><br>
                <small class="text-muted">By submitting, you confirm the provided information is accurate.</small>

            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        // Helper za Tom Select
        function ts(id, opts = {}) {
            return new TomSelect(id, Object.assign({
                plugins: ['remove_button'],
                create: false,
                persist: false,
                hideSelected: true,
                allowEmptyOption: true,
                maxOptions: 500,
                closeAfterSelect: false,
                dropdownParent: 'body',
                render: {
                    option: function (data, escape) {
                        return `<div>${escape(data.text)}</div>`;
                    }
                }
            }, opts));
        }

        // MULTISELECT polja
        ts('#goals', {maxItems: 4, placeholder: 'Select up to 4 goals'});
        ts('#obstacles', {maxItems: null, placeholder: 'Select obstacles'});
        ts('#feelings', {maxItems: null, placeholder: 'Select feelings'});
        ts('#activities', {maxItems: null, placeholder: 'Select weekly activities'});
        ts('#interests', {maxItems: null, placeholder: 'Select training interests'});
        ts('#day_in_life', {maxItems: null, placeholder: 'Select what applies'});
        ts('#symptoms', {maxItems: null, placeholder: 'Select symptoms'});
        ts('#conditions', {maxItems: null, placeholder: 'Select conditions'});
    </script>
@endsection




