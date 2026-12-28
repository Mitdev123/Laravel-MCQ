<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('status', true)
            ->with('subject')
            ->latest()
            ->paginate(12);

        return view('student.exams.index', compact('exams'));
    }

    public function start(Exam $exam)
    {
        abort_unless($exam->status, 404);

        $attempt = DB::transaction(function () use ($exam) {

            $questions = Question::where(
                'subject_id',
                $exam->subject_id
            )->where('is_active', true);

            if ($exam->random_questions) {
                $questions->inRandomOrder();
            }

            $selected = $questions
                ->limit($exam->total_questions)
                ->get();

            if ($selected->count() < $exam->total_questions) {
                abort(422, 'Not enough questions available.');
            }

            $attempt = Attempt::create([
                'user_id' => auth()->id(),
                'exam_id' => $exam->id,
                'started_at' => now(),
                'expires_at' => $exam->duration
                    ? now()->addMinutes($exam->duration)
                    : null,
                'status' => 'in_progress',
            ]);

            foreach ($selected as $question) {
                AttemptAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ]);
            }

            return $attempt;
        });

        return redirect()->route(
            'student.exam.show',
            $attempt
        );
    }

    public function show(Attempt $attempt)
    {
        abort_unless(
            $attempt->user_id == auth()->id(),
            403
        );

        if ($attempt->status !== 'in_progress') {
            abort(404, 'Examination attempt not found or already completed.');
        }

        $attempt->load([
            'exam.subject',
            'answers.question.options',
        ]);

        return view('student.exams.show', compact('attempt'));
    }

    public function saveAnswer(Request $request, Attempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);

        if (
            $attempt->status !== 'in_progress' ||
            ($attempt->expires_at &&
            now()->greaterThanOrEqualTo($attempt->expires_at))
        ) {
            return response()->json([
                'message' => 'Examination has ended.',
            ], 422);
        }

        $data = $request->validate([
            'question_id' => 'required|integer',
            'option_id' => 'nullable|integer',
        ]);

        $answer = AttemptAnswer::where('attempt_id', $attempt->id)
            ->where('question_id', $data['question_id'])
            ->firstOrFail();

        if ($data['option_id']) {
            $option = QuestionOption::where(
                'id',
                $data['option_id']
            )->where(
                'question_id',
                $data['question_id']
            )->firstOrFail();

            $selected = (string) $option->id;
        } else {
            $selected = null;
        }

        $answer->update([
            'selected_answer' => $selected,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }

    public function submit(Attempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id(), 403);

        $this->finish($attempt);

        return redirect()->route(
            'student.results.show',
            $attempt
        );
    }

    private function finish(Attempt $attempt): void
    {
        DB::transaction(function () use ($attempt) {

            $attempt = Attempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status !== 'in_progress') {
                return;
            }

            $correct = 0;
            $wrong = 0;
            $unanswered = 0;
            $score = 0;

            $attempt->load('answers.question');

            $exam = $attempt->exam;

            foreach ($attempt->answers as $answer) {

                $question = $answer->question;

                if (! $answer->selected_answer) {
                    $unanswered++;
                    $awarded = 0;
                    $isCorrect = false;
                } elseif (
                    strtoupper($answer->selected_answer) ===
                    strtoupper($question->correct_answer)
                ) {
                    $correct++;
                    $isCorrect = true;
                    $awarded = $exam->marks_per_question;
                } else {
                    $wrong++;
                    $isCorrect = false;
                    $awarded = -$exam->negative_marks;
                }

                $answer->update([
                    'is_correct' => $isCorrect,
                    'awarded_marks' => $awarded,
                ]);

                $score += $awarded;
            }

            $attempt->update([
                'correct_answers' => $correct,
                'wrong_answers' => $wrong,
                'unanswered' => $unanswered,
                'obtained_marks' => $score,
                'submitted_at' => now(),
                'status' => 'submitted',
            ]);
        });
    }

    public function results()
    {
        $attempts = auth()->user()
            ->attempts()
            ->with('exam')
            ->whereIn('status', ['submitted', 'expired'])
            ->latest()
            ->paginate(15);

        return view('student.results.index', compact('attempts'));
    }

    public function result($attempt)
    {
        $attempt = auth()->user()
            ->attempts()
            ->with([
                'exam',
                'answers.question.options',
                'answers.selectedOption',
            ])
            ->findOrFail($attempt);

        if (! in_array($attempt->status, ['submitted', 'expired'])) {
            abort(403, 'Result is not available yet.');
        }

        return view('student.exams.result', compact('attempt'));
    }
}
