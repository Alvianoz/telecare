@extends('layouts.authenticated')

@section('title', 'Depression Scale — PHQ-9')

@push('styles')
<style>
    /* Option card states */
    .option-card {
        cursor: pointer;
        transition: all 0.25s ease;
        border: 1px solid var(--glass-light-bdr);
        background: var(--glass-light-bg);
        border-radius: 14px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        position: relative;
        overflow: hidden;
    }

    .option-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(139,92,246,0.15), rgba(167,139,250,0.1));
        opacity: 0;
        transition: opacity 0.25s;
    }

    .option-card.selected {
        border-color: rgba(139, 92, 246, 0.7);
        background: rgba(139, 92, 246, 0.12);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), 0 4px 20px rgba(139, 92, 246, 0.1);
    }

    .option-card.selected::before { opacity: 1; }

    .option-card:hover:not(.selected) {
        border-color: rgba(139, 92, 246, 0.4);
        background: rgba(139, 92, 246, 0.07);
    }

    .option-radio {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid var(--glass-light-bdr);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        position: relative;
        z-index: 1;
    }

    .option-card.selected .option-radio {
        border-color: #8B5CF6;
        background: #8B5CF6;
    }

    .option-radio-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: white;
        opacity: 0;
        transform: scale(0);
        transition: all 0.2s;
    }

    .option-card.selected .option-radio-dot {
        opacity: 1;
        transform: scale(1);
    }

    /* Question slide transitions */
    .question-slide {
        display: none;
        animation: slideIn 0.4s ease forwards;
    }

    .question-slide.active {
        display: block;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(30px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideOut {
        from { opacity: 1; transform: translateX(0); }
        to   { opacity: 0; transform: translateX(-30px); }
    }

    /* Progress bar fill */
    #progressBar {
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Result reveal */
    #resultPanel {
        display: none;
        animation: fadeInUp 0.6s ease forwards;
    }

    /* Score meter */
    .score-meter-fill {
        transition: width 1.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Warning card pulsing border for high scores */
    .warning-pulse {
        animation: warningPulse 2.5s ease-in-out infinite;
    }

    @keyframes warningPulse {
        0%, 100% { border-color: rgba(239, 68, 68, 0.3); }
        50%       { border-color: rgba(239, 68, 68, 0.7); }
    }
</style>
@endpush

@section('page-content')
<div class="max-w-2xl mx-auto space-y-6 scroll-fade">

    <!-- Back + Header -->
    <div class="flex items-center gap-3">
        <a href="/mental-health"
            class="w-9 h-9 rounded-xl glass-light flex items-center justify-center text-gray-400 hover:text-secondary transition-colors flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <p class="text-xs text-gray-500 font-medium tracking-wider uppercase">UCLA Assessment</p>
            <h1 class="font-display text-2xl font-700 text-white">Loneliness <span class="gradient-text">Scale</span></h1>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="glass rounded-2xl px-6 py-4">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-gray-500 font-medium">Progress</span>
            <span class="text-xs font-display font-700 text-secondary" id="progressLabel">Question 1 of 19</span>
        </div>
        <div class="h-2 bg-white/10 rounded-full overflow-hidden">
            <div id="progressBar"
                class="h-full rounded-full bg-gradient-to-r from-primary to-accent-pink"
                style="width: 11.1%">
            </div>
        </div>

        <!-- Step dots -->
        <div class="flex gap-1.5 mt-3 justify-center">
            @for($i = 1; $i <= 19; $i++)
            <div class="question-dot w-2 h-2 rounded-full transition-all duration-300 {{ $i === 1 ? 'bg-secondary scale-110' : 'bg-white/15' }}"
                data-step="{{ $i }}"></div>
            @endfor
        </div>
    </div>

    <!-- Intro Card (shown before Q1 on first load) -->
    <div id="introCard" class="glass rounded-2xl p-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary/30 to-secondary/20 flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="font-display text-xl font-700 text-white mb-2">About this assessment</h2>
        <p class="text-gray-500 text-sm leading-relaxed mb-2">
            Over the <strong class="text-gray-400">last 2 weeks</strong>, how often have you been bothered by the following problems?
        </p>
        <div class="text-gray-600 text-xs mb-6 space-y-2">
            <p>
                This assessment consists of <strong>two parts</strong> with different scoring directions:
            </p>
            <ul class="text-left list-disc list-inside ml-4">
                <li><strong>Part 1 (Questions 1–9):</strong> Select how suitable each statement is for you. Scoring: <span class="text-white">1 = Very suitable</span>, <span class="text-white">2 = Suitable</span>, <span class="text-white">3 = Not suitable</span>, <span class="text-white">4 = Very not suitable</span>. <span class="text-gray-400">(Lower scores indicate less loneliness.)</span></li>
                <li><strong>Part 2 (Questions 10–19):</strong> The scoring is reversed. Scoring: <span class="text-white">4 = Very suitable</span>, <span class="text-white">3 = Suitable</span>, <span class="text-white">2 = Not suitable</span>, <span class="text-white">1 = Very not suitable</span>. <span class="text-gray-400">(Higher scores on these questions indicate less loneliness.)</span></li>
            </ul>
            <p>
                This is a clinical screening tool (UCLA) with a Cronbach's alpha of 0.936 and validity of 0.508. Your answers are private and used only for your personal health insights.
            </p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs mb-6">
            @foreach(['1 – Very suitable', '2 – Suitable', '3 – Not suitable', '4 – Very not suitable'] as $idx => $label)
            <div class="glass-light rounded-xl p-2.5 text-center">
                <span class="font-display font-700 text-white text-sm block mb-0.5">{{ $idx + 1 }}</span>
                <span class="text-gray-500" style="white-space: pre-line">{{ $label }}</span>
            </div>
            @endforeach
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs mb-6">
            @foreach(['4 – Very suitable', '3 – Suitable', '2 – Not suitable', '1 – Very not suitable'] as $idx => $label)
            <div class="glass-light rounded-xl p-2.5 text-center">
                <span class="font-display font-700 text-white text-sm block mb-0.5">{{ 4 - $idx }}</span>
                <span class="text-gray-500" style="white-space: pre-line">{{ $label }}</span>
            </div>
            @endforeach
        </div>
        <button onclick="startAssessment()" class="btn-primary text-white font-display font-600 px-8 py-3 rounded-xl relative z-10">
            Begin Assessment
        </button>
    </div>

    <!-- Questions Container -->
    <div id="questionsContainer" class="hidden">
        @php
        $questions = [
            [
                'q'    => 'How often do you feel like you are on par with the people around you?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like you are part of a friendship group?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel compatible with other people?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel sociable and friendly?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel close to other people?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like you get friendship when you want it?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like people understand you?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like there is someone you can talk to?',
                'hint' => '-',
            ],



            // part 2 (reverse scoring)
            [
                'q'    => 'How often do you feel that there is someone you can rely on?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like you lack friends/companions/friendships?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like you have no one you can rely on?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel alone?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel distant from people?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel left out?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like your relationships with other people are meaningless?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel that no one really understands you?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel alienated from other people?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel embarrassed?',
                'hint' => '-',
            ],
            [
                'q'    => 'How often do you feel like the people around you aren\'t really there for you?',
                'hint' => '-',
            ],
        ];

        $options = [
            $options_part1 = [
                ['value' => 1, 'label' => 'Very suitable'],
                ['value' => 2, 'label' => 'Suitable'],
                ['value' => 3, 'label' => 'Not suitable'],
                ['value' => 4, 'label' => 'Very not suitable'],
            ],
            $options_part2 = [
                ['value' => 4, 'label' => 'Very suitable'],
                ['value' => 3, 'label' => 'Suitable'],
                ['value' => 2, 'label' => 'Not suitable'],
                ['value' => 1, 'label' => 'Very not suitable'],
            ]
        ];
        @endphp

        @foreach($questions as $qi => $question)
        <div class="question-slide {{ $qi === 0 ? 'active' : '' }}" data-index="{{ $qi }}" id="question-{{ $qi }}">
            <div class="glass rounded-2xl p-6 md:p-8">

                @if(!empty($question['sensitive']))
                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-accent-red/10 border border-accent-red/20 mb-5">
                    <svg class="w-4 h-4 text-accent-red flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4 4 0 000 6.364L12 20.364l7.682-7.682a4 4 0 00-6.364-6.364L12 7.636l-1.318-1.318a4 4 0 00-6.364 0z" />
                    </svg>
                    <p class="text-xs text-accent-red/80 leading-relaxed">
                        This question addresses a sensitive topic. If you are in crisis or need immediate support,
                        please reach out to a mental health professional or crisis line right away.
                    </p>
                </div>
                @endif

                <!-- Question number badge -->
                <div class="flex items-center gap-3 mb-5">
                    <span class="font-display text-4xl font-800 gradient-text opacity-30 leading-none">{{ str_pad($qi + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="flex-1 h-px bg-gradient-to-r from-primary/30 to-transparent"></div>
                </div>

                <h2 class="font-display text-lg md:text-xl font-700 text-white mb-2 leading-snug">
                    {{ $question['q'] }}
                </h2>

                @if(!empty($question['hint']))
                <p class="text-gray-500 text-xs mb-6 leading-relaxed italic">{{ $question['hint'] }}</p>
                @endif

                <!-- Options -->
                <div class="space-y-3" id="options-{{ $qi }}">
                    @if($qi < 9)
                        @foreach($options_part1 as $opt)
                        <div class="option-card"
                            onclick="selectOption({{ $qi }}, {{ $opt['value'] }}, this)"
                            data-value="{{ $opt['value'] }}">
                            <div class="option-radio">
                                <div class="option-radio-dot"></div>
                            </div>
                            <div class="flex-1 relative z-10">
                                <span class="text-sm font-medium text-white">{{ $opt['label'] }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ $opt['sub'] ?? '' }}</span>
                            </div>
                            <span class="text-xs font-display font-700 text-gray-600 relative z-10">{{ $opt['value'] }}</span>
                        </div>
                        @endforeach
                    @else
                        @foreach($options_part2 as $opt)
                        <div class="option-card"
                            onclick="selectOption({{ $qi }}, {{ $opt['value'] }}, this)"
                            data-value="{{ $opt['value'] }}">
                            <div class="option-radio">
                                <div class="option-radio-dot"></div>
                            </div>
                            <div class="flex-1 relative z-10">
                                <span class="text-sm font-medium text-white">{{ $opt['label'] }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ $opt['sub'] ?? '' }}</span>
                            </div>
                            <span class="text-xs font-display font-700 text-gray-600 relative z-10">{{ $opt['value'] }}</span>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex gap-3 mt-4">
                @if($qi > 0)
                <button onclick="goTo({{ $qi - 1 }})"
                    class="flex-1 glass-light py-3 rounded-xl text-gray-400 hover:text-white text-sm font-medium transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Previous
                </button>
                @endif

                @if($qi < 18)
                <button id="nextBtn-{{ $qi }}" onclick="goTo({{ $qi + 1 }})"
                    class="flex-1 btn-primary py-3 rounded-xl text-white text-sm font-medium relative z-10 flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed"
                    disabled>
                    Next
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                @else
                <button id="nextBtn-{{ $qi }}" onclick="submitAssessment()"
                    class="flex-1 btn-primary py-3 rounded-xl text-white text-sm font-medium relative z-10 flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed"
                    disabled>
                    See My Results
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Result Panel -->
    <div id="resultPanel" class="space-y-5">

        <!-- Score Card -->
        <div class="glass rounded-2xl p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20 pointer-events-none"
                style="background: radial-gradient(ellipse at 50% 0%, rgba(139,92,246,0.6) 0%, transparent 60%)"></div>

            <div class="relative z-10">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-4">Your UCLA Score</p>

                <!-- Animated score number -->
                <div class="font-display text-7xl font-800 gradient-text mb-1" id="finalScore">0</div>
                <p class="text-gray-500 text-sm mb-1">loneliness rate out of 100</p>
                <p class="font-display text-xl font-700 text-white mt-3" id="finalLevel">—</p>
                <p class="text-gray-500 text-sm mt-1" id="finalDesc">—</p>

                <!-- Score meter -->
                <div class="mt-6 h-3 bg-white/10 rounded-full overflow-hidden">
                    <div id="scoreMeter" class="score-meter-fill h-full rounded-full" style="width: 0%"></div>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-xs text-gray-600">0</span>
                    <span class="text-xs text-gray-600">19</span>
                </div>
            </div>
        </div>

        <!-- Severity breakdown -->
        <div class="glass rounded-2xl p-6" id="breakdownCard">
            <h3 class="font-display font-600 text-white mb-4">Score Interpretation</h3>
            <div class="space-y-3">
                @foreach([
                    ['range' => '0–4',  'level' => 'Minimal or No Loneliness',     'color' => 'bg-green-400',    'threshold' => 4],
                    ['range' => '5–9',  'level' => 'Mild Loneliness',               'color' => 'bg-secondary',    'threshold' => 9],
                    ['range' => '10–14','level' => 'Moderate Loneliness',            'color' => 'bg-accent-amber', 'threshold' => 14],
                    ['range' => '15–19','level' => 'Moderately Severe Loneliness',   'color' => 'bg-accent-red',   'threshold' => 19],
                    ['range' => '20–27','level' => 'Severe Loneliness',              'color' => 'bg-red-800',      'threshold' => 27],
                ] as $row)
                <div class="flex items-center gap-3 p-3 rounded-xl breakdown-row transition-all duration-300" data-threshold="{{ $row['threshold'] }}">
                    <span class="w-2.5 h-2.5 rounded-full {{ $row['color'] }} flex-shrink-0"></span>
                    <span class="text-xs font-display font-700 text-gray-500 w-10">{{ $row['range'] }}</span>
                    <span class="text-sm text-gray-400 flex-1">{{ $row['level'] }}</span>
                    <svg class="check-icon w-4 h-4 text-secondary opacity-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recommendation -->
        <div class="glass rounded-2xl p-6" id="recommendCard">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="font-display font-600 text-white">Recommendation</h3>
            </div>
            <p class="text-gray-400 text-sm leading-relaxed" id="recommendation">—</p>
        </div>

        <!-- Crisis warning (shown only for score >= 1 on Q9) -->
        <div id="crisisCard" class="hidden glass rounded-2xl p-5 warning-pulse" style="border-color: rgba(239,68,68,0.3)">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-accent-red flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="text-accent-red font-medium text-sm mb-1">Please seek support</p>
                    <p class="text-gray-400 text-xs leading-relaxed">
                        Your response to question 9 indicates you may be having thoughts of self-harm.
                        Please speak with a mental health professional or contact a crisis line immediately.
                        You are not alone — help is available.
                    </p>
                    <a href="/consultation" class="btn-primary mt-3 inline-flex items-center gap-2 text-white text-xs px-4 py-2 rounded-lg relative z-10">
                        Talk to a Doctor Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
            <button onclick="retakeAssessment()"
                class="flex-1 glass-light py-3 rounded-xl text-gray-400 hover:text-white text-sm font-medium transition-colors">
                Retake
            </button>
            <a href="/mental-health"
                class="flex-1 btn-primary py-3 rounded-xl text-white text-sm font-medium text-center relative z-10">
                Back to Mental Health
            </a>
        </div>

        <!-- Disclaimer -->
        <p class="text-center text-xs text-gray-600 leading-relaxed pb-4">
            This assessment is a screening tool only and does not constitute a medical diagnosis.
            Please consult a qualified mental health professional for a full evaluation.
        </p>
    </div>

</div>
@endsection

@push('scripts')
<script>
const TOTAL = 19;
let answers  = new Array(TOTAL).fill(null);
let currentQ = 0;

function startAssessment() {
    document.getElementById('introCard').style.display = 'none';
    document.getElementById('questionsContainer').classList.remove('hidden');
    showQuestion(0);
}

function showQuestion(index) {
    document.querySelectorAll('.question-slide').forEach(el => el.classList.remove('active'));
    const target = document.getElementById('question-' + index);
    if (target) target.classList.add('active');
    currentQ = index;
    updateProgress();
}

function selectOption(qIndex, value, el) {
    // Deselect all in this question
    document.querySelectorAll('#options-' + qIndex + ' .option-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    answers[qIndex] = value;

    // Enable next/submit button
    const btn = document.getElementById('nextBtn-' + qIndex);
    if (btn) btn.disabled = false;
}

function goTo(index) {
    if (index < 0 || index >= TOTAL) return;
    showQuestion(index);
}

function updateProgress() {
    const pct = ((currentQ + 1) / TOTAL * 100).toFixed(1);
    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressLabel').textContent = 'Question ' + (currentQ + 1) + ' of ' + TOTAL;

    document.querySelectorAll('.question-dot').forEach((dot, i) => {
        dot.classList.remove('bg-secondary', 'bg-white/15', 'bg-primary/50', 'scale-110');
        if (i < currentQ) {
            dot.classList.add('bg-primary/50');
        } else if (i === currentQ) {
            dot.classList.add('bg-secondary', 'scale-110');
        } else {
            dot.classList.add('bg-white/15');
        }
    });
}

function submitAssessment() {
    const total = answers.reduce((sum, v) => sum + (v ?? 0), 0);
    const q9    = answers[8] ?? 0;

    // Determine level
    let level, desc, recommend, meterColor;

    if (total <= 33.25) {
        level       = 'Minimal or No Loneliness';
        desc        = 'Your responses suggest little to no loneliness symptoms at this time.';
        recommend   = 'Continue your current healthy habits. Regular check-ins every few weeks will help you stay on top of your mental wellbeing.';
        meterColor  = 'linear-gradient(to right, #22c55e, #4ade80)';
    } else if (total <= 42.75) {
        level       = 'Mild Loneliness';
        desc        = 'Some symptoms of loneliness are present but may not significantly impact daily functioning.';
        recommend   = 'Consider lifestyle adjustments: regular exercise, consistent sleep, and social connection. Talking to a counselor or using guided mindfulness tools can be beneficial.';
        meterColor  = 'linear-gradient(to right, #8B5CF6, #A78BFA)';
    } else if (total <= 52.5) {
        level       = 'Moderate Loneliness';
        desc        = 'Moderate Loneliness symptoms are present and may be affecting your daily life.';
        recommend   = 'We recommend speaking with a mental health professional. A therapist or counselor can provide structured support and, if needed, discuss treatment options.';
        meterColor  = 'linear-gradient(to right, #FBBF24, #EF4444)';
    } else if (total <= 61.75) {
        level       = 'Moderately Severe Loneliness';
        desc        = 'Significant depressive symptoms are present and are likely impacting your quality of life.';
        recommend   = 'Please consult a mental health professional or your doctor as soon as possible. Active treatment — including therapy, medication, or a combination — is usually recommended at this level.';
        meterColor  = 'linear-gradient(to right, #EF4444, #F472B6)';
    } else {
        level       = 'Severe Loneliness';
        desc        = 'Severe depressive symptoms are present. This requires prompt professional attention.';
        recommend   = 'Please seek professional help immediately. Contact your doctor, a psychiatrist, or a crisis support line today. Severe loneliness is treatable — you do not have to face this alone.';
        meterColor  = 'linear-gradient(to right, #7f1d1d, #EF4444)';
    }

    // Hide questions, show results
    document.getElementById('questionsContainer').style.display = 'none';
    document.getElementById('progressBar').style.width = '100%';
    document.getElementById('progressLabel').textContent = 'Complete';

    const panel = document.getElementById('resultPanel');
    panel.style.display = 'block';

    // Animate score counter
    let count = 0;
    const scoreEl = document.getElementById('finalScore');
    const ticker = setInterval(() => {
        count++;
        scoreEl.textContent = count;
        if (count >= total) clearInterval(ticker);
    }, 60);

    document.getElementById('finalLevel').textContent = level;
    document.getElementById('finalDesc').textContent  = desc;
    document.getElementById('recommendation').textContent = recommend;

    // Animate meter
    setTimeout(() => {
        const meter = document.getElementById('scoreMeter');
        meter.style.width = ((total / 27) * 100) + '%';
        meter.style.background = meterColor;
    }, 300);

    // Highlight active breakdown row
    setTimeout(() => {
        document.querySelectorAll('.breakdown-row').forEach(row => {
            const threshold = parseInt(row.dataset.threshold);
            if (total <= threshold) {
                const previousRows = [...document.querySelectorAll('.breakdown-row')];
                const idx = previousRows.indexOf(row);
                if (idx === 0 || total > parseInt(previousRows[idx-1]?.dataset.threshold ?? -1)) {
                    row.style.background = 'rgba(139,92,246,0.12)';
                    row.style.borderRadius = '12px';
                    row.querySelector('.check-icon').style.opacity = '1';
                    row.querySelector('.text-gray-400').style.color = 'var(--text-primary)';
                }
            }
        });
    }, 800);

    // Show crisis card if Q9 answered with >= 1
    if (q9 >= 1) {
        document.getElementById('crisisCard').classList.remove('hidden');
    }

    // Scroll to results
    setTimeout(() => panel.scrollIntoView({ behavior: 'smooth', block: 'start' }), 200);
}

function retakeAssessment() {
    answers  = new Array(TOTAL).fill(null);
    currentQ = 0;

    // Reset all option selections
    document.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
    document.querySelectorAll('[id^="nextBtn-"]').forEach(btn => btn.disabled = true);

    // Reset result panel
    document.getElementById('resultPanel').style.display = 'none';
    document.getElementById('crisisCard').classList.add('hidden');
    document.getElementById('finalScore').textContent = '0';
    document.getElementById('scoreMeter').style.width = '0%';
    document.querySelectorAll('.breakdown-row').forEach(row => {
        row.style.background = '';
        row.querySelector('.check-icon').style.opacity = '0';
        row.querySelector('.text-gray-400').style.color = '';
    });

    // Show intro
    document.getElementById('introCard').style.display = 'block';
    document.getElementById('questionsContainer').style.display = '';
    document.getElementById('questionsContainer').classList.add('hidden');
    updateProgress();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
@endpush