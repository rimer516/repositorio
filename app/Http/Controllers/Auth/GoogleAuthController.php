<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirige al usuario a la página de autenticación de Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Maneja el callback de Google OAuth.
     * Crea el usuario si no existe y le asigna el rol 'estudiante'.
     */
    public function callback()
    {
        try {
            // Obtener los datos del usuario desde Google
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('home')
                ->withErrors(['google' => 'No se pudo autenticar con Google. Intenta nuevamente.']);
        }

        // Buscar el rol 'estudiante' en la base de datos
        $rolEstudiante = Rol::where('nombreRol', 'estudiante')->first();

        if (! $rolEstudiante) {
            return redirect()->route('home')
                ->withErrors(['google' => 'El rol "estudiante" no existe en el sistema. Contacta al administrador.']);
        }

        // Buscar usuario existente por google_id o por email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // Si ya existe, actualizar el google_id y campos predeterminados si tienen 'N/A'
            $updates = [];
            if (! $user->google_id) {
                $updates['google_id'] = $googleUser->getId();
            }
            if ($user->Ci === 'N/A') {
                $updates['Ci'] = 'Google';
            }
            if ($user->fechaNacimiento === 'N/A') {
                $updates['fechaNacimiento'] = 'Google';
            }
            
            if (!empty($updates)) {
                $user->update($updates);
            }
        } else {
            // Crear nuevo usuario con datos de Google y rol 'estudiante'
            $user = User::create([
                'nombre'          => $googleUser->getName(),
                'email'           => $googleUser->getEmail(),
                'google_id'       => $googleUser->getId(),
                'password'        => bcrypt(\Illuminate\Support\Str::random(24)),
                'idRol'           => $rolEstudiante->idRol,
                'Ci'              => 'Google',          // Indicador de origen Google
                'fechaNacimiento' => 'Google',          // Indicador de origen Google
                'estado'          => true,
                'email_verified_at' => now(),         // Email verificado automáticamente vía Google
            ]);
        }

        // Iniciar sesión con el usuario
        Auth::login($user, remember: true);

        // Regenerar la sesión para prevenir session fixation
        request()->session()->regenerate();

        // Agregar mensaje de éxito para el modal
        request()->session()->flash('visitor_success', "Bienvenido(a), {$user->nombre}. Has iniciado sesión correctamente.");

        // Redirigir según el rol
        if ($user->rol && $user->rol->nombreRol === 'Administrador') {
            return redirect()->intended('/dashboard');
        }

        return redirect()->route('home');
    }
}
