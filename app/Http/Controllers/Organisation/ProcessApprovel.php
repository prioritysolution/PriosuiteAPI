<?php

namespace App\Http\Controllers\Organisation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Config;
use App\Models\OrgUser;
use Illuminate\Http\Exceptions\HttpResponseException;
use Exception;
use Session;
use Illuminate\Support\Facades\DB;
use \stdClass;

class ProcessApprovel extends Controller
{
    public function get_apprv_list(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required',
            'org_id' => 'required'
        ]);

        if ($validator->passes()) {

            try {

                $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
                if (!$sql) {
                    throw new Exception;
                }
                $org_schema = $sql[0]->db;
                $db = Config::get('database.connections.mysql');
                $db['database'] = $org_schema;
                config()->set('database.connections.coops', $db);

                $sql = DB::connection('coops')->select("Call USP_GET_MEM_APPRV_INFO(?);", [$request->branch_id]);

                if (!$sql) {
                    throw new Exception;
                }


                return response()->json([
                    'message' => 'Success',
                    'details' => $sql,
                ], 200);
            } catch (Exception $ex) {

                $response = response()->json([
                    'message' => 'Error Found',
                    'details' => $ex->getMessage(),
                ], 400);

                throw new HttpResponseException($response);
            }
        } else {

            $errors = $validator->errors();

            $response = response()->json([
                'message' => 'Invalid data send',
                'details' => $errors->messages(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function process_kyc_approve(Request $request){
        $validator = Validator::make($request->all(), [
            'appl_id' => 'required',
            'apprv_status' => 'required',
            'org_id' => 'required'
        ]);

        if ($validator->passes()) {

            try {

                $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
                if (!$sql) {
                    throw new Exception;
                }
                $org_schema = $sql[0]->db;
                $db = Config::get('database.connections.mysql');
                $db['database'] = $org_schema;
                config()->set('database.connections.coops', $db);

                $sql = DB::connection('coops')->select("Call USP_APPRV_KYC_APPL(?,?,?,?);", [$request->appl_id,$request->apprv_status,auth()->user()->Id,$request->remarks]);

                if (!$sql) {
                    throw new Exception;
                }


                return response()->json([
                    'message' => 'Success',
                    'details' => $sql,
                ], 200);
            } catch (Exception $ex) {

                $response = response()->json([
                    'message' => 'Error Found',
                    'details' => $ex->getMessage(),
                ], 400);

                throw new HttpResponseException($response);
            }
        } else {

            $errors = $validator->errors();

            $response = response()->json([
                'message' => 'Invalid data send',
                'details' => $errors->messages(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }
}
