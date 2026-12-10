<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('subject')
            ->latest()
            ->paginate(15);

        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::where('status', true)
            ->orderBy('name')
            ->get();

        $questions = Question::where('status', true)
            ->with('subject')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.exams.create', compact(
            'subjects',
            'questions'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:practice,online',
            'question_mode' => 'required|in:manual,random',
            'total_questions' => 'required|integer|min:1',
            'duration_minutes' => 'nullable|integer|min:1',
            'negative_marks' => 'required|numeric|min:0',
            'question_ids' => 'required_if:question_mode,manual|array',
            'question_ids.*' => 'integer|distinct|exists:questions,id',
        ]);

        if ($data['type'] === 'online' &&
            empty($data['duration_minutes'])) {
            return back()
                ->withErrors([
                    'duration_minutes' => 'Please enter exam duration.'
                ])
                ->withInput();
        }

        $selectedQuestions = collect();

        if ($data['question_mode'] === 'manual') {

            if (count($data['question_ids'] ?? []) !=
                $data['total_questions']) {
                return back()
                    ->withErrors([
                        'question_ids' =>
                            'Please select exactly ' .
                            $data['total_questions'] .
                            ' questions.'
                    ])
                    ->withInput();
            }

            $selectedQuestions = Question::whereIn(
                'id',
                $data['question_ids']
            )
            ->where('subject_id', $data['subject_id'])
            ->where('status', true)
            ->get();

            if ($selectedQuestions->count() !=
                $data['total_questions']) {
                return back()
                    ->withErrors([
                        'question_ids' =>
                            'Some selected questions are invalid.'
                    ])
                    ->withInput();
            }

        } else {

            $availableCount = Question::where(
                'subject_id',
                $data['subject_id']
            )
            ->where('status', true)
            ->count();

            if ($availableCount < $data['total_questions']) {
                return back()
                    ->withErrors([
                        'total_questions' =>
                            'Not enough questions available in this subject.'
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use (
            $data,
            $selectedQuestions
        ) {
            $exam = Exam::create([
                'subject_id' => $data['subject_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'question_mode' => $data['question_mode'],
                'total_questions' => $data['total_questions'],
                'duration_minutes' =>
                    $data['type'] === 'online'
                        ? $data['duration_minutes']
                        : null,
                'negative_marks' => $data['negative_marks'],
                'total_marks' => $data['question_mode'] === 'manual'
                    ? $selectedQuestions->sum('marks')
                    : Question::where(
                        'subject_id',
                        $data['subject_id']
                    )
                    ->where('status', true)
                    ->orderBy('id')
                    ->limit($data['total_questions'])
                    ->sum('marks'),
                'status' => true,
            ]);

            if ($data['question_mode'] === 'manual') {
                $questions = $selectedQuestions;
            } else {
                $questions = Question::where(
                    'subject_id',
                    $data['subject_id']
                )
                ->where('status', true)
                ->inRandomOrder()
                ->limit($data['total_questions'])
                ->get();
            }

            $syncData = [];

            foreach ($questions as $index => $question) {
                $syncData[$question->id] = [
                    'position' => $index + 1,
                    'marks' => $question->marks,
                ];
            }

            $exam->questions()->sync($syncData);
        });

        return redirect()
            ->route('admin.exams.index')
            ->with('success', 'Exam created successfully!');
    }

    public function destroy(Exam $exam)
    {
        if ($exam->attempts()->exists()) {
            return back()->withErrors([
                'exam' => 'This exam already has student attempts.'
            ]);
        }

        $exam->delete();

        return back()->with(
            'success',
            'Exam deleted successfully!'
        );
    }
}
