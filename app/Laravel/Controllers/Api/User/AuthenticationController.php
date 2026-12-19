<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Mail\OtpMail;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\ApiAuthRequest;
use App\Laravel\Requests\Api\User\ForgotPasswordRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{TransformerManager, UserTransformer};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthenticationController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'api';
        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];
        $this->response_code = 400;
    }

    public function login(ApiAuthRequest $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (! $token = auth($this->guard)->attempt($credentials)) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid account credentials.';
            $this->response_code = 401;

            goto callback;
        }

        $user = auth($this->guard)->user();

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Welcome {$user->first_name} {$user->last_name}!";
        $this->response['token'] = $token;
        $this->response['token_type'] = 'Bearer';
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function check_login(PageRequest $request)
    {
        $user = auth($this->guard)->user();

        if (! $user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid/Expired token. Do refresh token.';
            $this->response_code = 401;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Hi {$user->first_name} {$user->last_name}!";
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function refresh_token(PageRequest $request)
    {
        try {
            $new_token = auth($this->guard)->refresh();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
            $this->response['msg'] = 'New access token assigned.';
            $this->response['token'] = $new_token;
            $this->response['token_type'] = 'Bearer';
            $this->response_code = 200;
        } catch (\Throwable $e) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'TOKEN_REFRESH_FAILED';
            $this->response['msg'] = 'Unable to refresh token. Please login again.';
            $this->response_code = 401;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function logout(PageRequest $request)
    {
        $user = auth($this->guard)->user();

        if ($user) {
            auth($this->guard)->logout(true);

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGOUT_SUCCESS';
            $this->response['msg'] = 'Session closed.';
            $this->response_code = 200;

            goto callback;
        }

        $this->response['status'] = false;
        $this->response['status_code'] = 'UNAUTHORIZED';
        $this->response['msg'] = 'No session found.';
        $this->response_code = 401;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function forgot_password(ForgotPasswordRequest $request)
    {
        if ($request->query('verify')) {
            $user = User::where('reset_token', $request->query('verify'))->first();
            return $this->verify_otp($request, $user);
        }

        if ($request->query('verified_token')) {
            $user = User::where('reset_token', strrev($request->query('verified_token')))->first();
            return $this->reset_password($request, $user);
        }

        $user = User::where('email', $request->get('email'))->first();

        if (! $user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'EMAIL_ADDRESS_NOT_FOUND';
            $this->response['msg'] = 'Email address not found.';
            $this->response_code = 404;

            goto callback;
        }

        if ($user->otp_created_at?->copy()->addSeconds(60) > now()) {
            $wait = (int) ceil(now()->diffInSeconds($user->otp_created_at->copy()->addSeconds(60)));

            $this->response['status'] = false;
            $this->response['status_code'] = 'TOO_MANY_REQUEST';
            $this->response['msg'] = "Please wait {$wait} seconds to request new otp.";
            $this->response_code = 429;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $user->otp = rand(100000, 999999);
            $user->otp_created_at = now();
            $user->reset_token = bin2hex(random_bytes(32));

            $user->save();

            DB::commit();

            Mail::to($user->email)->send(new OtpMail($user));

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "OTP_CREATED";
            $this->response['msg'] = "Otp succesfully sent to your email address. " . $user->reset_token;
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function verify_otp($request, $user)
    {
        if (!$user->otp) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'OTP_ALREADY_VERIFIED';
            $this->response['msg'] = "Otp is already verified, please proceed to resetting your password." . strrev($request->query('verify'));
            $this->response_code = 403;

            goto callback;
        }

        if ($user->otp !== $request->get('otp')) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'OTP_INCORRECT';
            $this->response['msg'] = "Otp is incorrect.";
            $this->response_code = 403;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $user->otp = null;

            $user->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'OTP_VERIFIED';
            $this->response['msg'] = "Otp successfully verified. " . strrev($user->reset_token);
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function reset_password($request, $user)
    {
        DB::beginTransaction();

        try {
            $user->password = bcrypt($request->input('password'));
            $user->reset_token = null;
            $user->password_changed_at = now();

            $user->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'PASSWORD_CHANGED';
            $this->response['msg'] = "Password chaged successfully.";
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
