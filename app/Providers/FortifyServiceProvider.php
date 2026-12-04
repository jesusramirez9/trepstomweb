<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\LogoutResponse;
use App\Models\User;
use App\UserStatus;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        $this->configureViews();
        $this->configureAuthentication();

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }

    /**
     * Un usuario invitado no puede entrar hasta definir su contraseña desde el correo de invitación.
     */
    protected function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request): ?User {
            $user = User::query()->where('email', Str::lower((string) $request->input('email')))->first();

            if ($user === null || ! Hash::check((string) $request->input('password'), $user->password)) {
                return null;
            }

            if ($user->status === UserStatus::Invitado) {
                throw ValidationException::withMessages([
                    'email' => 'Aún no defines tu contraseña. Usa el enlace del correo de invitación.',
                ]);
            }

            return $user;
        });
    }

    /**
     * Vistas de autenticación del equipo, con el diseño del panel.
     */
    protected function configureViews(): void
    {
        Fortify::loginView(fn (): View => view('auth.login'));

        Fortify::requestPasswordResetLinkView(fn (): View => view('auth.forgot-password'));

        Fortify::resetPasswordView(function (Request $request): View {
            $user = User::query()->where('email', (string) $request->query('email'))->first();

            return view('auth.reset-password', [
                'request' => $request,
                'isInvitation' => $user?->status === UserStatus::Invitado,
            ]);
        });
    }
}
