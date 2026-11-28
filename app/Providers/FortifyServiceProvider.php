<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

// ============================================
// REDIRECCIÓN DESPUÉS DE INICIAR SESIÓN
// ============================================

$this->app->singleton(
    \Laravel\Fortify\Contracts\LoginResponse::class,
    function () {
        return new class implements \Laravel\Fortify\Contracts\LoginResponse {

            public function toResponse($request)
            {
                if ($request->wantsJson()) {
                    return response()->json([], 200);
                }

                $productoId = $request->input('return_product');

                if (
                    is_string($productoId) &&
                    preg_match('/^(?:[0-9]+|[a-f0-9]{24})$/i', $productoId)
                ) {
                    return redirect()
                        ->route('productos.show', ['id' => $productoId])
                        ->with('abrir_registro_precio', true);
                }

                return redirect()->intended(route('home'));
            }
        };
    }
);

// ============================================
// REDIRECCIÓN DESPUÉS DE CREAR UNA CUENTA
// ============================================

$this->app->singleton(
    \Laravel\Fortify\Contracts\RegisterResponse::class,
    function () {
        return new class implements \Laravel\Fortify\Contracts\RegisterResponse {

            public function toResponse($request)
            {
                if ($request->wantsJson()) {
                    return response()->json([], 201);
                }

                $productoId = $request->input('return_product');

                if (
                    is_string($productoId) &&
                    preg_match('/^(?:[0-9]+|[a-f0-9]{24})$/i', $productoId)
                ) {
                    return redirect()
                        ->route('productos.show', ['id' => $productoId])
                        ->with('abrir_registro_precio', true);
                }

                return redirect()->intended(route('home'));
            }
        };
    }
);

        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureAuthentication();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);

        ResetPassword::createUrlUsing(static function (User $user, #[\SensitiveParameter] string $token): string {
            return rtrim(config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'correo' => $user->getEmailForPasswordReset(),
            ], absolute: false);
        });
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn () => view('pages::auth.login'));
        Fortify::verifyEmailView(fn () => view('pages::auth.verify-email'));
        Fortify::confirmPasswordView(fn () => view('pages::auth.confirm-password'));
        Fortify::registerView(fn () => view('pages::auth.register'));
        Fortify::resetPasswordView(fn () => view('pages::auth.reset-password'));
        Fortify::requestPasswordResetLinkView(fn () => view('pages::auth.forgot-password'));
    }

    private function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request): ?User {
            $user = User::where('correo', $request->input('correo'))->first();

            return $user && $this->passwordMatches($user, $request->input('password')) ? $user : null;
        });

        Fortify::confirmPasswordsUsing(
            fn (User $user, #[\SensitiveParameter] ?string $password): bool =>
                $password !== null && $this->passwordMatches($user, $password)
        );
    }

    private function passwordMatches(User $user, #[\SensitiveParameter] string $password): bool
    {
        $hash = $user->contrasena;

        if (! is_string($hash) || password_get_info($hash)['algo'] === null) {
            return false;
        }

        try {
            return Hash::check($password, $hash);
        } catch (\RuntimeException) {
            return false;
        }
    }
    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by(
                $request->session()->get('login.id')
            );
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(
                Str::lower($request->input('correo')).'|'.$request->ip()
            );

            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}