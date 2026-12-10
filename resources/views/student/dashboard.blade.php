@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('heading', 'Student Dashboard')

@extends('layouts.student')

@section('content')

    <h1>Welcome to Student Dashboard</h1>

@endsection

@section('content')

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h6>Available Exams</h6>
            <h2>{{ $examCount }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h6>Total Attempts</h6>
            <h2>{{ $attemptCount }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h6>Completed Exams</h6>
            <h2>{{ $completedCount }}</h2>
        </div>
    </div>

</div>

<h4 class="mt-4 mb-3">Available Examinations</h4>

<div class="row">

    @forelse($exams as $exam)

        <div class="col-md-6 mb-3">

            <div class="card shadow-sm p-3">

                <h5>{{ $exam->title }}</h5>

                <p>
                    Subject:
                    {{ $exam->subject->name ?? 'N/A' }}
                </p>

                <p>
                    Questions: {{ $exam->total_questions }}
                </p>

                <p>
                    Duration:
                    {{ $exam->duration_minutes
                        ? $exam->duration_minutes . ' Minutes'
                        : 'Unlimited' }}
                </p>

                <a href="{{ route('student.exams.show', $exam->id) }}"
                   class="btn btn-primary">
                    View Exam
                </a>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info">
                No examinations available yet.
            </div>
        </div>

    @endforelse

</div>

@endsection