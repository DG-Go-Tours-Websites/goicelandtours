<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Quiz editor: add, remove, reorder, rename, toggle and re-icon steps and options. */
class QuizController extends Controller
{
    public function index()
    {
        return view('admin.quiz.index', ['steps' => QuizStep::withCount('options')->orderBy('sort_order')->get()]);
    }

    public function storeStep(Request $request)
    {
        $data = $request->validate(['question' => ['required', 'string', 'max:200'], 'type' => ['required', 'in:tiles,select']]);
        $key = Str::slug($data['question'], '_');
        $key = Str::limit($key, 40, '').'_'.Str::lower(Str::random(3));
        $step = QuizStep::create($data + ['key' => $key, 'sort_order' => (QuizStep::max('sort_order') ?? -1) + 1]);

        return redirect()->route('admin.quiz.edit', $step)->with('status', 'Step created. Now add its options.');
    }

    public function edit(QuizStep $step)
    {
        return view('admin.quiz.edit', ['step' => $step, 'options' => QuizOption::where('quiz_step_id', $step->id)->orderBy('sort_order')->get()]);
    }

    public function updateStep(Request $request, QuizStep $step)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:200'],
            'type' => ['required', 'in:tiles,select'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $step->update($data);

        return back()->with('status', 'Step saved.');
    }

    public function destroyStep(QuizStep $step)
    {
        $step->delete();

        return redirect()->route('admin.quiz.index')->with('status', 'Step deleted.');
    }

    public function storeOption(Request $request, QuizStep $step)
    {
        $data = $request->validate(['label' => ['required', 'string', 'max:120'], 'icon' => ['nullable', 'string', 'max:20']]);
        QuizOption::create([
            'quiz_step_id' => $step->id, 'label' => strip_tags($data['label']), 'value' => strip_tags($data['label']),
            'icon' => $data['icon'] ?? null,
            'sort_order' => (QuizOption::where('quiz_step_id', $step->id)->max('sort_order') ?? -1) + 1,
        ]);

        return back()->with('status', 'Option added.');
    }

    public function updateOption(Request $request, QuizOption $option)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'], 'icon' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $option->update([
            'label' => strip_tags($data['label']), 'value' => strip_tags($data['label']), 'icon' => $data['icon'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0), 'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Option saved.');
    }

    public function destroyOption(QuizOption $option)
    {
        $option->delete();

        return back()->with('status', 'Option deleted.');
    }
}
