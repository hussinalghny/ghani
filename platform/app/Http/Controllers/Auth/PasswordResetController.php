<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

/**
 * نسيت كلمة المرور: رابط بالإيميل (رمز عشوائي، 30 دقيقة، لمرة وحدة).
 * الرد نفسه دائما، سواء الحساب موجود أو لا، حتى ما ينكشف منو مسجل.
 */
class PasswordResetController extends Controller
{
    private const SENT = 'إذا الحساب مسجل وبيه إيميل، راح يوصلك رابط خلال دقائق. شيك البريد المزعج هم. إذا حسابك ما بيه إيميل، راسل الدعم على واتساب.';

    public function request()
    {
        return view('auth.forgot');
    }

    public function send(Request $request)
    {
        $data = $request->validate(['login' => ['required', 'string', 'max:120']], [], ['login' => 'رقم الهاتف أو الإيميل']);
        $login = trim($data['login']);
        $user = str_contains($login, '@')
            ? User::where('email', $login)->first()
            : User::where('phone', preg_replace('/\D+/', '', $login))->first();

        if ($user && $user->email && $user->is_active) {
            try {
                Password::broker()->sendResetLink(['email' => $user->email]);
            } catch (\Throwable $e) {
                report($e); // إعدادات البريد غلط: نسجل الخطأ وما نكشفه للزائر
            }
        }

        return back()->with('success', self::SENT);
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['password' => 'كلمة المرور']);

        $status = Password::broker()->reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password])->save();
            $user->tokens()->delete();   // يطلع من التطبيق
            $user->endWebSessions();     // ومن كل المتصفحات
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->with('error', 'الرابط منتهي أو مستخدم. اطلب رابط جديد.');
        }

        return redirect()->route('login')->with('success', 'تغيرت كلمة المرور. سجل دخولك بالكلمة الجديدة.');
    }
}
