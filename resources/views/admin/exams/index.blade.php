@extends('layouts.app')

@section('content')

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Manage Examinations</h2>

        <a href="{{ route('admin.exams.create') }}"
           class="btn btn-primary">
            + Create New Exam
        </a>

    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Exam Name</th>
                        <th>Subject</th>
                        <th>Type</th>
                        <th>Questions</th>
                        <th>Duration</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($exams as $exam)

                        <tr>
                            <td>{{ $exam->id }}</td>
                            <td>{{ $exam->title }}</td>
                            <td>{{ $exam->subject?->name }}</td>
                            <td>{{ $exam->type }}</td>
                            <td>{{ $exam->total_questions }}</td>
                            <td>{{ $exam->duration_minutes }} Minutes</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No exams created yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $exams->links() }}

        </div>
    </div>

</div>

@endsection