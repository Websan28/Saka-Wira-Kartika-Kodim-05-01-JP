<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasPaymentController;
use App\Http\Controllers\KridaSkkController;
use App\Http\Controllers\MeetingLmsController;
use App\Http\Controllers\SuperAdminAccountController;
use App\Models\Krida;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN UMUM (PUBLIK — 5 KRIDA + DETAIL 1 KRIDA + KEGIATAN + PENDAFTARAN)
Route::get('/', function () {
    $kridas = Krida::with('skks')->get();
    $activities = DB::table('activities')
        ->leftJoin('kridas', 'activities.krida_id', '=', 'kridas.id')
        ->leftJoin('users', 'activities.posted_by', '=', 'users.id')
        ->select('activities.*', 'kridas.name as krida_name', 'users.name as poster_name')
        ->orderByDesc('activities.activity_date')
        ->get();

    return view('public.home', compact('kridas', 'activities'));
})->name('home');

Route::get('/krida/{slug}', [MeetingLmsController::class, 'showPublicKrida'])->name('public.krida');
Route::post('/pendaftaran', [ApplicantController::class, 'storePublic'])->name('public.register');

// 2. LOGIN SATU PINTU & LOGOUT
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/ganti-password', [AuthController::class, 'showPasswordChange'])->middleware('auth')->name('password.change');
Route::put('/ganti-password', [AuthController::class, 'updatePassword'])->middleware(['auth', 'password.changed'])->name('password.change.update');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/akun/username', [AuthController::class, 'showUsernameChange'])->name('account.username');
    Route::patch('/akun/username', [AuthController::class, 'updateUsername'])->name('account.username.update');
});

// 3. PORTAL PESERTA (KHUSUS ROLE PESERTA)
Route::middleware(['auth', 'password.changed', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/', function () {
        $user = auth()->user();
        $payments = DB::table('kas_payments')->where('user_id', $user->id)->orderByDesc('id')->get();
        $weeklyRate = (int) (DB::table('kas_settings')->where('angkatan', $user->angkatan)->value('weekly_rate') ?? 5000);
        $activities = DB::table('activities')->orderByDesc('activity_date')->get();
        $myAttendances = DB::table('attendances')->where('user_id', $user->id)->get()->keyBy('activity_id');

        return view('peserta.dashboard', compact('payments', 'weeklyRate', 'activities', 'myAttendances'));
    })->name('dashboard');

    Route::post('/kas/bayar', [KasPaymentController::class, 'store'])->name('kas.store');
    Route::post('/jadwal/{activityId}/izin', [AttendanceController::class, 'submitIzin'])->name('izin.submit');
    Route::post('/skk/{skkId}/ajukan', [KridaSkkController::class, 'submitSkk'])->name('skk.submit');
    Route::get('/lms', [MeetingLmsController::class, 'indexPeserta'])->name('lms');
    Route::post('/lms/{meetingId}/kuis', [MeetingLmsController::class, 'submitQuiz'])->name('lms.quiz.submit');
});

