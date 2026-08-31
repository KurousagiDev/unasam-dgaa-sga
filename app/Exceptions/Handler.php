<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        ValidationException::class,
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception $e
     * @return void
     */
    public function report(Exception $e)
    {
        try {
            // Log::error($e->getMessage());  // Log the message
            // Log::error($e->getTraceAsString());  // Log the stack trace

            if (user() && user()->administrador()) {
                config(['app.debug' => true]);
            }

            // Call parent report method
            parent::report($e);
        } catch (Exception $ex) {
            // Log the new exception if something goes wrong in the parent method
            Log::emergency('Exception while reporting: ' . $ex->getMessage());
        }
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Exception $e
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $e)
    {
        /*
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }

*/
        if ($e instanceof AuthorizationException) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'No autorizado',
                    'message' => $e->getMessage()
                ], 403);
            }
        }
        //  if (config('app')['debug']) {
        return parent::render($request, $e);
        //  }

    }
}
