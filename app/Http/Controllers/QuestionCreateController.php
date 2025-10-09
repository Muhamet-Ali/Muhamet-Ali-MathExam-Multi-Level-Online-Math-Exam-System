<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Levelonequestion;
use App\Models\Leveltwoquestion;
use App\Models\Levelthreequestio;
class QuestionCreateController extends Controller
{

    // public function deneme()
    // {
    //     // 200 soru üret
    //     for ($i = 0; $i < 200; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 5; $j++) {
    //                 if ($j == 0) {
    //                     // İlk rakam pozitif (1-9)
    //                     $num = rand(1, 9);
    //                 } else {
    //                     // Diğer rakamlar negatif veya pozitif, 0 az
    //                     $choices = [-3, -2, -1, 1, 2, 3, 4, 5];
    //                     $num = $choices[array_rand($choices)];
    //                 }
    //                 $numbers[] = $num;
    //             }

    //             $sum = array_sum($numbers);

    //         } while ($sum < 0 || $sum > 9); // Burada $sum kullan

    //         // Veritabanına ekle
    //         Levelonequestion::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 1,
    //             'question_id' => 3,
    //         ]);
    //     }

    //     return "200 soru oluşturuldu.";
    // }

    // public function denemeTwo()
    // {
    //     // 200 soru üret
    //     for ($i = 0; $i < 200; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 6; $j++) {
    //                 if ($j == 0) {
    //                     // İlk rakam pozitif (1-9)
    //                     $num = rand(1, 9);
    //                 } else {
    //                     // Diğer rakamlar negatif veya pozitif, 0 az
    //                     $choices = [-3, -2, -1, 1, 2, 3, 4, 5];
    //                     $num = $choices[array_rand($choices)];
    //                 }
    //                 $numbers[] = $num;
    //             }

    //             $sum = array_sum($numbers);

    //         } while ($sum < 0 || $sum > 9); // Burada $sum kullan

    //         // Veritabanına ekle
    //         Levelonequestion::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 1,
    //             'question_id' => 4,
    //         ]);
    //     }
    //     return "200 soru oluşturuldu.";
    // }


    // public function denemeFive()
    // {
    //     // 200 soru üret
    //     for ($i = 0; $i < 200; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 7; $j++) {
    //                 if ($j == 0) {
    //                     // İlk rakam pozitif (1-9)
    //                     $num = rand(1, 9);
    //                 } else {
    //                     // Diğer rakamlar negatif veya pozitif, 0 az
    //                     $choices = [-3, -2, -1, 1, 2, 3, 4, 5];
    //                     $num = $choices[array_rand($choices)];
    //                 }
    //                 $numbers[] = $num;
    //             }

    //             $sum = array_sum($numbers);

    //         } while ($sum < 0 || $sum > 9); // Burada $sum kullan

    //         // Veritabanına ekle
    //         Levelonequestion::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 1,
    //             'question_id' => 5,
    //         ]);
    //     }
    //     return "200 soru oluşturuldu.";
    // }
    // public function denemeSix()
    // {
    //     // 200 soru üret
    //     for ($i = 0; $i < 200; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 10; $j++) {
    //                 if ($j == 0) {
    //                     // İlk rakam pozitif (1-9)
    //                     $num = rand(1, 9);
    //                 } else {
    //                     // Diğer rakamlar negatif veya pozitif, 0 az
    //                     $choices = [-3, -2, -1, 1, 2, 3, 4, 5];
    //                     $num = $choices[array_rand($choices)];
    //                 }
    //                 $numbers[] = $num;
    //             }

    //             $sum = array_sum($numbers);

    //         } while ($sum < 0 || $sum > 9); // Burada $sum kullan

    //         // Veritabanına ekle
    //         Levelonequestion::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 1,
    //             'question_id' => 6,
    //         ]);
    //     }
    //     return "200 soru oluşturuldu.";
    // }


    public function levelThree()
    {
        // $this->three1();
        $this->three2();
        // $this->three3();
        // $this->three4();
        // $this->three5();
        // $this->three6();
        // $this->three7();
        return "Level 3 soruları oluşturuldu.";
    }

    // public function three1()
    // {
    //     $maxFinger = 9; // الحد الأقصى للأصابع في اليد الواحدة

    //     // 100 سؤال → أحاد (1-9)
    //     for ($i = 0; $i < 100; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 3; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, $maxFinger); // الرقم الأول: 1-9
    //                 } else {
    //                     // لا يكون السالب أكبر من ما تبقى من الأصابع
    //                     $maxNegative = -min($numbers[0] - 1, $maxFinger - 1);
    //                     $num = rand($maxNegative, $maxFinger);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= $maxFinger); // مجموع مناسب لليد

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 1,
    //         ]);
    //     }

