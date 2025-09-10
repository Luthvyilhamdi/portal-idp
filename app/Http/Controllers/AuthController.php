<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Karyawan;
use App\Models\MasterKompetensi;
use App\Models\ProgramPengembanganLaporan;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard')->with('success', 'Login Admin berhasil');
            } elseif (Auth::user()->role === 'user') {
                return redirect()->route('dashboard')->with('success', 'Login User berhasil');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau Password salah',
        ])->onlyInput('username');
    }

    public function dashboard(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            // === FILTER PERIODE ===
            $bulan = $request->get('bulan', now()->month);
            $tahun = $request->get('tahun', now()->year);

            // === ADMIN DASHBOARD ===
            $totalKaryawan   = Karyawan::filterPeriode($bulan, $tahun)->count();
            $totalKompetensi = MasterKompetensi::filterPeriode($bulan, $tahun)->count();

            $readyNow = Karyawan::filterPeriode($bulan, $tahun)
                ->whereRaw('LOWER(rekomendasi) = "ready"')->count();

            $readyWithDev = Karyawan::filterPeriode($bulan, $tahun)
                ->whereRaw('LOWER(rekomendasi) = "ready with development"')->count();

            $notReady = Karyawan::filterPeriode($bulan, $tahun)
                ->whereRaw('LOWER(rekomendasi) = "not ready yet"')->count();

            $totalJobStream = Karyawan::filterPeriode($bulan, $tahun)
                ->distinct('job_stream')->count('job_stream');

            $totalJobGrade = Karyawan::filterPeriode($bulan, $tahun)
                ->distinct('job_grade')->count('job_grade');

            $totalPersonGrade = Karyawan::filterPeriode($bulan, $tahun)
                ->distinct('person_grade')->count('person_grade');

            $jobGradeDistribusi = Karyawan::filterPeriode($bulan, $tahun)
                ->select('job_grade')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('job_grade')
                ->orderBy('job_grade')
                ->pluck('total', 'job_grade');

            $personGradeDistribusi = Karyawan::filterPeriode($bulan, $tahun)
                ->select('person_grade')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('person_grade')
                ->orderBy('person_grade')
                ->pluck('total', 'person_grade');

            $karyawanPerDepartemen = Karyawan::filterPeriode($bulan, $tahun)
                ->select('departemen')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('departemen')
                ->pluck('total', 'departemen');

            $kompetensiPerJenis = MasterKompetensi::filterPeriode($bulan, $tahun)
                ->select('jenis')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('jenis')
                ->pluck('total', 'jenis');

            return view('dashboard.admin', compact(
                'totalKaryawan',
                'totalKompetensi',
                'readyNow',
                'readyWithDev',
                'notReady',
                'totalJobStream',
                'totalJobGrade',
                'totalPersonGrade',
                'jobGradeDistribusi',
                'personGradeDistribusi',
                'karyawanPerDepartemen',
                'kompetensiPerJenis',
                'bulan',
                'tahun'
            ));
        } elseif (Auth::user()->role === 'user') {
            // === USER DASHBOARD ===
            $user = Auth::user();
            $karyawan = Karyawan::where('nik', $user->username)->first();

            $totalLaporan = 0;
            $approve = $revisi = $reject = $pending = 0;
            $laporanUser = collect();

            if ($karyawan) {
                $laporanUser = ProgramPengembanganLaporan::with('karyawan')
                    ->where('karyawan_id', $karyawan->id)
                    ->paginate(10);

                $totalLaporan = ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id)->count();
                $approve = ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id)->where('validasi', 'approve')->count();
                $revisi = ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id)->where('validasi', 'revisi')->count();
                $reject = ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id)->where('validasi', 'reject')->count();
                $pending = ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id)->whereNull('validasi')->count();
            }

            return view('dashboard.user', compact(
                'laporanUser',
                'totalLaporan',
                'approve',
                'revisi',
                'reject',
                'pending'
            ));
        }

        abort(403, 'Akses ditolak');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
