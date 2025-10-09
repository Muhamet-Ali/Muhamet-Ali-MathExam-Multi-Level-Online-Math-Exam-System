<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use App\Models\Score;

use App\Models\Levelonequestion;
use App\Models\Leveltwoquestion;
// use App\Models\Levelthreequestion;
// use App\Models\Levelfourquestion;
// use App\Models\Levelfivequestion;
// use App\Models\Levelsixquestion;
// use App\Models\Levelsevenquestion;


class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $adminName = $request->input('adminName');
        $adminPassword = $request->input('adminPassword');

        // DB'den admin bul
        $admin = Admin::where('adminName', $adminName)
            ->where('adminPassword', $adminPassword) // düz şifreyle
            ->first();

        if ($admin) {
            // session aç
            session(['admin' => $admin->adminName]);
            session(['admin_logged_in' => true]); // Middleware için bu gerekli

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', '❌ Hatalı kullanıcı adı veya şifre!');
    }

    public function home()
    {
        if (!session()->has('admin')) {
            return redirect()->route('admin.loginForm');
        }
        return view('admin.dashboard', ['adminName' => session('admin')]);
    }

    public function logout()
    {
        session()->forget('admin');
        session()->forget('admin_logged_in'); // Her ikisini de temizle
        return redirect()->route('admin.loginForm');
    }

    public function addStudent()
    {
        $levels = Level::all(); // Tüm seviyeleri al
        return view('admin.studentAdd', compact('levels'));
    }

    public function insertStudent(Request $request)
    {
        // Formdan gelen verileri doğrula
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:100',
            'phone' => 'required|string|max:20',
            'level' => 'required|integer', // seçilen level
            'question_count' => 'required|integer',
            'time' => 'required|integer',
            'password' => 'required|string|size:5', // 5 haneli şifre
        ]);

        // Veritabanına ekle (şifreyi hash’le)
        User::create([
            'name' => $data['name'],
            'age' => $data['age'],
            'phone' => $data['phone'],
            'level_id' => $data['level'],
            'question_count' => $data['question_count'],
            'time' => $data['time'],
            'password' => bcrypt($data['password']),     // güvenli login için
            'plain_password' => $data['password'],       // admin görebilsin diye düz metin
        ]);


        return redirect()->back();
    }

    public function studentsShow()
    {
        $users = User::with('Score.Level', 'Level')->get();
        $levels = Level::all(); // Tüm seviyeleri al
        return view('admin.studentsShow', compact('users'));
    }

    public function deleteStudent($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back();
    }

    public function editStudent($id)
    {
        $levels = Level::all();
        $user = User::with('Level')->findOrFail($id);
        return view('admin.edit', compact('user', 'levels'));
    }
    public function updateStudent(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'phone' => 'required|string|max:20',
            'level_id' => 'required|exists:levels,id',
            'time' => 'required|integer|min:1',
            'question_count' => 'required|integer|min:1',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'age', 'phone', 'level_id', 'time', 'question_count']));

        return redirect()->route('admin.studentsShow');
    }

    public function questionShow()
    {
        $one = Levelonequestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        $two = Leveltwoquestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        // $three = Levelthreequestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        // $four = Levelfourquestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        // $five = Levelfivequestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        // $six = Levelsixquestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();
        // $seven = Levelsevenquestion::select('id', 'level_id', 'question', 'answer', 'question_id')->get();

        return view('admin.questionsShow', compact(['one', 'two', /*'three', 'four', 'five', 'six', 'seven'*/]));
    }

    public function edit($level, $id)
    {
    }

    public function delete($level, $id)
    {
        if ($level == 1) {
            Levelonequestion::findOrFail($id)->delete();
        } else if ($level == 2) {
            Leveltwoquestion::findOrFail($id)->delete();
        }
        // else if ($level == 3) {
        //     Levelthreequestion::findOrFail($id)->delete();
        // } 
        // else if ($level == 4) {
        //     Levelfourquestion::findOrFail($id)->delete();
        // } else if ($level == 5) {
        //     Levelfivequestion::findOrFail($id)->delete();
        // } else if ($level == 6) {
        //     Levelsixquestion::findOrFail($id)->delete();
        // } else if ($level == 7) {
        //     Levelsevenquestion::findOrFail($id)->delete();
        // }

        return redirect()->back();
    }

}
