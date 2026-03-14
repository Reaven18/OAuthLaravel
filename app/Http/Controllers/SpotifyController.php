<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SpotifyController extends Controller
{
    /**
     * Redirige al usuario a la página de autorización de Spotify.
     */
    public function redirect()
    {
        return Socialite::driver('spotify')
            // Opcional: añade scopes si quieres ver sus playlists o canciones top
            ->setScopes(['user-read-private', 'user-read-email'])
            ->redirect();
    }

    /**
     * Recibe la respuesta de Spotify.
     */
    public function callback()
    {
        try {
            $user = Socialite::driver('spotify')->user();

            // Aquí tienes toda la info del usuario y el TOKEN
            // Por ahora, solo lo mostraremos en pantalla para confirmar que funciona
            return response()->json([
                'nombre' => $user->getName(),
                'email'  => $user->getEmail(),
                'token'  => $user->token, // ¡Este es el que usaremos para la API!
                'raw'    => $user->getRaw(),
            ]);

        } catch (\Exception $e) {
            return "Error al autenticar: " . $e->getMessage();
        }
    }
}