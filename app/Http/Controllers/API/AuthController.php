<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tbl_user;

//import Resource "PostResource"
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
//import Facade "Validator"
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{

	/**
	 * 	@OA\Post(
	 *     	operationId="checkLogin",
	 *     	tags={"Authentication"},
	 *     	summary="Authentication - Check Login",
	 *     	description="Authentication User",
	 *     	path="/auth/checkLogin",
	 *     	security={{"bearerAuth":{}}},
	 *    	@OA\RequestBody(
	 *         required=true,
	 *         description="Request Body Description",
	 *         @OA\JsonContent(
	 *             example={
	 *						"username": "admin",
	 *						"password": "admin"
	 *             },
	 *         ),
	 *     	),
	 *       @OA\Response(
	 *           response="201",
	 *           description="Ok",
	 *           @OA\JsonContent
	 *           (example={
	 *				"success": true,
	 *				"message": "Berhasil Login",
	 *               "data": {
	 *                   {
	 *						"username": "sa",
	 *						"nama": "Super Administrator",
	 *						"role": "Admin",
	 *					}
	 *				}
	 *			}),
	 *      ),
	 * 	)
	 *
	 *
	 */
	public function checkLogin(Request $request)
	{
		date_default_timezone_set('Asia/Jakarta');

		// validation
		$validator = Validator::make($request->all(), [
			'username' => 'required',
			'password' => 'required',
		]);

		if ($validator->fails()) {
			return response()->json($validator->errors(), 422);
		}

		$username = trim($request->input('username'));
		$password = $request->input('password');

		$user = tbl_user::where('username', $username)->first();

		$result = false;
		$message = "Username atau password salah";
		$data = null;

		if ($user && Hash::check($password, $user->password)) {
			$token = $this->createToken();
			$user->update([
				'api_token' => $token,
				'updated_at' => date('Y-m-d H:i:s')
			]);

			$data = tbl_user::select('user_id', 'username', 'nama', 'role', 'updated_at', 'api_token', 'token_type')
				->where('user_id', $user->user_id)
				->get();

			$result = true;
			$message = 'Login berhasil';
		} elseif ($user) {
			$message = 'Password salah';
		} else {
			$message = 'Username tidak ditemukan';
		}

		return response()->json([
			'success' => $result,
			'message' => $message,
			'data'    => $data
		], 201);
	}
// 	public function checkLogin(Request $request)
// {
//     // ... (Validasi)

//     $username = $request->input("username");
//     $password = $request->input("password");

//     // 1. Cari user berdasarkan USERNAME saja
//     $user = tbl_user::where('username', $username)->first();

//     $result = false;
//     $message = "Username atau password salah"; // Default error message
//     $data = null;

//     // 2. Cek apakah user ditemukan DAN password cocok (menggunakan HASH::CHECK)
//     if ($user && Hash::check($password, $user->password)) {
        
//         // --- LOGIN BERHASIL ---
//         $token = $this->createToken();
//         $data_update = array(
//             "api_token" => $token,
//             "updated_at" => date('Y-m-d H:i:s')
//         );

//         // Update token pada user yang sudah diverifikasi
//         $user->update($data_update);

//         // Ambil data user yang sudah di-update
//         $data = tbl_user::select('user_id', 'username', 'nama', 'role', 'updated_at', 'api_token', 'token_type')
//                         ->where('user_id', $user->user_id)
//                         ->get();
        
//         // Atur hasil sukses
//         $result = true;
//         $message = "Login berhasil";
        
//     } else if (!$user) {
//         // User tidak ditemukan
//         $message = "Username tidak ditemukan";
        
//     } else {
//         // User ditemukan, tapi password salah
//         $message = "Password salah";
//     }

//     return response()->json([
//         'success' => $result,
//         'message' => $message,
//         'data'    => $data
//     ], 201);
// }

	/**
	 * 	@OA\Post(
	 *     	operationId="register",
	 *     	tags={"Authentication"},
	 *     	summary="Authentication - Register",
	 *     	description="Post data Register",
	 *     	path="/auth/register",
	 *     	security={{"bearerAuth":{}}},
	 *    	@OA\RequestBody(
	 *         required=true,
	 *         description="Request Body Description",
	 *         @OA\JsonContent(
	 *             example={
	 *						"username": "ekoag",
	 *						"password": "ekoag",
	 *						"nama": "Eko ABdul Goffar",
	 *						"alamat": "Sukabumi",
	 *						"no_hp": "085333461216",
	 *						"email": "abc@gmail.com",
	 *						"jk": "Laki-laki",
	 *						"tgl_lhr": "1997-02-15",
	 *						"role": "Dokter",
	 * 						"rumah_sakit":null
	 *             },
	 *         ),
	 *     	),
	 *       @OA\Response(
	 *           response="201",
	 *           description="Ok",
	 *           @OA\JsonContent
	 *           (example={
	 *				"success": true,
	 *				"message": "Data berhasil disimpan"
	 *			}),
	 *      ),
	 * 	)
	 *
	 *
	 */
	public function register(Request $request)
	{

		//define validation rules
		$validator = Validator::make($request->all(), [
			'username' => 'required',
			'password' => 'required',
			'nama' => 'required',
			'alamat' => 'required',
			'no_hp' => 'required',
			'email' => 'required',
			'jk' => 'required',
			'tgl_lhr' => 'required',
			'role' => 'required'
		]);

		//check if validation fails
		if ($validator->fails()) {
			return response()->json($validator->errors(), 422);
		}

		$success = true;
		$message = 'Data berhasil disimpan';
		$input = $request->all();
		if (isset($input['password'])) {
			$input['password'] = Hash::make($input['password']);
		}
		$result = tbl_user::create($input);

		//make response JSON
		return response()->json([
			'success' => $success,
			'message' => $message,
			'data'    => $result
		], 201);
	}

	protected function createToken(): string
	{
		return hash('sha256', Str::random(20) . strtotime('now'));
	}
}
