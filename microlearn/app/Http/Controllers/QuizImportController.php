<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuizImportController extends Controller
{
    public function store(Request $request, Quiz $quiz)
    {

        if ((int)$quiz->created_by !== (int)auth()->id()) {
            abort(403);
        }
        // Validate the uploaded CSV file and import mode.
        $request->validate([
          'csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
          'mode' => ['nullable', 'in:append,replace'],
        ]);
        // Append keeps existing questions, while replace removes them first.
        $mode = $request -> input('mode', 'append');

        $path = $request->file('csv')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle == false) {
            return back()->withErrors(['csv' => 'Could not read file']);
        }
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->withErrors(['csv' => 'File is empty.']);
        }

        $header = array_map(fn ($h) => strtolower(trim($h)), $header);

        $required = ['question', 'answer_a', 'answer_b', 'answer_c', 'answer_d', 'correct'];
        foreach ($required as $col) {
            if (!in_array($col, $header, true)) {
                fclose($handle);
                return back()->withErrors(['csv' => "Missing column"]);

            }
        }
        $idx = array_flip($header);

        $rows = [];
        $line = 1;
        $errors = [];

        // Parse each CSV row and collect validation errors before saving anything.
        while (($data = fgetcsv($handle)) !== false) {
            $line++;

            if (count(array_filter($data, fn ($v) => trim((string)$v) !== '')) === 0) {
                continue;
            }
            $q = trim((string)($data[$idx['question']] ?? ''));
            $a = trim((string)($data[$idx['answer_a']] ?? ''));
            $b = trim((string)($data[$idx['answer_b']] ?? ''));
            $c = trim((string)($data[$idx['answer_c']] ?? ''));
            $d = trim((string)($data[$idx['answer_d']] ?? ''));
            $correct = strtoupper(trim((string)($data[$idx['correct']] ?? '')));

            if ($q === '') {
                $errors[] = "Line[$line]: question is empty.";
            }
            if ($a === '' || $b === '' || $c === '' || $d === '') {
                $errors[] = "Line[$line]: answers must be provided,";
            }
            if (!in_array($correct, ['A','B','C','D'], true)) {
                $errors[] = "Line[$line]: correct must be A, B, C or D";
            }
            $rows[] = [
                'question' => $q,
                'answers' => ['A' => $a,'B' => $b,'C' => $c,'D' => $d],
                'correct' => $correct,
            ];
        }
        fclose($handle);

        if (count($rows) === 0) {
            return back()->withErrors(['csv' => 'CSV has no data.']);
        }
        if ($errors) {
            return back()-> withErrors(['csv' => $errors]);
        }
         // Save questions and answers inside a transaction so the import fully succeeds or fully fails.
        DB::transaction(function () use ($quiz, $rows, $mode) {
            if ($mode === 'replace') {
                $quiz->questions()->delete();
            }

            $currentMaxOrder = (int) $quiz->questions()->max('order');
            $order = $currentMaxOrder + 1;

            foreach ($rows as $row) {
                $question = Question::create([
                'quiz_id' => $quiz->id,
                'prompt' => $row['question'],
                'order' => $order++,
                ]);

                foreach ($row['answers'] as $letter => $text) {
                    Answer::create([
                        'question_id' => $question->id,
                        'text' => $text,
                        'is_correct' => ($letter === $row['correct'])
                    ]);
                }
            }

        });

        return back()->with('success', 'CSV Successful');
    }

}
