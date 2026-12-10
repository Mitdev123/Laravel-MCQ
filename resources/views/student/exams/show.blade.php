@extends('layouts.student')

@section('title', 'Start Examination')

@section('content')

<div class="container py-4">

    {{-- Exam Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-primary">
                    {{ ucfirst($attempt->status) }}
                </span>

                <span class="text-muted">
                    Examination #{{ $attempt->id }}
                </span>
            </div>

            <h2 class="fw-bold mb-2">
                {{ $attempt->exam->title }}
            </h2>

            <p class="text-muted mb-0">
                Subject:
                {{ $attempt->exam->subject->name ?? 'N/A' }}
            </p>

        </div>
    </div>

    {{-- Exam Information --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <small class="text-muted">Total Questions</small>
                    <h4 class="fw-bold">
                        {{ $attempt->answers->count() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <small class="text-muted">Duration</small>
                    <h4 class="fw-bold">
                        {{ $attempt->exam->duration
                            ? $attempt->exam->duration . ' Minutes'
                            : 'Unlimited' }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <small class="text-muted">Started At</small>
                    <h5 class="fw-bold">
                        {{ $attempt->started_at?->format('h:i A') }}
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- Questions --}}
    <form action="{{ route('student.exam.submit', $attempt) }}"
          method="POST">

        @csrf

        @foreach($attempt->answers as $index => $answer)

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Question {{ $index + 1 }}
                    </h5>

                    <p class="fs-5">
                        {{ $answer->question->question }}
                    </p>

                    @foreach($answer->question->options as $option)

                        <div class="form-check border rounded-3 p-3 mb-2">

                            <input
                                class="form-check-input ms-0 me-2"
                                type="radio"
                                name="answers[{{ $answer->question_id }}]"
                                value="{{ $option->option_text }}"
                                id="option_{{ $option->id }}"
                                {{ $answer->selected_answer == $option->option_text ? 'checked' : '' }}
                            >

                            <label class="form-check-label"
                                   for="option_{{ $option->id }}">
                                {{ $option->option_text }}
                            </label>

                        </div>

                    @endforeach

                </div>

            </div>

        @endforeach

        <div class="d-flex justify-content-end">
            <button type="submit"
                    class="btn btn-success btn-lg px-5 rounded-3">
                Submit Examination
            </button>
        </div>

    </form>

</div>

@endsection