    //     // 100 سؤال → عشرات (1-99)
    //     $maxTen = 99;
    //     for ($i = 0; $i < 100; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 3; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, $maxTen);
    //                 } else {
    //                     $maxNegative = -min($numbers[0] - 1, $maxTen - 1);
    //                     $num = rand($maxNegative, $maxTen);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= $maxTen);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 1, // مختلف عن الأول
    //         ]);
    //     }
    // }

    public function three2()
    {
        // 100 soru → birler basamak (max 9)
        for ($i = 0; $i < 50; $i++) {
            do {
                $numbers = [];
                for ($j = 0; $j < 4; $j++) {
                    if ($j == 0) {
                        $num = rand(1, 9);
                        $first = $num;
                    } else if ($j == 1) {
                        if ($first <= 4)
                            $num = rand(-$first + 1, 9);
                        else if ($first == 5)
                            $num = rand(1, 4);
                        else {
                            switch ($first) {
                                case 6:
                                    $num = rand(-1, 5);
                                    break;
                                case 7:
                                    $num = rand(-2, 4);
                                    break;
                                case 8:
                                    $num = rand(-3, 3);
                                    break;
                                case 9:
                                    $num = rand(-4, 2);
                                    break;
                            }
                        }
                        $second = $first + $num;
                    } else if ($j == 2) {
                        if ($second <= 4)
                            $num = rand(-$second + 1, 9);
                        else if ($second == 5)
                            $num = rand(1, 4);
                        else {
                            switch ($second) {
                                case 6:
                                    $num = rand(-1, 5);
                                    break;
                                case 7:
                                    $num = rand(-2, 4);
                                    break;
                                case 8:
                                    $num = rand(-3, 3);
                                    break;
                                case 9:
                                    $num = rand(-4, 2);
                                    break;
                            }
                        }
                        $three = $second + $num;
                    } else if ($j == 3) {
                        if ($three <= 4)
                            $num = rand(-$three + 1, 9);
                        else if ($three == 5)
                            $num = rand(1, 4);
                        else {
                            switch ($three) {
                                case 6:
                                    $num = rand(-1, 5);
                                    break;
                                case 7:
                                    $num = rand(-2, 4);
                                    break;
                                case 8:
                                    $num = rand(-3, 3);
                                    break;
                                case 9:
                                    $num = rand(-4, 2);
                                    break;
                            }
                        }
                    }
                    $numbers[] = $num;
                }
                $sum = array_sum($numbers);
            } while ($sum < 0 || $sum >= 9);

            Levelthreequestio::create([
                'question' => implode('|', $numbers),
                'answer' => $sum,
                'level_id' => 3,
                'question_id' => 2,
            ]);
        }

        // 100 soru → onlar basamak (max 99) → birler basamağı mantığı uygulandı
        for ($i = 0; $i < 150; $i++) {
            do {
                $numbers = [];
                for ($j = 0; $j < 4; $j++) {
                    if ($j == 0) {
                        $num = rand(1, 99);
                        $birlerFirst = $num % 10;
                        $first = $num;
                    } 
                    else if ($j == 1) {
                        if ($first <= 49){
                            $num = rand(-$first + 1, 99);
                        $bilerIki = $num % 10;
                        }
                        if ($birlerFirst <= 4) {
                            $num = rand(-$birlerFirst + 1, 99);
                        } else if ($first == 5) {
                            $num = rand(1, 4);
                        }else{
                            switch ($birlerFirst) {
                                case 6:
                                    $num = rand(-1, 5);
                                    break;
                                case 7:
                                    $num = rand(-2, 4);
                                    break;
                                case 8:
                                    $num = rand(-3, 3);
                                    break;
                                case 9:
                                    $num = rand(-4, 2);
                                    break;
                            }
                        }
                        $bilerSecond = $birlerFirst + $bilerIki;
                    } 
                        else if ($first == 50) {
                            $num = rand(1, 49);
                        } 
                        else {
                            switch ($first) {
                                case 51:
                                    $num = rand(-1, 48);
                                    break;
                                case 52:
                                    $num = rand(-2, 47);
                                    break;
                                case 53:
                                    $num = rand(-3, 46);
                                    break;
                                case 54:
                                    $num = rand(-4, 45);
                                    break;
                                // 55-99 arası için mantık aynı şekilde
                            }
                        }
                        $second = $first + $num;
                    }
                    else if ($j == 2) {
                        if ($second <= 49)
                            $num = rand(-$second + 1, 99);
                        else if ($second == 50)
                            $num = rand(1, 49);
                        else {
                            switch ($second) {
                                case 51:
                                    $num = rand(-1, 48);
                                    break;
                                case 52:
                                    $num = rand(-2, 47);
                                    break;
                                case 53:
                                    $num = rand(-3, 46);
                                    break;
                                case 54:
                                    $num = rand(-4, 45);
                                    break;
                            }
                        }
                        $three = $second + $num;
                    } else if ($j == 3) {
                        if ($three <= 49)
                            $num = rand(-$three + 1, 99);
                        else if ($three == 50)
                            $num = rand(1, 49);
                        else {
                            switch ($three) {
                                case 51:
                                    $num = rand(-1, 48);
                                    break;
                                case 52:
                                    $num = rand(-2, 47);
                                    break;
                                case 53:
                                    $num = rand(-3, 46);
                                    break;
                                case 54:
                                    $num = rand(-4, 45);
                                    break;
                            }
                        }
                    }
                    $numbers[] = $num;
                }
                $sum = array_sum($numbers);
            } while ($sum < 0 || $sum >= 99);

            Levelthreequestio::create([
                'question' => implode('|', $numbers),
                'answer' => $sum,
                'level_id' => 3,
                'question_id' => 2,
            ]);
        }
    }





    // public function three3()
    // {
    //     // 100 soru → birler basamak (max 9)
    //     for ($i = 0; $i < 50; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 5; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 9); // tek basamak
    //                 } else {
    //                     $num = rand(-3, 9);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 9);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 3,
    //         ]);
    //     }

    //     // 100 soru → onlar basamak (max 99)
    //     for ($i = 0; $i < 150; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 5; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 99); // iki basamak olabilir
    //                 } else {
    //                     $num = rand(-30, 99);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 99);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 3, // farklı olsun diye
    //         ]);
    //     }
    // }

    // public function three4()
    // {
    //     // 100 soru → birler basamak (max 9)
    //     for ($i = 0; $i < 50; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 6; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 9); // tek basamak
    //                 } else {
    //                     $num = rand(-3, 9);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 9);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 4,
    //         ]);
    //     }

    //     // 100 soru → onlar basamak (max 99)
    //     for ($i = 0; $i < 150; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 6; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 99); // iki basamak olabilir
    //                 } else {
    //                     $num = rand(-30, 99);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 99);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 4, // farklı olsun diye
    //         ]);
    //     }
    // }

    // public function three5()
    // {
    //     // 100 soru → birler basamak (max 9)
    //     for ($i = 0; $i < 50; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 7; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 9); // tek basamak
    //                 } else {
    //                     $num = rand(-3, 9);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 9);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 5,
    //         ]);
    //     }

    //     // 100 soru → onlar basamak (max 99)
    //     for ($i = 0; $i < 150; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 7; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 99); // iki basamak olabilir
    //                 } else {
    //                     $num = rand(-30, 99);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 99);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 5, // farklı olsun diye
    //         ]);
    //     }
    // }

    // public function three6()
    // {
    //     // 100 soru → birler basamak (max 9)
    //     for ($i = 0; $i < 50; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 10; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 9); // tek basamak
    //                 } else {
    //                     $num = rand(-3, 9);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 9);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 6,
    //         ]);
    //     }

    //     // 100 soru → onlar basamak (max 99)
    //     for ($i = 0; $i < 100; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 10; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(1, 99); // iki basamak olabilir
    //                 } else {
    //                     $num = rand(-30, 99);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 99);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 6, // farklı olsun diye
    //         ]);
    //     }
    // }
    // public function three7()
    // {
    //     // 100 soru → birler basamak (max 9)
    //     for ($i = 0; $i < 50; $i++) {
    //         do {
    //             $numbers = [];
    //             for ($j = 0; $j < 3; $j++) {
    //                 if ($j == 0) {
    //                     $num = rand(100, 900); // tek basamak
    //                 } else {
    //                     $num = rand(-300, 900);
    //                 }
    //                 $numbers[] = $num;
    //             }
    //             $sum = array_sum($numbers);
    //         } while ($sum < 0 || $sum >= 999);

    //         Levelthreequestio::create([
    //             'question' => implode('|', $numbers),
    //             'answer' => $sum,
    //             'level_id' => 3,
    //             'question_id' => 7,
    //         ]);
    //     }
    // }
}
