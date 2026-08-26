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

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function process_kyc_approve(Request $request)
    {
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

                DB::connection('coops')->beginTransaction();

                $sql = DB::connection('coops')->select("Call USP_APPRV_KYC_APPL(?,?,?,?);", [$request->appl_id, $request->apprv_status, auth()->user()->Id, $request->remarks]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;


                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => $sql,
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

    public function get_mem_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_GET_MEM_TRN_QUE_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_mem_apprv_dtls(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vouch_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_GET_MEM_TRN_QUE_DTLS(?);", [$request->vouch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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


    public function get_dep_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_GET_DEP_TRN_QUE_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_dep_apprv_dtls(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vouch_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_GET_DEP_TRN_QUE_DTLS(?);", [$request->vouch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function process_dep_trn_apprv(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vouch_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_DEP_TRANS(?,?,?,?,?,?);", [$request->vouch_id, $request->apprv_status, auth()->user()->Id, $request->fin_id, $request->branch_id, $request->remarks]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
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

    public function process_txn_apprv_reject(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vouch_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_QUE_TRNS(?,?,?,?,?,?);", [$request->vouch_id, $request->branch_id, $request->fin_id, $request->apprv_status, $request->remarks, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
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

    public function get_bank_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_GET_BANK_APPRV_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_bank_apprv_dtls(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_id' => 'required',
            'type' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_GET_BANK_APPRV_DTLS(?,?);", [$request->type_id, $request->type]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function process_bank_trn_apprv(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'type_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_BANK_TRANS(?,?,?,?,?,?,?);", [$request->type, $request->type_id, $request->apprv_status, $request->remarks, $request->fin_id, $request->branch_id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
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

    public function get_invest_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_GET_INVEST_APPRV_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_invest_apprv_dtls(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'type_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_GET_INVEST_APPRV_DTLS(?,?);", [$request->type, $request->type_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function process_invest_trn_apprv(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_INVEST_TRANSACTION(?,?,?,?,?,?);", [$request->type_id, $request->apprv_status, $request->remarks, $request->fin_id, $request->branch_id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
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

    public function get_borrow_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_BORROW_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function process_borrow_trn_apprv(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_BORROW_TRANS(?,?,?,?,?,?);", [$request->type_id, $request->apprv_status, $request->remarks, $request->fin_id, $request->branch_id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }

                $error_no = $sql[0]->Error_No;
                $message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error',
                        'details' => $message,
                    ], 400);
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

    public function get_vouch_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_GET_APPRV_VOUCH_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_vouc_detsils(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_id' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_GET_APPRV_VOUCH_DTLS(?);", [$request->type_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
                }
                // Decode JSON returned by MySQL
                $data = json_decode($sql[0]->Result, true);

                // Safe fallback if JSON is invalid
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $data = [
                        'voucher_details' => [],
                        'subledger_details' => []
                    ];
                }

                return response()->json([
                    'status' => true,
                    'message' => 'Data Found',
                    'details' => $data
                ]);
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

    public function get_loan_apprv_list(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_LNPEND_APPL_LIST(?);", [$request->branch_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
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

    public function get_loan_apprv_dtls(Request $request)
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

                $sql = DB::connection('coops')->select("Call USP_APPRV_LN_GETAPPL_DTLS(?);", [$request->appl_id]);

                if (empty($sql)) {
                    // Custom validation for no data found
                    return response()->json([
                        'message' => 'No Data Found',
                        'details' => "No Data Found",
                    ], 200);
                }
                $loan = (array) $sql[0];

                // Decode JSON fields safely
                $loan['Gurantor_Details'] = !empty($loan['Gurantor_Details'])
                    ? json_decode($loan['Gurantor_Details'], true)
                    : [];

                $loan['Security_Details'] = !empty($loan['Security_Details'])
                    ? json_decode($loan['Security_Details'], true)
                    : [];

                $loan['Project_Details'] = !empty($loan['Project_Details'])
                    ? json_decode($loan['Project_Details'], true)
                    : [];

                // If JSON is invalid, return empty array
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $loan['Gurantor_Details'] = [];
                    $loan['Security_Details'] = [];
                    $loan['Project_Details'] = [];
                }


                return response()->json([
                    'message' => 'Success',
                    'details' => $loan,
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

    public function process_loan_trn_apprv(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'appl_id' => 'required',
            'apprv_status' => 'required',
            'branch_id' => 'required',
            'fin_id' => 'required',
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


                $charge_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempcharge;");
                $charge_create_table = DB::connection('coops')->statement("Create Temporary Table tempcharge (ledg_id Int,ded_amt Numeric(10,2),ded_id Int,ded_perc Numeric(10,2));");

                if (is_array($request->charge_data)) {
                    $charge_data = $this->convertToObject($request->charge_data);

                    foreach ($charge_data as $charge) {
                        $gur_insert = DB::connection('coops')->statement("Insert Into tempcharge (ledg_id,ded_amt,ded_id,ded_perc) Values (?,?,?,?);", [$charge->ledg_id, $charge->ded_amt, $charge->ded_id, $charge->ded_perc]);
                    }
                }


                $result = DB::connection('coops')->select("Call USP_APPRV_LOAN_APPLICATION(?,?,?,?,?,?,?,?,?,?,?);", [$request->appl_id, $request->sanc_amt, $request->sanc_date, $request->apprv_status, $request->remarks, $request->ref_vouch, $request->ban_id, $request->sb_id, $request->fin_id, $request->branch_id, auth()->user()->Id]);
                $error_No = $result[0]->Error_No;
                $message = $result[0]->Message;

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
}
