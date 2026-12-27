<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    //
    public function index()
    {
        $title = "SI-EDOM UMUKA";
        return view('auth/login', compact('title'));
    }

    /**
     * Redirect pengguna ke layar login Google Workspace UMUKA (OIDC).
     */
    public function redirectToGoogle()
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->with(
                'sso_error',
                'SSO Google UMUKA belum dikonfigurasi pada environment ini. Silakan login menggunakan NIM / Email.'
            );
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Callback Google OIDC -> verifikasi id_token di API SIAKAD (/auth-google) -> buat session SI-EDOM sesuai role.
     */
    public function handleGoogleCallback(Request $request)
    {
        if ($request->filled('error')) {
            $errCode = (string) $request->query('error');
            $msg = ($errCode === 'access_denied')
                ? 'Login dengan Google dibatalkan.'
                : 'Autentikasi Google gagal (' . $errCode . '). Silakan coba lagi.';
            return redirect()->route('login')->with('sso_error', $msg);
        }

        $expectedState = (string) $request->session()->pull('state', '');
        $incomingState = (string) $request->query('state', '');
        if ($expectedState === '' || $incomingState === '' || !hash_equals($expectedState, $incomingState)) {
            return redirect()->route('login')->with(
                'sso_error',
                'Sesi login Google kedaluwarsa. Silakan klik tombol Masuk dengan Google kembali.'
            );
        }

        $authCode = (string) $request->query('code', '');
        if ($authCode === '') {
            return redirect()->route('login')->with(
                'sso_error',
                'Kode otorisasi Google tidak ditemukan. Silakan coba lagi.'
            );
        }

        try {
            $tokenResponse = Socialite::driver('google')->getAccessTokenResponse($authCode);
        } catch (\Throwable $e) {
            Log::warning('SIEDOM Google OAuth token exchange error', ['message' => $e->getMessage()]);
            return redirect()->route('login')->with(
                'sso_error',
                'Gagal memproses respon dari Google. Silakan coba lagi atau gunakan login lokal.'
            );
        }

        $idToken = (string) ($tokenResponse['id_token'] ?? '');
        if ($idToken === '') {
            return redirect()->route('login')->with(
                'sso_error',
                'Google tidak mengembalikan id_token OIDC. Pastikan scope openid aktif.'
            );
        }

        try {
            $apiUrl = rtrim((string) config('setting.second_url'), '/') . '/auth-google';
            $http = Http::timeout(15);
            if (app()->environment('local') || env('CURL_SSL_VERIFY', true) === false) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($apiUrl, [
                'id_token' => $idToken,
            ]);

            $result = $response->json();
            if (!is_array($result)) {
                return redirect()->route('login')->with('sso_error', 'Gagal menghubungi server autentikasi API SIAKAD.');
            }

            if (isset($result['error'])) {
                return redirect()->route('login')->with('sso_error', $result['error']);
            }

            if (!$response->successful() || empty($result['success']) || empty($result['token'])) {
                return redirect()->route('login')->with('sso_error', 'Respon autentikasi SSO dari API tidak valid.');
            }

            $tipe = (string) $result['success'];
            $data = (array) ($result['data'] ?? []);
            $smtta = (array) ($result['smtta'][0] ?? []);
            $token = (string) $result['token'];

            // Isolasi session total (cegah sisa role sebelumnya di komputer bersama) + anti Session Fixation
            $request->session()->flush();
            $request->session()->regenerate(true);

            Session::put('session_tahun', $smtta['tahun'] ?? null);
            Session::put('session_semester', $smtta['semester'] ?? null);
            Session::put('session_nama_tahunakademik', $smtta['tahun_ajaran'] ?? null);
            Session::put('id_mreg', $smtta['id_mreg'] ?? null);
            Session::put('token', $token);
            Session::put('auth_via', 'google');

            if ($tipe === 'Pegawai') {
                Session::put('tipe', 'Pegawai');
                Session::put('username', $data['username'] ?? null);
                Session::put('nama', $data['nama'] ?? null);
                Session::put('jabatan', $data['jabatan'] ?? null);
                Session::put('nm_module', $data['nm_module'] ?? null);
                Session::put('kode_fakultas', $data['kode_fakultas'] ?? null);
                return redirect('/admin/dashboard');
            }

            if ($tipe === 'Mahasiswa') {
                $canonicalNim = strtoupper(trim((string) ($data['nim'] ?? '')));
                Session::put('tipe', 'Mahasiswa');
                Session::put('session_nim', $canonicalNim);
                Session::put('username', $canonicalNim);
                Session::put('gender', $data['jenis_kelamin'] ?? null);
                Session::put('nama', $data['nama_mahasiswa'] ?? null);
                Session::put('kode_program_studi', $data['kode_program_studi'] ?? null);
                Session::put('id_mhs', $data['id_mhs'] ?? null);
                return redirect()->route('dashboard');
            }

            if ($tipe === 'Dosen') {
                $kaprodi = $data['pimpinan_prodi'] ?? null;
                Session::put('tipe', 'Dosen');
                Session::put('username', $data['email_login'] ?? null);
                Session::put('nama', $data['nama_dosen'] ?? null);
                Session::put('kode_program_studi', $data['kode_prodi'] ?? null);
                Session::put('kaprodi', $kaprodi);
                Session::put('is_kaprodi', !empty($kaprodi));
                Session::put('dosen_wali', $data['dosen_wali'] ?? null);
                Session::put('id_pegawai', $data['id_pegawai'] ?? null);
                return redirect()->route('dosen.dashboard');
            }

            return redirect()->route('login')->with('sso_error', 'Tipe pengguna tidak dikenal.');
        } catch (\Throwable $e) {
            Log::error('SIEDOM Google SSO API exchange error', ['message' => $e->getMessage()]);
            return redirect()->route('login')->with('sso_error', 'Terjadi kesalahan sistem saat verifikasi SSO.');
        }
    }

    public function make_session_pegawa(Request $request)
    {

        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('tipe', 'Pegawai');
        Session::put('username', $request->username);
        Session::put('nama', $request->nama);
        Session::put('jabatan', $request->jabatan);
        Session::put('nm_module', $request->nm_module);
        Session::put('kode_fakultas', $request->kode_fakultas);
        Session::put('token', $request->token);
        Session::put('id_mreg', $request->id_mreg);

        return true;
    }


    public function make_session_mahasiswa(Request $request)
    {


        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nim', $request->nim);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('tipe', 'Mahasiswa');
        Session::put('username', $request->username);
        Session::put('gender', $request->gender);
        Session::put('nama', $request->nama);
        Session::put('kode_program_studi', $request->kode_program_studi);
        Session::put('token', $request->token);
        Session::put('id_mhs', $request->id_mhs);
        Session::put('id_mreg', $request->id_mreg);

        return true;
    }

    public function make_session_dosen(Request $request)
    {
        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('tipe', 'Dosen');
        Session::put('username', $request->username);
        Session::put('nama', $request->nama);
        Session::put('kode_program_studi', $request->kode_program_studi);
            // kaprodi flag: payload dari login JS menggunakan key "kaprodi" (result.data.pimpinan_prodi)
        $kaprodi = $request->kaprodi ?? $request->pimpinan_prodi ?? null;
        Session::put('kaprodi', $kaprodi);
        Session::put('is_kaprodi', !empty($kaprodi));
        Session::put('dosen_wali', $request->dosen_wali);
        Session::put('id_pegawai', $request->id_pegawai);
        Session::put('token', $request->token);
        Session::put('id_mreg', $request->id_mreg);
        

        return true;
    }

    public function logout()
    {
        Session::flush();
        return true;
    }

    public function ssoLogin(Request $request)
    {
        $payload = $request->query('payload');
        $sig = $request->query('sig');
        $secret = env('SSO_SIEDOM_SECRET', 'sso-secret-siedom-123');
        
        if (!$payload || !$sig) {
            return redirect(route('login'))->with('error', 'Token SSO tidak ditemukan');
        }

        $expected_sig = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expected_sig, $sig)) {
            return redirect(route('login'))->with('error', 'SSO Signature tidak valid');
        }
        
        $data = json_decode(base64_decode($payload), true);
        if (time() - $data['ts'] > 300) { // 5 minutes expiry
            return redirect(route('login'))->with('error', 'Link SSO sudah kadaluarsa');
        }

        // Override tahun & semester dengan request jika ada (dari dropdown filter)
        if ($request->has('req_tahun') && $request->has('req_semester')) {
            $data['tahun'] = $request->query('req_tahun');
            $data['semester'] = $request->query('req_semester');
            unset($data['id_mreg']); // Hapus id_mreg lama agar diganti sesuai tahun & semester baru
            unset($data['tahun_ajaran']); // Hapus nama tahun ajaran lama
        }

        // Jika id_mhs kosong, cari di database berdasarkan NIM
        if (empty($data['id_mhs'])) {
            $mhs = DB::table('akd_mahasiswa')->where('nim', $data['nim'])->first();
            if ($mhs) {
                $data['id_mhs'] = $mhs->id_mhs;
                $data['nama'] = $mhs->nama_mahasiswa;
                $data['gender'] = $mhs->jenis_kelamin;
                if (empty($data['kode_program_studi'])) {
                    $data['kode_program_studi'] = $mhs->kode_program_studi;
                }
            }
        }

        // Jika id_mreg kosong, cari berdasarkan tahun & semester
        if (empty($data['id_mreg'])) {
            $mreg = DB::table('akd_mreg')->where('tahun', $data['tahun'])->where('semester', $data['semester'])->first();
            if ($mreg) {
                $data['id_mreg'] = $mreg->id_mreg;
                $smt_label = $mreg->semester == '1' ? 'Semester Ganjil' : 'Semester Genap';
                $data['tahun_ajaran'] = $smt_label . ' ' . $mreg->tahun_akademik;
            }
        }
        
        Session::put('session_tahun', $data['tahun']);
        Session::put('session_semester', $data['semester']);
        Session::put('session_nim', $data['nim']);
        Session::put('session_nama_tahunakademik', $data['tahun_ajaran']);
        Session::put('tipe', 'Mahasiswa');
        Session::put('username', $data['username']);
        Session::put('gender', $data['gender']);
        Session::put('nama', $data['nama']);
        Session::put('kode_program_studi', $data['kode_program_studi']);
        Session::put('token', $data['token']);
        Session::put('id_mhs', $data['id_mhs']);
        Session::put('id_mreg', $data['id_mreg']);
        
        return redirect('/home');
    }
}
