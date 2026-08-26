<?php

namespace App\Http\Controllers\Organisation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Config;
use App\Models\OrgUser;
use Illuminate\Http\Exceptions\HttpResponseException;
use Exception;
use Session;
use Storage;
use Illuminate\Support\Facades\DB;
use PDO;
use \stdClass;

class ProcessVoucherEntry extends Controller
{
    public function convertToObject($array)
    {
        $object = new stdClass();
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $value = $this->convertToObject($value);
            }
            $object->$key = $value;
        }
        return $object;
    }

    public function get_head_list(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_VOUCHER_SUB_HEAD(?);", [1]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_ledger_list(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_VOUCHER_LEDG_LIST(?);", [$request->head_id]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_sub_ledger_list(Request $request)
    {
        try {
            // Fetch organization schema
            $sql = DB::select("SELECT UDF_GET_ORG_SCHEMA(?) AS db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception('Organization Schema Not Found');
            }

            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            // Get pagination parameters
            $perPage = request()->get('limit', 50); // Default items per page: 10
            $page = request()->get('page', 1); // Default page: 1
            $offset = ($page - 1) * $perPage;
            $searchQuery = $request->input('search');
            $searchQuery = ($searchQuery === '' || $searchQuery === null) ? null : $searchQuery;

            // Execute stored procedure
            $results = DB::connection('coops')->select("CALL USP_GET_SUB_LEDGER_LIST(?, ?, ?);", [$request->gl_id, $request->org_id, $searchQuery]);

            // Convert results to a collection for manual pagination
            $collection = collect($results);
            $paginatedData = $collection->slice($offset, $perPage)->values();
            $total = $collection->count();

            if ($paginatedData->isEmpty()) {
                return response()->json([
                    'message' => 'No Data Found',
                    'data' => [],
                ], 200);
            }

            return response()->json([
                'message' => 'Data Found',
                'data' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'data' => $paginatedData,
                ],
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_subledger_balance(Request $request)
    {
        try {

            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Select UDF_GET_SUB_LEDGER_BALANCE(?,?,?) As Balance;", [$request->type, $request->date, $request->subgl_id]);
            $message = $sql[0]->Balance;

            return response()->json([
                'message' => 'Data Found',
                'details' => $message,
            ], 200);
        } catch (Exception $ex) {
            DB::connection('coops')->rollBack();
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function process_voucher_posting(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trans_date' => 'required',
            'vouch_type' => 'required',
            'narration' => 'required',
            'amount' => 'required',
            'fin_id' => 'required',
            'branch_id' => 'required',
            'vouch_data' => 'required',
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
                DB::connection('coops')->beginTransaction();

                $cash_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempcashnote;");
                $cash_create_table = DB::connection('coops')->statement("Create Temporary Table tempcashnote
                                                    (
                                                        Denom_Id			Int,
                                                        Denom_In_Val		Int,
                                                        Denom_Out_Val		Int,
                                                        Denom_Amt			Numeric(18,2)
                                                    );");
                if (is_array($request->cash_details)) {
                    $cash_data = $this->convertToObject($request->cash_details);

                    foreach ($cash_data as $denom_data) {
                        $meter_insert =  DB::connection('coops')->statement("Insert Into tempcashnote (Denom_Id,Denom_In_Val,Denom_Out_Val,Denom_Amt) Values (?,?,?,?);", [$denom_data->note_id, $denom_data->in_qnty, $denom_data->out_qnty, $denom_data->tot_amount]);
                    }
                }

                $vouch_details_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists temp_vouch_data;");
                $vouch_details_create_table = DB::connection('coops')->statement("Create Temporary Table temp_vouch_data
                                                                                (
                                                                                    Gl_Id			Int,
                                                                                    Trans_Typ		Char(1),
                                                                                    Amount			Numeric(18,2),
                                                                                    Sub_Ledg_Id		Int,
                                                                                    Subledg_Narr	Varchar(100),
                                                                                    Subledg_Type	Varchar(10)
                                                                                );");
                if (is_array($request->vouch_data)) {
                    $vouch_data = $this->convertToObject($request->vouch_data);
                    foreach ($vouch_data as $vouch_details) {
                        DB::connection('coops')->statement("Insert Into temp_vouch_data (Gl_Id,Trans_Typ,Amount,Sub_Ledg_Id,Subledg_Narr,Subledg_Type) Values (?,?,?,?,?,?);", [$vouch_details->gl, $vouch_details->drCr, $vouch_details->amount, $vouch_details->subLedger, $vouch_details->ledgerNarration, isset($vouch_details->subledg_type) ? $vouch_details->subledg_type : null]);
                    }
                }

                $sql = DB::connection('coops')->statement("Call USP_ADD_VOUCHER(?,?,?,?,?,?,?,?,@error,@message,@rec_data);", [$request->trans_date, $request->vouch_type, $request->narration, $request->manual_vouch_no, $request->amount, $request->fin_id, $request->branch_id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception('Operation Error !!');
                }

                $sql = DB::connection('coops')->select("Select @error As Error,@message As Message,@rec_data As Print_Data");
                $error_No = $sql[0]->Error;
                $message = $sql[0]->Message;
                $data = $sql[0]->Print_Data;

                if ($error_No < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => $message,
                        'Data' => json_decode($data)
                    ], 200);
                }
            } catch (Exception $ex) {
                DB::connection('coops')->rollBack();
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

    public function get_adj_ledger_list()
    {
        try {

            $sql = DB::select("Select Id,Ledger_Name From mst_org_acct_ledger Where Sub_Head Not In (4,12,25) Order By Sub_Head;");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function process_adj_voucher(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trans_date' => 'required',
            'narration' => 'required',
            'fin_id' => 'required',
            'branch_id' => 'required',
            'vouch_data' => 'required',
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
                DB::connection('coops')->beginTransaction();

                $vouch_details_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempdetails;");
                $vouch_details_create_table = DB::connection('coops')->statement("Create Temporary Table tempdetails
                                                                                (
                                                                                   Gl_Id			Int,
                                                                                   Trans_Type		Char(1),
                                                                                   Amount			Numeric(18,2)
                                                                                );");
                if (is_array($request->vouch_data)) {
                    $vouch_data = $this->convertToObject($request->vouch_data);
                    foreach ($vouch_data as $vouch_details) {
                        DB::connection('coops')->statement("Insert Into tempdetails (Gl_Id,Trans_Type,Amount) Values (?,?,?);", [$vouch_details->gl, $vouch_details->drCr, $vouch_details->amount]);
                    }
                }

                $sql = DB::connection('coops')->statement("Call USP_POST_ADJ_VOUCHER(?,?,?,?,?,?,@error,@message);", [$request->trans_date, $request->manual_vouch_no, $request->narration, $request->fin_id, auth()->user()->Id, $request->branch_id]);

                if (!$sql) {
                    throw new Exception('Operation Error !!');
                }

                $sql = DB::connection('coops')->select("Select @error As Error,@message As Message");
                $error_No = $sql[0]->Error;
                $message = $sql[0]->Message;

                if ($error_No < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => $message,
                    ], 200);
                }
            } catch (Exception $ex) {
                DB::connection('coops')->rollBack();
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

    public function process_provision(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prov_date' => 'required',
            'ledg_id' => 'required',
            'prov_type' => 'required',
            'prov_perc' => 'required',
            'prov_amt' => 'required',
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
                DB::connection('coops')->beginTransaction();


                $sql = DB::connection('coops')->statement("Call USP_POST_PROVISION(?,?,?,?,?,?,@error,@message);", [$request->prov_date, $request->ledg_id, $request->prov_type, $request->prov_perc, $request->prov_amt, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception('Operation Error !!');
                }

                $sql = DB::connection('coops')->select("Select @error As Error,@message As Message");
                $error_No = $sql[0]->Error;
                $message = $sql[0]->Message;

                if ($error_No < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Provision Successfully Posted For This Year !!',
                    ], 200);
                }
            } catch (Exception $ex) {
                DB::connection('coops')->rollBack();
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

    public function get_ledger(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_ACCT_LEDGER(?,?);", [$request->vouch_type, $request->ledger_code]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_acct_type(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_ACCT_CATAG();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_main_head(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_ACCT_MAINHD(?);", [$request->acct_type]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_sub_head(Request $request)
    {
        try {
            $sql = DB::select("Select UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception;
            }
            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            $sql = DB::connection('coops')->select("Call USP_GET_ACCT_SUB_HEAD(?);", [$request->acct_head]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }


            return response()->json([
                'message' => 'Data Found',
                'details' => $sql,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function search_ledger(Request $request)
    {
        try {

            // Get Organization Schema
            $sql = DB::select("SELECT UDF_GET_ORG_SCHEMA(?) AS db", [$request->org_id]);

            if (empty($sql) || empty($sql[0]->db)) {
                throw new Exception("Organization schema not found.");
            }

            $orgSchema = $sql[0]->db;

            // Create Dynamic Connection
            $db = Config::get('database.connections.mysql');
            $db['database'] = $orgSchema;

            config()->set('database.connections.coops', $db);

            // Refresh Connection
            DB::purge('coops');
            DB::reconnect('coops');

            // Parameters
            $acctCat     = (int) $request->input('acct_cat', 0);
            $acctHead    = (int) $request->input('acct_head', 0);
            $acctSubHead = (int) $request->input('acct_sub_head', 0);
            $keyword     = trim($request->input('keyword', ''));

            $page        = max(1, (int) $request->input('page', 1));
            $pageSize    = max(1, min(100, (int) $request->input('page_size', 50)));

            // PDO
            $pdo = DB::connection('coops')->getPdo();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("CALL USP_SEARCH_ACCT_LEDGER(?,?,?,?,?,?)");

            $stmt->execute([
                $acctCat,
                $acctHead,
                $acctSubHead,
                $keyword,
                $page,
                $pageSize
            ]);

            /*
    |--------------------------------------------------------------------------
    | First Result Set (Total Records)
    |--------------------------------------------------------------------------
    */

            $totalRecords = 0;

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($result)) {
                $totalRecords = (int) ($result[0]['TotalRecords'] ?? 0);
            }

            /*
    |--------------------------------------------------------------------------
    | Second Result Set (Data)
    |--------------------------------------------------------------------------
    */

            $details = [];

            if ($stmt->nextRowset()) {
                $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            $stmt->closeCursor();

            $totalPages = $totalRecords > 0
                ? (int) ceil($totalRecords / $pageSize)
                : 0;

            return response()->json([
                'success' => true,
                'message' => count($details) ? 'Data Found' : 'No Data Found',

                'pagination' => [
                    'current_page'  => $page,
                    'page_size'     => $pageSize,
                    'total_records' => $totalRecords,
                    'total_pages'   => $totalPages,
                    'has_next'      => $page < $totalPages,
                    'has_previous'  => $page > 1,
                ],

                'details' => $details,

            ], 200);
        } catch (\PDOException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Database Error',
                'error'   => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Error',
                'error'   => $e->getMessage()
            ], 500);
        } finally {

            if (isset($stmt)) {
                $stmt->closeCursor();
            }
        }
    }
}
