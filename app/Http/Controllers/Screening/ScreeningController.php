<?php

namespace App\Http\Controllers\Screening;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    private function getChildrenList()
    {
        $rawChildren = session('demo.children')
            ?? session('children')
            ?? session('account_children')
            ?? (method_exists(DemoData::class, 'children') ? DemoData::children() : null);

        $defaults = [
            ['id' => 1, 'fullName' => 'Aisyah binti Ahmad', 'dob' => '2025-03-15', 'gender' => 'Female'],
            ['id' => 2, 'fullName' => 'Hakim bin Ahmad', 'dob' => '2025-08-02', 'gender' => 'Male'],
        ];

        $source = !empty($rawChildren) ? $rawChildren : $defaults;

        return collect($source)->values()->map(function ($child, $index) use ($defaults) {
            $fallback = $defaults[$index] ?? [
                'id' => $index + 1,
                'fullName' => 'Child ' . ($index + 1),
                'dob' => '2025-03-15',
                'gender' => 'Female',
            ];

            $name = $child['fullName']
                ?? $child['name']
                ?? $child['full_name']
                ?? $fallback['fullName'];

            $dobRaw = $child['dob']
                ?? $child['date_of_birth']
                ?? $child['birth_date']
                ?? $fallback['dob'];

            try {
                $parsedDob = Carbon::parse($dobRaw);
                $ageMonths = isset($child['age_months']) ? (int) $child['age_months'] : (int) $parsedDob->diffInMonths(now());
                $formattedDob = $parsedDob->format('j F Y');
            } catch (\Exception $e) {
                $ageMonths = (int) ($child['age_months'] ?? 20);
                $formattedDob = $dobRaw;
            }

            return [
                'id' => $child['id'] ?? $child['childID'] ?? $fallback['id'],
                'name' => $name,
                'dob' => $formattedDob,
                'age_months' => $ageMonths,
                'gender' => ucfirst($child['gender'] ?? $fallback['gender']),
                'eligible' => ($ageMonths >= 16 && $ageMonths <= 30),
            ];
        })->values();
    }

    public function startScreening(Request $request)
    {
        $children = $this->getChildrenList();
        $draft = session('screening_draft');

        $selectedChild = null;
        if ($request->filled('child_id')) {
            $candidate = $children->firstWhere('id', (int) $request->query('child_id'));
            if ($candidate && ($candidate['eligible'] ?? false)) {
                $selectedChild = $candidate;
            }
        }

        return view('screening.start', compact('children', 'selectedChild', 'draft'));
    }

    public function form(Request $request)
    {
        $children = $this->getChildrenList();
        $childId = (int) $request->query('child_id');
        $child = $children->firstWhere('id', $childId)
            ?? $children->firstWhere('eligible', true)
            ?? $children->first();

        $questions = DemoData::mchatQuestions();
        $draft = session('screening_draft');
        $savedAnswers = ($draft && ($draft['child_id'] ?? null) == $child['id'])
            ? ($draft['answers'] ?? [])
            : [];

        $startQuestion = (int) $request->query('q', ($draft['current_question'] ?? 1));
        if ($startQuestion < 1 || $startQuestion > count($questions)) {
            $startQuestion = 1;
        }

        return view('screening.form', compact('child', 'questions', 'savedAnswers', 'startQuestion'));
    }

    public function saveScreeningDraft(Request $request)
    {
        $childId = (int) $request->input('child_id', 1);
        $currentQuestion = (int) $request->input('current_question', 1);
        $rawAnswers = $request->input('answers', []);
        $answers = array_filter($rawAnswers, fn ($val) => in_array($val, ['yes', 'no'], true));

        session([
            'screening_draft' => [
                'child_id' => $childId,
                'current_question' => $currentQuestion,
                'answers' => $answers,
                'saved_at' => now()->format('d M Y, h:i A'),
            ],
        ]);

        return redirect()
            ->route('screening.form', ['child_id' => $childId, 'q' => $currentQuestion])
            ->with('status', 'Draft saved (' . count($answers) . '/20 questions answered). You can continue anytime.');
    }

    public function submitScreening(Request $request)
    {
        $questions = DemoData::mchatQuestions();
        $rawAnswers = $request->input('answers', []);
        $answers = array_filter($rawAnswers, fn ($val) => in_array($val, ['yes', 'no'], true));

        if (count($answers) < count($questions)) {
            $firstMissing = 1;
            foreach ($questions as $num => $q) {
                if (!isset($answers[$num])) {
                    $firstMissing = $num;
                    break;
                }
            }

            return redirect()
                ->route('screening.form', ['child_id' => $request->input('child_id'), 'q' => $firstMissing])
                ->withInput()
                ->with('error', "Please answer all 20 questions before submitting. Question {$firstMissing} is still unanswered.");
        }

        $children = $this->getChildrenList();
        $child = $children->firstWhere('id', (int) $request->input('child_id')) ?? $children->first();

        $score = 0;
        foreach ($questions as $num => $q) {
            if (($answers[$num] ?? null) === $q['risk_answer']) {
                $score++;
            }
        }

        if ($score <= 2) {
            $riskLevel = 'Low';
            $recommendation = 'Your child scored in the low-risk range. Continue routine developmental monitoring and rescreen after 24 months if needed.';
        } elseif ($score <= 7) {
            $riskLevel = 'Moderate';
            $recommendation = 'A follow-up screening is recommended to better understand your child\'s responses.';
        } else {
            $riskLevel = 'High';
            $recommendation = 'Immediate referral for a formal diagnostic evaluation and early intervention support is recommended.';
        }

        $record = [
            'id' => 'SCR-' . date('Y') . '-' . rand(100, 999),
            'child_id' => $child['id'],
            'child_name' => $child['name'],
            'age_months' => $child['age_months'],
            'date' => now()->format('Y-m-d'),
            'score' => $score,
            'risk_level' => $riskLevel,
            'recommendation' => $recommendation,
            'answers' => $answers,
        ];

        $history = session('screening_history', DemoData::sampleScreeningHistory());
        array_unshift($history, $record);

        session([
            'screening_history' => $history,
            'latest_screening' => $record,
        ]);
        session()->forget('screening_draft');

        return redirect()->route('screening.result', ['step' => 'complete']);
    }

    public function result(Request $request)
    {
        $history = session('screening_history', DemoData::sampleScreeningHistory());
        $result = session('latest_screening') ?? $history[0];
        $isCompleteStep = $request->query('step') === 'complete';

        return view('screening.result', compact('result', 'isCompleteStep'));
    }

    public function viewScreeningHistory()
    {
        $history = session('screening_history', DemoData::sampleScreeningHistory());

        return view('screening.history', compact('history'));
    }

    public function detail($id)
    {
        $history = collect(session('screening_history', DemoData::sampleScreeningHistory()));
        $record = $history->firstWhere('id', $id) ?? abort(404);
        $questions = DemoData::mchatQuestions();

        return view('screening.detail', compact('record', 'questions'));
    }

    public function deleteScreening($id)
    {
        $history = collect(session('screening_history', DemoData::sampleScreeningHistory()))
            ->reject(fn ($item) => (string) ($item['id'] ?? '') === (string) $id)
            ->values()
            ->all();

        session(['screening_history' => $history]);

        if ((session('latest_screening')['id'] ?? null) === $id) {
            session()->forget('latest_screening');
        }

        return redirect()
            ->route('screening.history')
            ->with('status', "Record {$id} has been deleted.");
    }

    public function pdf(Request $request)
    {
        $history = collect(session('screening_history', DemoData::sampleScreeningHistory()));
        $record = $request->query('id')
            ? ($history->firstWhere('id', $request->query('id')) ?? $history->first())
            : (session('latest_screening') ?? $history->first());

        $questions = DemoData::mchatQuestions();

        return view('screening.pdf', compact('record', 'questions'));
    }
}
