<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionBankController extends Controller
{
    public function index(Request $request): View
    {
        $category = strtoupper($request->query('category', 'TWK'));
        if (! in_array($category, ['SKD', 'TWK', 'TIU', 'TKP'], true)) {
            $category = 'TWK';
        }

        $packages = Package::withCount('questions')
            ->where('category', $category)
            ->orderBy('number')
            ->paginate(15)
            ->withQueryString();

        return view('bank.index', compact('category', 'packages'));
    }

    public function show(Package $package): View
    {
        $questions = $package->questions()->orderBy('number')->get();

        return view('bank.show', compact('package', 'questions'));
    }

    public function store(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validateQuestion($request, $package->category);
        $nextNumber = ($package->questions()->max('number') ?? 0) + 1;

        $scores = $this->resolveScores($package->category, $data);

        Question::create([
            'package_id' => $package->id,
            'number' => $nextNumber,
            'sub_topic' => $data['sub_topic'] ?? null,
            'question_text' => $data['question_text'],
            'option_a' => $data['option_a'],
            'option_b' => $data['option_b'],
            'option_c' => $data['option_c'],
            'option_d' => $data['option_d'],
            'option_e' => $data['option_e'],
            'correct_option' => $package->category === 'TKP' ? null : $data['correct_option'],
            'score_a' => $scores['A'],
            'score_b' => $scores['B'],
            'score_c' => $scores['C'],
            'score_d' => $scores['D'],
            'score_e' => $scores['E'],
            'explanation' => $data['explanation'] ?? null,
        ]);

        return back()->with('success', "Soal nomor {$nextNumber} berhasil ditambahkan.");
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $question->load('package');
        $category = $question->package->category;
        $data = $this->validateQuestion($request, $category);
        $scores = $this->resolveScores($category, $data);

        $question->update([
            'sub_topic' => $data['sub_topic'] ?? null,
            'question_text' => $data['question_text'],
            'option_a' => $data['option_a'],
            'option_b' => $data['option_b'],
            'option_c' => $data['option_c'],
            'option_d' => $data['option_d'],
            'option_e' => $data['option_e'],
            'correct_option' => $category === 'TKP' ? null : $data['correct_option'],
            'score_a' => $scores['A'],
            'score_b' => $scores['B'],
            'score_c' => $scores['C'],
            'score_d' => $scores['D'],
            'score_e' => $scores['E'],
            'explanation' => $data['explanation'] ?? null,
        ]);

        return back()->with('success', "Soal nomor {$question->number} berhasil diperbarui.");
    }

    public function destroy(Question $question): RedirectResponse
    {
        $packageId = $question->package_id;
        $question->delete();

        // Re-index question numbers
        $remaining = Question::where('package_id', $packageId)->orderBy('number')->get();
        foreach ($remaining as $idx => $item) {
            $item->update(['number' => $idx + 1]);
        }

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    private function validateQuestion(Request $request, string $category): array
    {
        $rules = [
            'sub_topic' => ['nullable', 'string', 'max:100'],
            'question_text' => ['required', 'string'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'option_e' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
        ];

        if ($category === 'TKP') {
            $rules['score_a'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['score_b'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['score_c'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['score_d'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['score_e'] = ['required', 'integer', 'min:1', 'max:5'];
        } else {
            $rules['correct_option'] = ['required', 'in:A,B,C,D,E'];
        }

        return $request->validate($rules);
    }

    private function resolveScores(string $category, array $data): array
    {
        if ($category === 'TKP') {
            return [
                'A' => (int) $data['score_a'],
                'B' => (int) $data['score_b'],
                'C' => (int) $data['score_c'],
                'D' => (int) $data['score_d'],
                'E' => (int) $data['score_e'],
            ];
        }

        $ans = $data['correct_option'];

        return [
            'A' => $ans === 'A' ? 5 : 0,
            'B' => $ans === 'B' ? 5 : 0,
            'C' => $ans === 'C' ? 5 : 0,
            'D' => $ans === 'D' ? 5 : 0,
            'E' => $ans === 'E' ? 5 : 0,
        ];
    }
}
