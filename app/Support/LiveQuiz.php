<?php

namespace App\Support;

use App\Models\QuizOption;
use App\Models\QuizStep;

/** The home quiz exactly as on the reference site: questions, answers and their order. Editable in admin afterwards. */
class LiveQuiz
{
    /** @return array<int, array{0:string,1:string,2:string,3:array<int,string>}> key, question, type, answers */
    public static function steps(): array
    {
        $counts = array_merge(array_map('strval', range(1, 20)), ['21+']);

        return [
            ['season', 'Which season will you visit Iceland?', 'tiles', ['Spring', 'Summer', 'Autumn', 'Winter']],
            ['style', 'What’s your travel style?', 'tiles', ['By Coach with other travellers', 'Self drive', 'With a tour guide driving', 'Don´t know']],
            ['group_size', 'How many people are in your group?', 'select', $counts],
            ['nights', 'How many nights would you like to stay?', 'select', $counts],
            ['flights_booked', 'Have you booked your flights?', 'tiles', ['Yes', 'No']],
            ['budget', 'Do you have a budget in mind for your trip?', 'tiles', ['1k pp', '2k pp', '3k pp']],
            ['likelihood', 'What are the chances of you visiting Iceland?', 'tiles', ['80% percent sure', '50/50', 'Unsure just researching']],
        ];
    }

    /** Create or reset the seven questions above. Questions added in admin under other keys are left alone. */
    public static function install(): void
    {
        foreach (self::steps() as $i => [$key, $question, $type, $answers]) {
            $step = QuizStep::updateOrCreate(['key' => $key], ['question' => $question, 'type' => $type, 'sort_order' => $i, 'is_active' => true]);
            QuizOption::where('quiz_step_id', $step->id)->delete();
            foreach ($answers as $j => $answer) {
                QuizOption::create(['quiz_step_id' => $step->id, 'label' => $answer, 'value' => $answer, 'sort_order' => $j]);
            }
        }
    }
}
