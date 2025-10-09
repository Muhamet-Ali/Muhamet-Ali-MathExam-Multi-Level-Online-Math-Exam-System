<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\Levelonequestion;
use App\Models\Leveltwoquestion;
use App\Models\Levelthreequestio;
use App\Models\Levelfourquestion;
use App\Models\Levelfivequestion;
use App\Models\Levelsixquestion;
use App\Models\Levelsevenquestion;

use App\Models\User;
use App\Models\Score;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;
use PhpParser\Node\Expr\FuncCall;
use Symfony\Component\Console\Question\Question;

class mosabakatController extends Controller
{
    //**************************************LEVEl-One***********************************************************
    public function startQuizOne()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelonequestion::where('level_id', 1)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.oneLevel', compact(['question', 'count']));
    }
    public function nextQuestionOne(Request $request, $id)
    {

        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelonequestion::where('id', $id)->first();

        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelOneScore') + 1;
            session(['levelOneScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        switch ($count) {
            case 80:
                if (session('questionCount') < 13) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 1)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 13 && session('questionCount') < 26) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 2)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 26 && session('questionCount') < 39) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 3)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 39 && session('questionCount') < 52) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 4)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 52 && session('questionCount') < 66) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 5)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 66 && session('questionCount') < 80) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 6)
                        ->inRandomOrder()
                        ->first();
                } else {
                    // 80 soru tamamlandı
                    return redirect()->route('mosabakat.levelOneFinish');
                }
                break;

            case 100:
                if (session('questionCount') < 17) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 1)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 17 && session('questionCount') < 34) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 2)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 34 && session('questionCount') < 50) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 3)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 50 && session('questionCount') < 66) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 4)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 66 && session('questionCount') < 83) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 5)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 83 && session('questionCount') < 100) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 6)
                        ->inRandomOrder()
                        ->first();
                } else {
                    // 100 soru tamamlandı
                    return redirect()->route('mosabakat.levelOneFinish');
                }
                break;
            case 120:
                if (session('questionCount') < 20) {
                    // Yeni soru çek
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 1)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 20 && session('questionCount') < 40) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 2)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 40 && session('questionCount') < 60) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 3)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 60 && session('questionCount') < 80) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 4)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 80 && session('questionCount') < 100) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 5)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 100 && session('questionCount') < 120) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 6)
                        ->inRandomOrder()
                        ->first();
                } else {
                    // 120 soru tamamlandı
                    return redirect()->route('mosabakat.levelOneFinish');
                }
                break;
            case 150:
                if (session('questionCount') < 25) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 1)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 25 && session('questionCount') < 50) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 2)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 50 && session('questionCount') < 75) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 3)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 75 && session('questionCount') < 100) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 4)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 100 && session('questionCount') < 125) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 5)
                        ->inRandomOrder()
                        ->first();
                } else if (session('questionCount') >= 125 && session('questionCount') < 150) {
                    $question = Levelonequestion::where('level_id', 1)
                        ->where('question_id', 6)
                        ->inRandomOrder()
                        ->first();
                } else {
                    // 150 soru tamamlandı
                    return redirect()->route('mosabakat.levelOneFinish');
                }
                break;
        }

        return view('mosabakat.oneLevel', compact('question', 'count'));
    }

    //level-two**************************************************************************************************
    public function startQuizTwo()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Leveltwoquestion::where('level_id', 2)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.twoLevel', compact(['question', 'count']));
    }
    public function nextQuestionTwo(Request $request, $id)
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Leveltwoquestion::where('id', $id)->first();

        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelTwoScore') + 1; // levelOneScore yerine levelTwoScore
            session(['levelTwoScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        // Kullanıcının toplam soru sayısına göre limitleri belirliyoruz
        $ranges = [
            80 => [9, 18, 27, 36, 45, 54, 63, 72, 80],   // 80 soru → 9 kural
            100 => [11, 22, 33, 44, 55, 66, 77, 88, 100], // 100 soru → 9 kural
            120 => [13, 26, 39, 52, 65, 78, 91, 104, 120], // 120 soru → 9 kural
            150 => [17, 34, 51, 68, 85, 102, 119, 136, 150], // 150 soru → 9 kural
        ];

        // Kullanıcının toplam soru sayısı
        $limits = $ranges[$count];

        // Hangi question_id'yi çekmemiz gerektiğini belirleme
        foreach ($limits as $index => $limit) {
            if ($questionCount < $limit) {
                $question = Leveltwoquestion::where('level_id', 2)
                    ->where('question_id', $index + 1)
                    ->inRandomOrder()
                    ->first();
                break;
            }
        }

        // Eğer toplam soru sayısı tamamlandıysa redirect
        if ($questionCount >= $limits[count($limits) - 1]) {
            return redirect()->route('mosabakat.levelThreeFinish');
        }

        return view('mosabakat.twoLevel', compact('question', 'count'));

    }














    //level-three**************************************************************************************************
    public function startQuizThree()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelthreequestio::where('level_id', 3)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.threeLevel', compact(['question', 'count']));
    }
    public function nextQuestionThree(Request $request, $id)
    {

        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelthreequestio::where('id', $id)->first();

        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelThreeScore') + 1;
            session(['levelThreeScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        // Kullanıcının toplam soru sayısına göre limitleri belirliyoruz
        $ranges = [
            80 => [12, 24, 36, 48, 60, 72, 80],   // 80 soru → 7 kural
            100 => [14, 28, 42, 56, 70, 84, 100],  // 100 soru → 7 kural
            120 => [17, 34, 51, 68, 85, 102, 120], // 120 soru → 7 kural
            150 => [22, 44, 66, 88, 110, 132, 150] // 150 soru → 7 kural
        ];

        // Kullanıcının toplam soru sayısına göre limitleri al
        $limits = $ranges[$count];

        // Hangi question_id'yi çekmemiz gerektiğini belirleme
        foreach ($limits as $index => $limit) {
            if ($questionCount < $limit) {
                $question = Levelthreequestio::where('level_id', 3)
                    ->where('question_id', $index + 1)
                    ->inRandomOrder()
                    ->first();
                break;
            }
        }

        // Eğer tüm limitler geçilmişse → level bitiş sayfasına yönlendir
        if ($questionCount >= $limits[count($limits) - 1]) {
            return redirect()->route('mosabakat.levelThreeFinish');
        }

        // View döndür
        return view('mosabakat.threeLevel', compact('question', 'count'));

    }



















    //level-four**************************************************************************************************
    public function startQuizFour()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelfourquestion::where('level_id', 4)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.fourLevel', compact(['question', 'count']));
    }
    public function nextQuestionFour(Request $request, $id)
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelfourquestion::where('id', $id)->first();
        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelFourScore') + 1;
            session(['levelFourScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        // Level 4: 28 kural
        $ranges = [
            80 => [
                3,
                6,
                9,
                12,
                15,
                18,
                21,
                24,
                27,
                30,
                33,
                36,
                39,
                42,
                45,
                48,
                51,
                54,
                57,
                60,
                63,
                66,
                69,
                72,
                75,
                77,
                79,
                80
            ], // 80 soru → 28 kural
            100 => [
                4,
                8,
                12,
                16,
                20,
                24,
                28,
                32,
                36,
                40,
                44,
                48,
                52,
                56,
                60,
                64,
                68,
                72,
                76,
                80,
                84,
                88,
                92,
                96,
                98,
                99,
                100,
                100
            ], // 100 soru → 28 kural
            120 => [
                4,
                8,
                12,
                16,
                20,
                24,
                28,
                32,
                36,
                40,
                44,
                48,
                52,
                56,
                60,
                64,
                68,
                72,
                76,
                80,
                84,
                88,
                92,
                96,
                100,
                110,
                115,
                120
            ], // 120 soru → 28 kural
            150 => [
                5,
                10,
                15,
                20,
                25,
                30,
                35,
                40,
                45,
                50,
                55,
                60,
                65,
                70,
                75,
                80,
                85,
                90,
                95,
                100,
                105,
                110,
                115,
                120,
                130,
                140,
                145,
                150
            ], // 150 soru → 28 kural
        ];

        // Kullanıcının toplam soru sayısına göre limitleri al
        $limits = $ranges[$count];


        // Hangi question_id'yi çekeceğimizi belirleme
        foreach ($limits as $index => $limit) {
            if ($questionCount < $limit) {
                $question = Levelfourquestion::where('level_id', 4)
                    ->where('question_id', $index + 1)
                    ->inRandomOrder()
                    ->first();
                break;
            }
        }

        // Eğer tüm limitler geçilmişse → level bitiş sayfasına yönlendir
        if ($questionCount >= $limits[count($limits) - 1]) {
            return redirect()->route('mosabakat.FourFinish');
        }

        // View döndür
        return view('mosabakat.fourLevel', compact('question', 'count'));

    }

    //level-five**************************************************************************************************
    public function startQuizFive()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelfivequestion::where('level_id', 5)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.fiveLevel', compact(['question', 'count']));
    }
    public function nextQuestionFive(Request $request, $id)
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelfivequestion::where('id', $id)->first();
        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelfiveScore') + 1;
            session(['levelfiveScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        $user = User::find(Auth::id());
        $maxQuestion_count = $user->question_count;

        if ($maxQuestion_count == 80) {
            if (session('questionCount') < 6) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 12) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 18) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 24) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 30) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 36) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 42) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 48) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 54) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 60) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 66) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 72) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 76) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 13)->inRandomOrder()->first();
            } else if (session('questionCount') < 80) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 14)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.FiveFinish');
            }
        } else if ($maxQuestion_count == 100) {
            if (session('questionCount') < 8) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 16) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 23) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 30) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 37) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 44) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 51) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 58) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 65) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 72) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 79) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 86) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 93) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 13)->inRandomOrder()->first();
            } else if (session('questionCount') < 100) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 14)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.FiveFinish');
            }
        } else if ($maxQuestion_count == 120) {
            if (session('questionCount') < 9) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 18) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 27) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 36) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 45) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 54) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 63) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 72) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 80) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 88) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 96) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 104) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 112) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 13)->inRandomOrder()->first();
            } else if (session('questionCount') < 120) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 14)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.FiveFinish');
            }
        } else if ($maxQuestion_count == 150) {
            if (session('questionCount') < 11) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 22) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 33) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 44) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 55) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 66) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 77) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 88) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 99) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 110) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 120) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 130) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 140) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 13)->inRandomOrder()->first();
            } else if (session('questionCount') < 150) {
                $question = Levelfivequestion::where('level_id', 5)->where('question_id', 14)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.FiveFinish');
            }
        }

        return view('mosabakat.fiveLevel', compact('question', 'count'));
    }

    //level-six**************************************************************************************************
    public function startQuizSix()
    {

        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelsixquestion::where('level_id', 6)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.sixLevel', compact(['question', 'count']));
    }
    public function nextQuestionSix(Request $request, $id)
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelsixquestion::where('id', $id)->first();
        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelsixScore') + 1;
            session(['levelsixScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }

        $user = User::find(Auth::id());
        $maxQuestion_count = $user->question_count;
        // ===============================
// LEVEL 6 - 13 KURAL
// ===============================

        if ($maxQuestion_count == 80) {
            if (session('questionCount') < 7) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 13) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 19) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 25) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 31) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 37) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 43) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 49) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 55) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 61) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 67) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 73) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 80) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 13)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.SixFinish');
            }
        } else if ($maxQuestion_count == 100) {
            if (session('questionCount') < 8) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 16) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 24) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 32) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 39) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 46) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 53) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 61) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 69) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 77) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 84) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 92) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 100) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 13)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.SixFinish');
            }
        } else if ($maxQuestion_count == 120) {
            if (session('questionCount') < 10) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 19) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 28) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 37) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 46) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 55) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 64) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 73) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 82) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 92) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 101) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 110) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 120) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 13)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.SixFinish');
            }
        } else if ($maxQuestion_count == 150) {
            if (session('questionCount') < 12) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 1)->inRandomOrder()->first();
            } else if (session('questionCount') < 23) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 2)->inRandomOrder()->first();
            } else if (session('questionCount') < 35) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 3)->inRandomOrder()->first();
            } else if (session('questionCount') < 46) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 4)->inRandomOrder()->first();
            } else if (session('questionCount') < 58) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 5)->inRandomOrder()->first();
            } else if (session('questionCount') < 69) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 6)->inRandomOrder()->first();
            } else if (session('questionCount') < 81) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 7)->inRandomOrder()->first();
            } else if (session('questionCount') < 92) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 8)->inRandomOrder()->first();
            } else if (session('questionCount') < 104) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 9)->inRandomOrder()->first();
            } else if (session('questionCount') < 115) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 10)->inRandomOrder()->first();
            } else if (session('questionCount') < 127) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 11)->inRandomOrder()->first();
            } else if (session('questionCount') < 138) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 12)->inRandomOrder()->first();
            } else if (session('questionCount') < 150) {
                $question = Levelsixquestion::where('level_id', 6)->where('question_id', 13)->inRandomOrder()->first();
            } else {
                return redirect()->route('mosabakat.SixFinish');
            }
        }

        return view('mosabakat.sixLevel', compact('question', 'count'));
    }

    //level-seven**************************************************************************************************
    public function startQuizSeven()
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        session()->flash('reset_timer', true);
        $question = Levelsevenquestion::where('level_id', 7)
            ->where('question_id', 1)
            ->inRandomOrder()
            ->first();

        return view('mosabakat.sevenLevel', compact(['question', 'count']));
    }
    public function nextQuestionSeven(Request $request, $id)
    {
        $user = User::findOrFail(Auth()->user()->id);
        $count = $user->question_count;

        $userAnswer = $request->input('answer');
        $ques = Levelsevenquestion::where('id', $id)->first();

        // Soru sayısını arttır
        $questionCount = session('questionCount', 0) + 1;
        session(['questionCount' => $questionCount]);

        if ($ques->answer == $userAnswer) {
            $score = session('levelsevenScore') + 1;
            session(['levelsevenScore' => $score]);
        } else {
            $falseQues = session('falseQuestions', []);
            $falseQues[] = $ques->question;
            session(['falseQuestions' => $falseQues]);
        }
        $user = User::find(Auth::id());
        $maxQuestion_count = $user->question_count;

        // Level 7: 10 kural
        $ranges = [
            80 => [8, 16, 24, 32, 40, 48, 56, 64, 72, 80],       // 80 soru → 10 kural
            100 => [10, 20, 30, 40, 50, 60, 70, 80, 90, 100],     // 100 soru → 10 kural
            120 => [12, 24, 36, 48, 60, 72, 84, 96, 108, 120],    // 120 soru → 10 kural
            150 => [15, 30, 45, 60, 75, 90, 105, 120, 135, 150],  // 150 soru → 10 kural
        ];

        // Kullanıcının toplam soru sayısına göre limitleri al
        $limits = $ranges[$count];

        // Kullanıcının kaç soru çözdüğünü al (default 0)
        $questionCount = session('questionCount', 0);

        // Hangi question_id'yi çekeceğimizi belirleme
        foreach ($limits as $index => $limit) {
            if ($questionCount < $limit) {
                $question = Levelsevenquestion::where('level_id', 7)
                    ->where('question_id', $index + 1)
                    ->inRandomOrder()
                    ->first();
                break;
            }
        }

        // Eğer tüm limitler geçilmişse → level bitiş sayfasına yönlendir
        if ($questionCount >= $limits[count($limits) - 1]) {
            return redirect()->route('mosabakat.levelSevenFinish');
        }

        return view('mosabakat.sevenLevel', compact('question', 'count'));
    }

    //cancel button**************************************************************************************************
    public function clearSession()
    {
        session()->forget(['levelOneScore', 'levelTwoScore', 'levelThreeScore', 'levelFourScore', 'levelfiveScore', 'levelsixScore', 'levelsevenScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('main.home');
    }
    //finished**************************************************************************************************
    public function finishedOne()
    {
        // Sonuçları göster
        $data = [
            'score' => session('levelOneScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 1, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelOneScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.oneFinish', $data);
    }
    public function finishedTwo()
    {
        $data = [
            'score' => session('levelTwoScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 2, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelTwoScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.twoFinish', $data);
    }
    public function finishedThree()
    {
        $data = [
            'score' => session('levelThreeScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 3, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelThreeScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.twoFinish', $data);
    }
    public function finishedFour()
    {
        $data = [
            'score' => session('levelFourScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 4, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelFourScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.fourFinish', $data);
    }
    public function finishedFive()
    {
        $data = [
            'score' => session('levelfiveScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 5, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelfiveScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.fiveFinish', $data);
    }
    public function finishedSix()
    {
        $data = [
            'score' => session('levelsixScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 6, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelsixScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.sixFinish', $data);
    }
    public function finishedSeven()
    {
        $data = [
            'score' => session('levelsevenScore', 0),
            'questionCount' => session('questionCount', 0),
            'trueQuestions' => session('trueQuestions', []),
            'falseQuestions' => session('falseQuestions', [])
        ];
        Score::create([
            'student_id' => Auth::id(),
            'score' => $data['score'],
            'level_id' => 7, // Level 1 için sabit değer, eğer dinamik olmasını istiyorsan session'a ekleyebilirsin
        ]);
        // Sessionları temizle
        session()->forget(['levelsevenScore', 'questionCount', 'trueQuestions', 'falseQuestions', 'quiz_end_time']);
        return view('mosabakat.sevenFinish', $data);
    }
}
