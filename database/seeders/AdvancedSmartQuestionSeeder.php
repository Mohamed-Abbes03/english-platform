<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use Carbon\Carbon;

class AdvancedSmartQuestionSeeder extends Seeder
{
    public function run()
    {
        $this->generateEnglishLevels();
        $this->generateScratchAdvanced();
    }

    private function generateEnglishLevels()
    {
        $irregularVerbs = [
            'go' => 'went',
            'eat' => 'ate',
            'see' => 'saw',
            'take' => 'took',
            'come' => 'came',
            'write' => 'wrote',
            'buy' => 'bought',
            'bring' => 'brought'
        ];

        $vocabByLevel = [
            1 => ['cat','dog','sun','book'],
            2 => ['teacher','student','school','friend'],
            3 => ['beautiful','important','interesting'],
            4 => ['quickly','slowly','carefully'],
            5 => ['because','although','however'],
            6 => ['environment','technology','education']
        ];

        for ($level = 1; $level <= 16; $level++) {

            $used = [];

            while (count($used) < 150) {

                switch ($level) {

                    case 1:
                        $word = $vocabByLevel[1][array_rand($vocabByLevel[1])];
                        $question = "Choose the correct spelling:";
                        $options = [$word, $word."x", str_shuffle($word)];
                        $correct = 1;
                        break;

                    case 5:
                        $verb = array_rand($irregularVerbs);
                        $past = $irregularVerbs[$verb];
                        $question = "What is the past of '$verb'?";
                        $options = [$past, $verb."ed", $verb."ing"];
                        $correct = 1;
                        break;

                    case 13:
                        $question = "Choose the correct conditional sentence:";
                        $options = [
                            "If it rains, I will stay home.",
                            "If it will rain, I stay home.",
                            "If it rains, I staying home."
                        ];
                        $correct = 1;
                        break;

                    case 14:
                        $question = "Choose the correct passive voice:";
                        $options = [
                            "The cake was eaten by John.",
                            "John was eat the cake.",
                            "The cake eaten John."
                        ];
                        $correct = 1;
                        break;

                    case 15:
                        $question = "Choose the correct reported speech:";
                        $options = [
                            "He said that he was tired.",
                            "He said he is tired.",
                            "He said that I am tired."
                        ];
                        $correct = 1;
                        break;

                    default:
                        $word = $vocabByLevel[$level] ?? ['advanced','complex','analysis'];
                        $randomWord = $word[array_rand($word)];
                        $question = "Choose the correct meaning of '$randomWord':";
                        $options = [
                            "Correct definition",
                            "Wrong meaning",
                            "Another wrong meaning"
                        ];
                        $correct = 1;
                }

                if (!in_array($question, $used)) {

                    $used[] = $question;

                    Question::create([
                        'subject' => 'English',
                        'level' => $level,
                        'question' => $question,
                        'option_1' => $options[0],
                        'option_2' => $options[1],
                        'option_3' => $options[2],
                        'correct_answer' => $correct,
                        'quiz_date' => Carbon::now(),
                    ]);
                }
            }
        }
    }

    private function generateScratchAdvanced()
    {
        $scratchAdvanced = [
            [
                "What happens if you put a block inside a forever loop?",
                ["It repeats forever","It runs once","It stops program"],
                1
            ],
            [
                "What does broadcast do?",
                ["Send message to other sprites","Move sprite","Delete variable"],
                1
            ],
            [
                "What is cloning used for?",
                ["Create sprite copies","Change background","Stop script"],
                1
            ],
            [
                "What happens if condition is false in IF block?",
                ["Code inside does not run","Program crashes","Sprite disappears"],
                1
            ]
        ];

        $used = [];

        while (count($used) < 150) {

            $q = $scratchAdvanced[array_rand($scratchAdvanced)];

            if (!in_array($q[0], $used)) {

                $used[] = $q[0];

                Question::create([
                    'subject' => 'Scratch',
                    'level' => 17,
                    'question' => $q[0],
                    'option_1' => $q[1][0],
                    'option_2' => $q[1][1],
                    'option_3' => $q[1][2],
                    'correct_answer' => $q[2],
                    'quiz_date' => Carbon::now(),
                ]);
            }
        }
    }
}
