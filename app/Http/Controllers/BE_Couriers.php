<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Couriers;
use Carbon\Carbon;

class BE_Couriers extends Controller
{
	public function index(Request $request)
    {
		$query  = Couriers::select([
				"id", 
				"c_name", 
				"c_phone",
				"c_email",
				"c_address",
				"c_level",
				"created_at"
			])
			->where("c_delete","0");
		
			if ($request->search) {
				$search = $request->search;
				$query->where(function($q) use ($search) {
					$q->where('c_name', 'like', "%$search%");
				});
			}
		
			// TOTAL DATA
			$recordsTotal = Couriers::where("c_delete", "0")->count();
		
			$recordsFiltered = $query->count();
		
			// ORDERING
			$columns = [
				0 => 'id',
				1 => 'c_name',
			];
		
			if ($request->order) {
				$colIndex = $request->order[0]['column'];
				$dir = $request->order[0]['dir'];
				$query->orderBy('couriers.'.$columns[$colIndex] ?? 'id', $dir);
			} else {
				$query->orderBy('couriers.id', 'DESC');
			}
		
			$start = $request->start ?? 0;
			$length = $request->length ?? 10;
		
			$data = $query->skip($start)->take($length)->get();
		
			$json_data = [];
			$no = $start + 1;
			foreach ($data as $row) {
				$json_data[] = [
					'no' => $no++,
					'courier_name' => $row->c_name,
					'courier_phone' => $row->c_phone ?? '',
					'courier_email' => $row->c_email ?? '',
					'courier_address' => $row->c_address ?? '',
					'courier_level' => $row->c_level ?? '',
					'created_at' => $row->created_at
				];
			}

		return response()->json([
			'status' => true,
			'message' => 'Data kurir',
			'draw' => intval($request->draw),
			'recordsTotal' => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data' => $json_data,
		]);
	}
	
	public function createData(Request $request)
	{
		// validasi form utama
		$validator = Validator::make($request->all(), [
			'courier_name' => ['required','string'],
			'courier_phone' => ['required','string'],
			'courier_email' => ['required','string'],
			'courier_address' => ['required','string'],
			'courier_level' => ['required','string'],
		]);
	
		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'message' => 'Validation error',
				'errors' => $validator->errors()
			],422);
		}
		
		$id = Couriers::insertGetId([
			'c_name' => $request->courier_name,
			'c_phone' => $request->courier_phone,
			'c_email' => $request->courier_email,
			'c_address' => $request->courier_address,
			'c_level' => $request->courier_level,
			'created_at' => now(),
		]);
	
		return response()->json([
			'status'=>true,
			'message'=>'kurir berhasil disimpan',
			'courier_id'=>$id
		]);		
	}
	
	// ubah company 
	public function updateData(Request $request)
	{
		// validasi form utama
		$validator = Validator::make($request->all(), [
			'courier_id' => ['required','string'],
			'courier_name' => ['required','string'],
			'courier_phone' => ['required','string'],
			'courier_email' => ['required','string'],
			'courier_address' => ['required','string'],
			'courier_level' => ['required','string'],
		]);
	
		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'message' => 'Validation error',
				'errors' => $validator->errors()
			],422);
		}
		
		$id = $request->courier_id;

		// cek email apakah sudah ?
		$cek_data = Couriers::where("id",$id)->where("c_delete","0")->first();
		if(!$cek_data){
			return response()->json([
				'status'=>false,
				'message'=>'kurir dengan ID '.$id.' tidak ditemukan!',
			],400);
		}

		$updated = Couriers::where('id', $id)->update([
			'c_name' => $request->courier_name,
			'c_phone' => $request->courier_phone,
			'c_email' => $request->courier_email,
			'c_address' => $request->courier_address,
			'c_level' => $request->courier_level,
			'updated_at' => now(),
		]);

		if($updated){
			return response()->json([
				'status'=>true,
				'message'=>'kurir berhasil diupdate',
				'courier_id'=>$id
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'kurir gagal diupdate',
				'courier_id'=>$id
			], 400);
		}
	}
	
	// hapus data
	public function deleteData(Request $request)
	{
		// validasi form utama
		$validator = Validator::make($request->all(), [
			'courier_id' => ['required','numeric'],
		]);
	
		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'message' => 'Validation error',
				'errors' => $validator->errors()
			],422);
		}
		
		$id = $request->courier_id;

		// cek email apakah sudah ?
		$cek_data = Couriers::where("id",$id)->where("c_delete","0")->first();
		if(!$cek_data){
			return response()->json([
				'status'=>false,
				'message'=>'kuurir dengan ID '.$id.' tidak ditemukan!',
			],400);
		}

		$updated = Couriers::where('id', $id)->update([
			'c_delete' => "1",
			'updated_at' => now(),
		]);

		if($updated){
			return response()->json([
				'status'=>true,
				'message'=>'kurir berhasil dihapus',
				'courier_id'=>$id
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'kurir gagal dihapus',
				'courier_id'=>$id
			], 400);
		}
	}

}
