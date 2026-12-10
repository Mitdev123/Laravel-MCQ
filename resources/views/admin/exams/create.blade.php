
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Create New Exam</h2>

        <a href="{{ route('admin.exams.index') }}"
           class="btn btn-secondary">
            Back to Exams
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.exams.store') }}"
                  method="POST"
                  id="examForm">

                @csrf

                <div class="row">

                    {{-- Exam Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Exam Name *
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               placeholder="Enter exam name"
                               required>
                    </div>

                    {{-- Subject --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Select Subject *
                        </label>

                        <select name="subject_id"
                                id="subject_id"
                                class="form-select"
                                required>

                            <option value="">Select Subject</option>

                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter exam description">{{ old('description') }}</textarea>
                    </div>

                    {{-- Exam Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Exam Type *
                        </label>

                        <select name="type"
                                id="exam_type"
                                class="form-select"
                                required>

                            <option value="practice"
                                {{ old('type', 'practice') == 'practice' ? 'selected' : '' }}>
                                Practice Exam
                            </option>

                            <option value="online"
                                {{ old('type') == 'online' ? 'selected' : '' }}>
                                Online Exam
                            </option>

                        </select>
                    </div>

                    {{-- Question Mode --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Question Selection *
                        </label>

                        <select name="question_mode"
                                id="question_mode"
                                class="form-select"
                                required>

                            <option value="manual"
                                {{ old('question_mode', 'manual') == 'manual' ? 'selected' : '' }}>
                                Manual Selection
                            </option>

                            <option value="random"
                                {{ old('question_mode') == 'random' ? 'selected' : '' }}>
                                Random Questions
                            </option>

                        </select>
                    </div>

                    {{-- Total Questions --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Total Questions *
                        </label>

                        <input type="number"
                               name="total_questions"
                               id="total_questions"
                               class="form-control"
                               min="1"
                               value="{{ old('total_questions', 10) }}"
                               required>
                    </div>

                    {{-- Duration --}}
                    <div class="col-md-4 mb-3"
                         id="duration_box">

                        <label class="form-label">
                            Duration (Minutes)
                        </label>

                        <input type="number"
                               name="duration_minutes"
                               id="duration_minutes"
                               class="form-control"
                               min="1"
                               value="{{ old('duration_minutes', 30) }}">

                        <small class="text-muted">
                            Required for online exams.
                        </small>
                    </div>

                    {{-- Negative Marks --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Negative Marks
                        </label>

                        <input type="number"
                               name="negative_marks"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="{{ old('negative_marks', 0) }}"
                               required>

                        <small class="text-muted">
                            Marks deducted per incorrect answer.
                        </small>
                    </div>

                </div>

                {{-- Manual Question Selection --}}
                <div id="manual_questions" class="mt-4">

                    <hr>

                    <div class="d-flex justify-content-between
                                align-items-center mb-3">

                        <h5>Select Questions</h5>

                        <span class="badge bg-primary">
                            Selected:
                            <span id="selected_count">0</span>
                        </span>

                    </div>

                    <input type="text"
                           id="question_search"
                           class="form-control mb-3"
                           placeholder="Search questions...">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead class="table-light">
                                <tr>
                                    <th width="60">Select</th>
                                    <th width="70">ID</th>
                                    <th>Question</th>
                                    <th>Subject</th>
                                    <th>Marks</th>
                                </tr>
                            </thead>

                            <tbody id="question_list">

                                @foreach($questions as $question)

                                    <tr class="question-row"
                                        data-subject="{{ $question->subject_id }}">

                                        <td>
                                            <input type="checkbox"
                                                   name="question_ids[]"
                                                   value="{{ $question->id }}"
                                                   class="question-checkbox"
                                                   data-subject="{{ $question->subject_id }}"
                                                   {{ in_array($question->id, old('question_ids', [])) ? 'checked' : '' }}>
                                        </td>

                                        <td>{{ $question->id }}</td>

                                        <td>
                                            {{ \Illuminate\Support\Str::limit(strip_tags($question->question), 100) }}
                                        </td>

                                        <td>
                                            {{ $question->subject->name ?? '-' }}
                                        </td>

                                        <td>{{ $question->marks }}</td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div id="question_message"
                         class="text-danger small">
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.exams.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Create Exam
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const subject = document.getElementById('subject_id');
    const examType = document.getElementById('exam_type');
    const questionMode = document.getElementById('question_mode');

    const durationBox = document.getElementById('duration_box');
    const durationInput = document.getElementById('duration_minutes');

    const manualQuestions = document.getElementById('manual_questions');
    const totalQuestions = document.getElementById('total_questions');

    const checkboxes = document.querySelectorAll('.question-checkbox');
    const selectedCount = document.getElementById('selected_count');

    const search = document.getElementById('question_search');

    function updateForm() {

        const isOnline = examType.value === 'online';

        durationBox.style.display = isOnline ? 'block' : 'none';
        durationInput.required = isOnline;

        const isManual = questionMode.value === 'manual';

        manualQuestions.style.display = isManual ? 'block' : 'none';

        checkboxes.forEach(function (checkbox) {
            checkbox.disabled = !isManual ||
                checkbox.dataset.subject !== subject.value;

            checkbox.closest('tr').style.display =
                checkbox.dataset.subject === subject.value ? '' : 'none';
        });

        updateCount();
    }

    function updateCount() {

        let count = 0;

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {
                count++;
            }
        });

        selectedCount.textContent = count;
    }

    subject.addEventListener('change', function () {

        checkboxes.forEach(function (checkbox) {
            if (checkbox.dataset.subject !== subject.value) {
                checkbox.checked = false;
            }
        });

        updateForm();
    });

    examType.addEventListener('change', updateForm);
    questionMode.addEventListener('change', updateForm);

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {

            const maximum = parseInt(totalQuestions.value) || 0;

            const selected = document.querySelectorAll(
                '.question-checkbox:checked'
            ).length;

            if (selected > maximum) {
                checkbox.checked = false;
                alert('You can select only ' + maximum + ' questions.');
            }

            updateCount();
        });
    });

    totalQuestions.addEventListener('input', updateCount);

    search.addEventListener('input', function () {

        const keyword = search.value.toLowerCase();

        document.querySelectorAll('.question-row').forEach(function (row) {

            const subjectMatch =
                row.dataset.subject === subject.value;

            const textMatch =
                row.textContent.toLowerCase().includes(keyword);

            row.style.display =
                subjectMatch && textMatch ? '' : 'none';

        });
    });

    document.getElementById('examForm').addEventListener(
        'submit',
        function (event) {

            if (questionMode.value === 'manual') {

                const selected = document.querySelectorAll(
                    '.question-checkbox:checked'
                ).length;

                const required = parseInt(totalQuestions.value);

                if (selected !== required) {
                    event.preventDefault();

                    alert(
                        'Please select exactly ' +
                        required + ' questions.'
                    );
                }
            }

        }
    );

    updateForm();

});
</script>

@endpush
