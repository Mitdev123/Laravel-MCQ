@extends('layouts.student')

@section('title', 'Examination Result')

@section('content')

<div class="container py-5">

    {{-- Result Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center p-5">

            <div class="mb-3">
                <span class="badge bg-success fs-6 px-4 py-2">
                    Examination Submitted
                </span>
            </div>

            <h2 class="fw-bold mb-2">
                Congratulations!
            </h2>

            <p class="text-muted">
                Your examination has been successfully submitted.
            </p>

            <h1 class="display-3 fw-bold text-primary">
                {{ number_format($attempt->obtained_marks ?? 0, 2) }}
            </h1>

            <p class="text-muted">Obtained Marks</p>

            <h5>
                {{ $attempt->exam->title ?? 'Examination' }}
            </h5>

        </div>
    </div>

    {{-- Result Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h3 class="text-success fw-bold">
                    {{ $attempt->correct_answers ?? 0 }}
                </h3>
                <small class="text-muted">Correct</small>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h3 class="text-danger fw-bold">
                    {{ $attempt->wrong_answers ?? 0 }}
                </h3>
                <small class="text-muted">Wrong</small>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h3 class="text-warning fw-bold">
                    {{ $attempt->unanswered ?? 0 }}
                </h3>
                <small class="text-muted">Unanswered</small>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h3 class="text-primary fw-bold">
                    {{ $attempt->answers->count() }}
                </h3>
                <small class="text-muted">Total Questions</small>
            </div>
        </div>

    </div>

    {{-- Question Review --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 p-4">
            <h4 class="fw-bold mb-0">Answer Review</h4>
        </div>

        <div class="card-body p-4">

            @foreach($attempt->answers as $index => $answer)

                <div class="border rounded-3 p-3 mb-3">

                    <h6 class="fw-bold">
                        Question {{ $index + 1 }}
                    </h6>

                    <p>
                        {{ $answer->question->question }}
                    </p>

                    <p class="mb-1">
                        <strong>Your Answer:</strong>

                        @php
                            $selectedOption = $answer->question->options
                                ->firstWhere('id', (int) $answer->selected_answer);
                        @endphp

                        {{ $selectedOption->option_text ?? 'Not Answered' }}
                    </p>

                    <p class="mb-1">
                        <strong>Correct Answer:</strong>

                        @php
                            $correctOption = $answer->question->options
                                ->firstWhere('is_correct', true);
                        @endphp

                        {{ $correctOption->option_text ?? 'Not Available' }}
                    </p>

                    @if($answer->is_correct)
                        <span class="badge bg-success">Correct</span>
                    @elseif($answer->selected_answer)
                        <span class="badge bg-danger">Incorrect</span>
                    @else
                        <span class="badge bg-warning text-dark">Unanswered</span>
                    @endif

                </div>

            @endforeach

        </div>
    </div>

    {{-- Navigation --}}
    <div class="text-center">

        <a href="{{ route('student.results.index') }}"
           class="btn btn-primary btn-lg rounded-3 px-4">
            View All Results
        </a>

        <a href="{{ route('student.dashboard') }}"
           class="btn btn-outline-secondary btn-lg rounded-3 px-4 ms-2">
            Dashboard
        </a>

    </div>

</div>

@endsection
