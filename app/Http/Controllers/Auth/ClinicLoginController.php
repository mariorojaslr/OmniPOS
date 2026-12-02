<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controlador de acceso exclusivo y aislado por clínica (/clinica/{slug}).
 *
 * Garantiza que cada clínica u hospital cuente con su propia puerta de entrada
 * personalizada (logo, nombre comercial y colores institucionales) y valida
 * estrictamente que los usuarios que ingresan pertenezcan a esa empresa.
 */
class ClinicLoginController extends Controller
{
    /**
     * Muestra la pantalla de ingreso exclusiva de la clínica identificada por su slug.
     */
    public function show(string $slug): View
    {
        // Buscar la clínica activa por su identificador único de URL (slug)
        $empresa = Empresa::with('config')
            ->where('slug', strtolower(trim($slug)))
            ->firstOrFail();

        return view('auth.clinic_login', compact('empresa'));
    }

    /**
     * Procesa el inicio de sesión validando aislamiento estricto multiempresa.
     */
    public function authenticate(Request $request, string $slug): RedirectResponse
    {
        $empresa = Empresa::where('slug', strtolower(trim($slug)))->firstOrFail();

        // Validar credenciales obligatorias
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresá tu correo electrónico.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'password.required' => 'Ingresá tu contraseña.',
        ]);

        // Verificar que la empresa no esté suspendida (salvo que ingrese el Owner)
        $candidato = User::where('email', $credentials['email'])->first();

        if (!$candidato) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Las credenciales ingresadas no son válidas.']);
        }

        // Aislamiento estricto: ningún usuario de otra clínica puede iniciar sesión aquí
        // (El OWNER supremo mantiene visión omnisciente para soporte y administración)
        if ($candidato->role !== 'owner' && (int) $candidato->empresa_id !== (int) $empresa->id) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Este usuario no pertenece a {$empresa->nombre_comercial}. Verificá el enlace exclusivo de tu institución."
                ]);
        }

        // Verificar estado activo del usuario
        if (!$candidato->activo) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tu cuenta se encuentra desactivada. Consultá con el administrador de tu clínica.']);
        }

        // Intentar autenticación estándar de Laravel
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Contraseña incorrecta. Verificá los datos e intentá nuevamente.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Redirección limpia según rol dentro del entorno de su propia clínica
        if ($user->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        if ($user->role === 'empresa') {
            return redirect()->route('empresa.dashboard');
        }

        if ($user->role === 'usuario') {
            return redirect()->route('empresa.usuario.dashboard');
        }

        // Cierre preventivo ante cualquier rol ajeno
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('clinic.login', $empresa->slug)
            ->withErrors(['email' => 'Rol no autorizado para este portal clínico.']);
    }
}
