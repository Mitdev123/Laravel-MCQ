
@extends('layouts.student')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">My Examination Results</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Exam Name</th>
                            <th>Total Marks</th>
                            <th>Obtained Marks</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($attempts as $attempt)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $attempt->exam->title }}</td>

                                <td>{{ $attempt->total_marks }}</td>

                                <td>{{ $attempt->obtained_marks }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($attempt->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('student.results.show', $attempt->id) }}"
                                       class="btn btn-sm btn-primary">
                                        View Result
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No examination results available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{ $attempts->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