// 4. PANEL PENGURUS / KAKAK TINGKAT (5 PERAN RBAC)
Route::middleware(['auth', 'password.changed', 'role:super_admin,ketua,bendahara,sekretaris,pj_krida'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $kridas = Krida::all();
        $applicants = DB::table('applicants')->where('status', 'pending')->orderByDesc('id')->get();
        $pendingKas = DB::table('kas_payments')
            ->join('users', 'kas_payments.user_id', '=', 'users.id')
            ->select('kas_payments.*', 'users.name as member_name', 'users.nta')
            ->where('kas_payments.status', 'pending')
            ->orderByDesc('kas_payments.id')
            ->get();
        $totalIncome = (int) DB::table('kas_payments')->where('status', 'paid')->sum('amount');
        $totalExpense = (int) DB::table('kas_expenses')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        $activityQuery = DB::table('activities')
            ->leftJoin('kridas', 'activities.krida_id', '=', 'kridas.id')
            ->select('activities.*', 'kridas.name as krida_name')
            ->orderByDesc('activities.activity_date');
        if (auth()->user()->role === 'pj_krida') {
            $activityQuery->where('activities.krida_id', auth()->user()->krida_id);
        }
        $activities = $activityQuery->get();
        $membersQuery = User::where('role', 'peserta')->where('status', 'Aktif');
        if (auth()->user()->role === 'pj_krida') {
            $membersQuery->where('krida_id', auth()->user()->krida_id);
        }
        $members = $membersQuery->orderBy('name')->get();
        $attendancesQuery = DB::table('attendances');
        if (auth()->user()->role === 'pj_krida') {
            $attendancesQuery->whereIn('activity_id', $activities->pluck('id'))
                ->whereIn('user_id', $members->pluck('id'));
        }
        $attendances = $attendancesQuery->get()->groupBy('activity_id');
        $allUsers = User::with('krida')->orderBy('role')->orderBy('name')->get();
        $meetings = DB::table('meetings')
            ->where('angkatan', auth()->user()->angkatan)
            ->orderBy('meeting_number')
            ->get();
        $pendingSkk = DB::table('member_skk_submissions')
            ->join('users', 'member_skk_submissions.user_id', '=', 'users.id')
            ->join('krida_skks', 'member_skk_submissions.krida_skk_id', '=', 'krida_skks.id')
            ->join('kridas', 'krida_skks.krida_id', '=', 'kridas.id')
            ->where('member_skk_submissions.status', 'pending')
            ->when(auth()->user()->role === 'pj_krida', fn ($query) => $query->where('kridas.id', auth()->user()->krida_id))
            ->select('member_skk_submissions.*', 'users.name as member_name', 'users.nta', 'krida_skks.title as skk_title', 'kridas.name as krida_name')
            ->orderBy('member_skk_submissions.created_at')
            ->get();
        $auditLogs = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.actor_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as actor_name')
            ->orderByDesc('audit_logs.id')
            ->limit(15)
            ->get();

        return view('admin.dashboard', compact(
            'kridas', 'applicants', 'pendingKas', 'totalIncome',
            'totalExpense', 'netBalance', 'activities', 'members',
            'attendances', 'allUsers', 'auditLogs', 'meetings', 'pendingSkk'
        ));
    })->name('dashboard');

    Route::middleware('role:super_admin,ketua,bendahara')->group(function () {
        Route::patch('/kas/{paymentId}/verify', [KasPaymentController::class, 'verify'])->name('kas.verify');
        Route::post('/kas/expense', [KasPaymentController::class, 'storeExpense'])->name('kas.expense');
    });

    Route::middleware('role:super_admin,ketua,sekretaris')->post('/pendaftar/{applicantId}/accept', [ApplicantController::class, 'accept'])->name('applicants.accept');

    Route::middleware('role:super_admin,ketua,sekretaris,pj_krida')->group(function () {
        Route::post('/kegiatan', [ActivityController::class, 'store'])->name('activities.store');
        Route::delete('/kegiatan/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');
        Route::post('/presensi/{activityId}/user/{userId}', [AttendanceController::class, 'recordByAdmin'])->name('presensi.record');
    });

    Route::middleware('role:super_admin,ketua,pj_krida')->group(function () {
        Route::patch('/krida/{kridaId}/toggle/{field}', [KridaSkkController::class, 'toggleAccess'])->name('krida.toggle');
        Route::patch('/skk/{submissionId}/verify', [KridaSkkController::class, 'verifySkk'])->name('skk.verify');
        Route::patch('/lms/{meetingId}/toggle/{field}', [MeetingLmsController::class, 'toggleMeetingLock'])->name('lms.toggle');
    });

    Route::middleware('role:super_admin')->prefix('akun')->name('accounts.')->group(function () {
        Route::post('/', [SuperAdminAccountController::class, 'store'])->name('store');
        Route::patch('/{userId}/reset-password', [SuperAdminAccountController::class, 'resetPassword'])->name('reset');
        Route::patch('/{userId}/role', [SuperAdminAccountController::class, 'updateRole'])->name('role.update');
        Route::delete('/{userId}', [SuperAdminAccountController::class, 'destroy'])->name('destroy');
    });
});
