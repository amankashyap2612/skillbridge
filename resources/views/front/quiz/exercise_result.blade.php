<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Result Analysis | Valient</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
        }

        body { 
            background: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1e293b;
        }

        /* Result Card Styling */
        .result-card {
            border-radius: 24px;
            border: none;
            background: var(--glass-bg);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            backdrop-filter: blur(10px);
        }

        .summary-stat-card {
            padding: 1.5rem;
            border-radius: 18px;
            transition: transform 0.2s ease;
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .summary-stat-card:hover {
            transform: translateY(-5px);
        }

        /* Button Styling */
        .btn-action {
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-retest {
            background: var(--primary-gradient);
            color: white;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.3);
        }

        .btn-retest:hover {
            box-shadow: 0 20px 25px -5px rgba(13, 110, 253, 0.4);
            transform: scale(1.02);
            color: white;
        }

        .btn-back {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        /* Tabs Styling */
        .nav-pills .nav-link {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #64748b;
            background: white;
            border: 1px solid #e2e8f0;
            margin: 0 5px;
        }

        .nav-pills .nav-link.active.btn-all { background: #0f172a; color: white; border: none; }
        .nav-pills .nav-link.active.btn-correct { background: #10b981; color: white; border: none; }
        .nav-pills .nav-link.active.btn-wrong { background: #ef4444; color: white; border: none; }

        /* Question Item */
        .question-item {
            border-radius: 20px;
            background: white;
            border: 1px solid #f1f5f9;
            margin-bottom: 20px;
            transition: all 0.2s;
        }

        .correct-border { border-left: 6px solid #10b981; }
        .wrong-border { border-left: 6px solid #ef4444; }

        .ans-box {
            padding: 15px;
            border-radius: 12px;
            margin-top: 12px;
        }

        .user-ans { background: #f8fafc; border: 1px solid #e2e8f0; }
        .correct-ans { background: #ecfdf5; color: #065f46; border: 1px solid #d1fae5; }

        .badge-status {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

@php
    $userAnswers = is_array($attempt->answers) ? $attempt->answers : json_decode($attempt->answers, true);
    $questions = \App\Models\Question::whereIn('id', array_keys($userAnswers))->get()->keyBy('id');
@endphp

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ url('/dashboard') }}" class="btn btn-action btn-back shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                </a>
                <div class="text-end">
                    <span class="text-muted d-block small">Exam Date</span>
                    <span class="fw-bold">{{ date('M d, Y') }}</span>
                </div>
            </div>

            <div class="card result-card mb-5">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-5">
                        <h2 class="fw-800 text-dark mb-1">Result Analysis</h2>
                        <p class="text-muted">Here is a detailed breakdown of your performance</p>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-3 col-6">
                            <div class="summary-stat-card bg-light">
                                <i class="fa-solid fa-layer-group text-primary mb-2 fs-4"></i>
                                <h3 class="fw-bold mb-0">{{ $attempt->total_questions }}</h3>
                                <small class="text-muted fw-semibold">Total Tasks</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-stat-card" style="background: #f0fdf4;">
                                <i class="fa-solid fa-circle-check text-success mb-2 fs-4"></i>
                                <h3 class="text-success fw-bold mb-0">{{ $attempt->correct }}</h3>
                                <small class="text-muted fw-semibold">Correct</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-stat-card" style="background: #fef2f2;">
                                <i class="fa-solid fa-circle-xmark text-danger mb-2 fs-4"></i>
                                <h3 class="text-danger fw-bold mb-0">{{ $attempt->wrong }}</h3>
                                <small class="text-muted fw-semibold">Incorrect</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-stat-card" style="background: #eff6ff;">
                                <i class="fa-solid fa-bolt text-primary mb-2 fs-4"></i>
                                <h3 class="text-primary fw-bold mb-0">{{ $attempt->accuracy }}%</h3>
                                <small class="text-muted fw-semibold">Accuracy</small>
                            </div>
                        </div>
                    </div>

                    <div class="text-center p-4 rounded-4" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                        <h5 class="fw-bold mb-3">Want to improve your score?</h5>
                        <div class="d-flex justify-content-center gap-3">
                            {{-- <a href="{{ route('exam.retest', $attempt->exam_id) }}" class="btn btn-action btn-retest">
                                <i class="fa-solid fa-rotate-right"></i> Retake Examination
                            </a> --}}
                            <a href="#" class="btn btn-action btn-retest">
                                <i class="fa-solid fa-rotate-right"></i> Retake Examination
                            </a>
                            <button onclick="window.print()" class="btn btn-action btn-back border">
                                <i class="fa-solid fa-download"></i> Download Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h4 class="fw-bold mb-4">Question Breakdown</h4>
                <ul class="nav nav-pills mb-4">
                    <li class="nav-item">
                        <button class="nav-link active btn-all" data-bs-toggle="pill" data-bs-target="#all">All Questions</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link btn-correct" data-bs-toggle="pill" data-bs-target="#correct">Correct</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link btn-wrong" data-bs-toggle="pill" data-bs-target="#wrong">Incorrect</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content pb-5">
                <div class="tab-pane fade show active" id="all">
                    @foreach($userAnswers as $q_id => $user_ans)
                        @php
                            $q = $questions[$q_id] ?? null;
                            $isCorrect = ($q && trim($q->answer) === trim($user_ans));
                        @endphp
                        <div class="question-item p-4 shadow-sm {{ $isCorrect ? 'correct-border' : 'wrong-border' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="fw-bold fs-5 pe-3">
                                    <span class="text-muted me-2">#{{ $loop->iteration }}</span>
                                    {{ $q->question ?? 'Question missing' }}
                                </h6>
                                <span class="badge-status {{ $isCorrect ? 'text-success bg-success-subtle' : 'text-danger bg-danger-subtle' }}">
                                    {{ $isCorrect ? 'Correct' : 'Incorrect' }}
                                </span>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="ans-box user-ans">
                                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Your Choice</small>
                                        <div class="fw-bold mt-1 text-dark">{{ $user_ans ?? 'Not Attempted' }}</div>
                                    </div>
                                </div>
                                @if(!$isCorrect)
                                <div class="col-md-6">
                                    <div class="ans-box correct-ans">
                                        <small class="fw-bold text-uppercase" style="font-size: 0.65rem; color: #065f46;">Correct Solution</small>
                                        <div class="fw-bold mt-1">{{ $q->answer ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- ===== CORRECT ONLY ===== --}}
                <div class="tab-pane fade" id="correct">
                    @php $hasCorrect = false; @endphp
                    @foreach($userAnswers as $q_id => $user_ans)
                        @php
                            $q = $questions[$q_id] ?? null;
                            $isCorrect = ($q && trim($q->answer) === trim($user_ans));
                        @endphp

                        @if($isCorrect)
                            @php $hasCorrect = true; @endphp
                            <div class="question-item p-4 shadow-sm correct-border">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="fw-bold fs-5 pe-3">
                                        <span class="text-muted me-2">#{{ $loop->iteration }}</span>
                                        {{ $q->question ?? 'Question missing' }}
                                    </h6>
                                    <span class="badge-status text-success bg-success-subtle">
                                        <i class="fa-solid fa-check me-1"></i> Correct
                                    </span>
                                </div>

                                <div class="ans-box correct-ans mt-3">
                                    <small class="fw-bold text-uppercase" style="font-size: 0.65rem;">Your Correct Answer</small>
                                    <div class="fw-bold mt-1">{{ $user_ans }}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    @if(!$hasCorrect)
                        <div class="text-center p-5 bg-white rounded-4 border">
                            <i class="fa-solid fa-face-frown fs-1 text-muted mb-3"></i>
                            <p class="text-muted">No correct answers found in this attempt.</p>
                        </div>
                    @endif
                </div>

                {{-- ===== WRONG ONLY ===== --}}
                <div class="tab-pane fade" id="wrong">
                    @php $hasWrong = false; @endphp
                    @foreach($userAnswers as $q_id => $user_ans)
                        @php
                            $q = $questions[$q_id] ?? null;
                            $isCorrect = ($q && trim($q->answer) === trim($user_ans));
                        @endphp

                        @if(!$isCorrect)
                            @php $hasWrong = true; @endphp
                            <div class="question-item p-4 shadow-sm wrong-border">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="fw-bold fs-5 pe-3">
                                        <span class="text-muted me-2">#{{ $loop->iteration }}</span>
                                        {{ $q->question ?? 'Question missing' }}
                                    </h6>
                                    <span class="badge-status text-danger bg-danger-subtle">
                                        <i class="fa-solid fa-xmark me-1"></i> Incorrect
                                    </span>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="ans-box user-ans">
                                            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Your Choice</small>
                                            <div class="fw-bold mt-1 text-danger">{{ $user_ans ?? 'Skipped' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ans-box correct-ans">
                                            <small class="fw-bold text-uppercase" style="font-size: 0.65rem; color: #065f46;">Correct Solution</small>
                                            <div class="fw-bold mt-1">{{ $q->answer ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    @if(!$hasWrong)
                        <div class="text-center p-5 bg-white rounded-4 border">
                            <i class="fa-solid fa-face-smile-beam fs-1 text-success mb-3"></i>
                            <h5 class="fw-bold">Perfect Score!</h5>
                            <p class="text-muted">Congratulations, you didn't get any questions wrong.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>