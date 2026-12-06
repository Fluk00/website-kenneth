<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;
use Auth;


class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // 5 Des 2026: logout dengan token CSRF basi (419) atau sesi habis -> tetap keluarkan, lalu ke halaman login
        $this->renderable(function (Throwable $e, $request) {
            $tokenBasi = $e instanceof \Illuminate\Session\TokenMismatchException
                || $e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException
                || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface && $e->getStatusCode() == 419);
            if ($tokenBasi && $request->is('logout')) {
                try { Auth::guard('admin')->logout(); } catch (Throwable $x) {}
                try { Auth::guard('user')->logout(); } catch (Throwable $x) {}
                try { $request->session()->invalidate(); $request->session()->regenerateToken(); } catch (Throwable $x) {}
                return redirect('login');
            }
        });
    }
}
