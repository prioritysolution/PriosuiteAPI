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
use \stdClass;
use App\Traits\SendSMS;

class ProcessLoan extends Controller
{
    use SendSMS;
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

    public function get_prod_type(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_OPT_OPTIONS(?);", [31]);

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

    public function get_member_info(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_MEMBER_DATA(?,?);", [$request->mem_no, $request->date]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $result = $sql[0]->Error_No;
            $message = $sql[0]->Message;

            if ($result < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => $sql,
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_loan_product(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_PRODUCT(?);", [$request->prod_type]);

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

    public function check_prod_eligble(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_CHECK_LN_ALLOW_PRD(?,?);", [$request->prod_id, $request->cust_type]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $error_no = $sql[0]->Error_No;
            $message = $sql[0]->Message;

            if ($error_no < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Success',
                    'details' => $message,
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }


    public function get_prod_duration(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_PARAM(?,?);", [$request->prod_id, 2]);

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

    public function get_prod_repay_mode(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_PARAM(?,?);", [$request->prod_id, 1]);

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

    public function check_appl_amount(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_CHECK_LOAN_PARAM(?,?,?,?,?);", [$request->prod_id, $request->amount, null, null, 1]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $result = $sql[0]->Error_No;
            $message = $sql[0]->Message;

            if ($result < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => $message,
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function check_duration(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_CHECK_LOAN_PARAM(?,?,?,?,?);", [$request->prod_id, null, $request->duration, $request->dur_unit, 2]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $result = $sql[0]->Error_No;
            $message = $sql[0]->Message;

            if ($result < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => $message,
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }


    public function get_emi_amount(Request $request)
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

            $sql = DB::connection('coops')->select("Select UDF_GEN_LOAN_EMI(?,?,?) As Emi;", [$request->principal, $request->roi, $request->duration]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $result = $sql[0]->Emi;

            return response()->json([
                'message' => 'Data Found',
                'details' => $result,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function chek_loan_eligible(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_CHECK_ELIGIBLE_LOAN(?,?,?);", [$request->mem_id, $request->prod_id, $request->date]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $error_No = $sql[0]->Error_No;
            $message = $sql[0]->Message;

            if ($error_No < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => 'All Check Done !!',
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_loan_purpose(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_PURPOSE();");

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

    public function get_security_type(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_OPT_OPTIONS(?);", [37]);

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

    public function get_ln_ded_list(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_DED_LIST(?,?,?,?,?,?,?);", [$request->share_bal, $request->mem_id, $request->org_id, $request->date, $request->prod_id, $request->amt, $request->mode]);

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

    public function process_loan_application(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id' => 'required',
            'appl_date' => 'required',
            'mem_id' => 'required',
            'case_no' => 'required',
            'ln_purpose' => 'required',
            'prod_id' => 'required',
            'roi' => 'required',
            'duration' => 'required',
            'dur_unit' => 'required',
            'appl_amount' => 'required',
            'repay_mode' => 'required',
            'repay_within' => 'required',
            'branch_Id' => 'required'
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

                $cash_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempsecurity;");
                $cash_create_table = DB::connection('coops')->statement("Create Temporary Table tempsecurity
                                                                    (
                                                                        Sec_Src         Int,
                                                                        Dep_Id			Int,
                                                                        Dep_Balance		Numeric(18,2),
                                                                        Sec_Type        Int,
                                                                        Cert_Type       Varchar(150),
                                                                        Cert_No         Varchar(150),
                                                                        Issue_Date      Date,
                                                                        Roi             Numeric(18,2),
                                                                        Matyrity_Date   Date,
                                                                        Maturity_Value  Numeric(18,2),
                                                                        Address         Varchar(150),
                                                                        sec_area        Varchar(100),
                                                                        sec_owner        Varchar(100),
                                                                        sec_coown       Varchar(100),
                                                                        sec_details       Varchar(150),
                                                                        lati            Varchar(50),
                                                                        sec_long            Varchar(50),
                                                                        sec_item     Varchar(150),
                                                                        sec_brand   varchar(100),
                                                                        sec_cost     Numeric(18,2),
                                                                        own_cont    Numeric(18,2)
                                                                    );");
                if (is_array($request->sec_details)) {
                    $cash_data = $this->convertToObject($request->sec_details);

                    foreach ($cash_data as $denom_data) {
                        $meter_insert =  DB::connection('coops')->statement("Insert Into tempsecurity (Dep_Id,Dep_Balance,Sec_Type,Cert_Type,Cert_No,Issue_Date,Roi,Matyrity_Date,Maturity_Value,Address,sec_area,sec_owner,sec_coown,sec_details,lati,sec_long,sec_item,sec_brand,sec_cost,own_cont,Sec_Src) Values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);", [$denom_data->dep_id, $denom_data->balance, $denom_data->Sec_Type, $denom_data->Cert_Type, $denom_data->Cert_No, $denom_data->Issue_Date, $denom_data->Roi, $denom_data->Matyrity_Date, $denom_data->Maturity_Value, $denom_data->Address, $denom_data->sec_area, $denom_data->sec_owner, $denom_data->sec_coown, $denom_data->sec_details, $denom_data->lati, $denom_data->sec_long, $denom_data->sec_item, $denom_data->sec_brand, $denom_data->sec_cost, $denom_data->own_cont, $denom_data->Sec_Src]);
                    }
                }

                $proj_drop_table = DB::connection('coops')->statement("Drop temporary Table If Exists tempprojdetails;");
                $proj_create_table = DB::connection('coops')->statement("Create Temporary Table tempprojdetails (proj_name Varchar(100),proj_cost Numeric(18,2),own_cb Numeric(18,2),land_area Varchar(25),hypo_val Numeric(18,2),sec_val Varchar(150),incom_amt Numeric(12,0));");

                if (is_array($request->proj_dtls)) {
                    $prod_dtls = $this->convertToObject($request->proj_dtls);

                    foreach ($prod_dtls as $proj_data) {
                        $proj_insert = DB::connection('coops')->statement("Insert Into tempprojdetails (proj_name,proj_cost,own_cb,land_area,hypo_val,sec_val,incom_amt) Values (?,?,?,?,?,?,?);", [$proj_data->prj_name, $proj_data->prj_code, $proj_data->own_cb, $proj_data->land_area, $proj_data->hyp_val, $proj_data->sec_dtls, $proj_data->inc_amt]);
                    }
                }

                $gurant_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempguranter;");
                $gurant_create_table = DB::connection('coops')->statement("Create Temporary Table tempguranter
                                                                    (
                                                                        Mem_Id			Int
                                                                    );");
                if (is_array($request->gur_details)) {
                    $gur_data = $this->convertToObject($request->gur_details);

                    foreach ($gur_data as $denom_data) {
                        $gur_insert = DB::connection('coops')->statement("Insert Into tempguranter (Mem_Id) Values (?);", [$denom_data->mem_id]);
                    }
                }

                $shgmem_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempshgmemdata;");
                $shg_mem_create_table = DB::connection('coops')->statement("Create Temporary Table tempshgmemdata (mem_id  Int,ln_amt  Numeric(10,2),sb_id  Int);");

                if (is_array($request->shg_mem)) {
                    $shg_mem_data = $this->convertToObject($request->shg_mem);

                    foreach ($shg_mem_data as $mem_data) {
                        $gur_insert = DB::connection('coops')->statement("Insert Into tempshgmemdata (mem_id,ln_amt,sb_id) Values (?,?,?);", [$mem_data->mem_id, $mem_data->ln_amt, $mem_data->sb_id]);
                    }
                }

                $charge_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempcharge;");
                $charge_create_table = DB::connection('coops')->statement("Create Temporary Table tempcharge (ledg_id Int,ded_amt Numeric(10,2),ded_id Int,ded_perc Numeric(10,2));");

                if (is_array($request->charge_data)) {
                    $charge_data = $this->convertToObject($request->charge_data);

                    foreach ($charge_data as $charge) {
                        $gur_insert = DB::connection('coops')->statement("Insert Into tempcharge (ledg_id,ded_amt,ded_id,ded_perc) Values (?,?,?,?);", [$charge->ledg_id, $charge->ded_amt, $charge->ded_id, $charge->ded_perc]);
                    }
                }

                $sql = DB::connection('coops')->statement("Call USP_LOAN_ADD_APPLICATION(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,@error,@message);", [$request->appl_date, $request->mem_id, $request->case_no, $request->ln_purpose, $request->prod_id, $request->roi, $request->duration, $request->dur_unit, $request->appl_amount, $request->repay_mode, $request->repay_within, $request->joint_1, $request->joint_2, $request->ecs_mode, $request->sb_id, $request->bank_id, $request->ref_vouch, $request->fin_id, auth()->user()->Id, $request->branch_Id]);

                if (!$sql) {
                    throw new Exception('Operation Error Found !!');
                }
                $result = DB::connection('coops')->select("Select @error As Error_No,@message As Message;");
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

    public function get_pending_disb_list(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_LOAN_GET_DISB_LIST(?,?);", [$request->branch_id, $request->date]);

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

    public function search_account(Request $request)
    {
        try {
            // Get organization schema
            $sql = DB::select("SELECT UDF_GET_ORG_SCHEMA(?) as db;", [$request->org_id]);
            if (!$sql) {
                throw new Exception('Database schema not found.');
            }

            $org_schema = $sql[0]->db;
            $db = Config::get('database.connections.mysql');
            $db['database'] = $org_schema;
            config()->set('database.connections.coops', $db);

            // Get pagination parameters
            $perPage = request()->get('limit', 10); // Default items per page: 10
            $page = request()->get('page', 1); // Default page: 1
            $offset = ($page - 1) * $perPage;

            // Fetch all results from the stored procedure
            $results = DB::connection('coops')->select(
                "CALL USP_LOAN_SEARCH_ACCOUNT(?,?,?);",
                [$request->member_name, $request->member_no, $request->mode]
            );

            // Convert results to a collection for manual pagination
            $collection = collect($results);

            // Paginate results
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

    public function generate_schdule(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_LOAN_SCHDULE_DATA(?);", [$request->acct_id]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => 'Invalid Account No Entred !!',
                ], 200);
            }
            $loanData = json_decode($sql[0]->loan_data, true);
            return response()->json([
                'message' => 'Data Found',
                'details' => $loanData,
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_dep_share_balance(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_LOAN_GET_DISB_SHDEP_BALANCE(?,?,?);", [$request->mem_id, $request->prod_id, $request->date]);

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

    public function get_disb_cal_amount(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_LOAN_DISB_NEED_AMOUNT(?,?,?,?,?);", [$request->mem_id, $request->share_bal, $request->prod_id, $request->disb_amount, $request->date]);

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
    public function process_loan_disburse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id' => 'required',
            'disb_date' => 'required',
            'prod_id' => 'required',
            'act_id' => 'required',
            'mem_id' => 'required',
            'disb_amt' => 'required',
            'fin_id' => 'required',
            'branch_Id' => 'required'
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

                $charge_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempcharge;");
                $charge_create_table = DB::connection('coops')->statement("Create Temporary Table tempcharge (ledg_id Int,ded_amt Numeric(10,2),ded_id Int,ded_perc Numeric(10,2),ded_type Tinyint);");

                if (is_array($request->charge_data)) {
                    $charge_data = $this->convertToObject($request->charge_data);

                    foreach ($charge_data as $charge) {
                        $gur_insert = DB::connection('coops')->statement("Insert Into tempcharge (ledg_id,ded_amt,ded_id,ded_perc,ded_type) Values (?,?,?,?,?);", [$charge->ledg_id, $charge->ded_amt, $charge->ded_id, $charge->ded_perc, $charge->ded_type]);
                    }
                }

                $sql = DB::connection('coops')->statement("Call USP_LOAN_POST_DISBURSE(?,?,?,?,?,?,?,?,?,?,?,@error,@message,@acct_no,@mobile,@disb_date,@disb_amt);", [$request->disb_date, $request->ref_vouch, $request->prod_id, $request->act_id, $request->mem_id, $request->disb_amt, $request->sb_id, $request->bank_id, $request->fin_id, $request->branch_Id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception('Operation Not Complete !!');
                }
                $result = DB::connection('coops')->select("Select @error As Error_No,@message As Message,@acct_no As Account,@disb_date As Date,@disb_amt As Amount,@mobile As Mobile");
                $error_No = $result[0]->Error_No;
                $message = $result[0]->Message;
                $acct_no = $result[0]->Account;
                $mobile = $result[0]->Mobile;
                $disb_date = $result[0]->Date;
                $disb_amt = $result[0]->Amount;

                if ($error_No < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    // if ($mobile <> 0 || preg_match('/^\d{10}$/', $mobile)) {
                    //     $this->send_on_loan_disburse($request->org_id, $acct_no, $disb_amt, $disb_date, $mobile);
                    // }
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

    public function get_repay_data(Request $request)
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

            DB::connection('coops')->enableQueryLog();
            $sql = DB::connection('coops')->select("Call USP_GET_LON_REPAY_DATA(?,?);", [$request->acct_no, $request->date]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => 'Please Enter A Valid Account No !!',
                ], 200);
            }

            $error = $sql[0]->Err_No;
            $message = $sql[0]->Message;

            if ($error < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => $sql,
                ], 200);
            }
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function process_loan_repayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id' => 'required',
            'acct_id' => 'required',
            'mem_id' => 'required',
            'date' => 'required',
            'prn_amt' => 'required',
            'intt_amt' => 'required',
            'due_intt' => 'required',
            'prn_gl' => 'required',
            'intt_gl' => 'required',
            'fin_id' => 'required',
            'branch_Id' => 'required'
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

                $sql = DB::connection('coops')->statement("Call USP_LOAN_POST_REPAY(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,@error,@message,@repay_data);", [$request->acct_id, $request->mem_id, $request->date, $request->ref_vouch, $request->prn_amt, $request->intt_amt, $request->due_intt, $request->od_days, $request->prn_gl, $request->intt_gl, $request->bank_id, $request->sb_id, $request->fin_id, $request->branch_Id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception('Operation Not Complete !!');
                }
                $result = DB::connection('coops')->select("Select @error As Error_No,@message As Message,@repay_data As Repay_Data;");
                $error_No = $result[0]->Error_No;
                $message = $result[0]->Message;
                $repay_data = $result[0]->Repay_Data;


                if ($error_No < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    $repay_data = json_decode($repay_data);
                    foreach ($repay_data as $repay) {
                        $mobile = $repay->Mobile;
                        $acct = $repay->Account_No;
                        $prn = $repay->Curr_Prn + $repay->Od_Prn;
                        $intt = $repay->Curr_Intt + $repay->Od_Intt;
                        $repay_date = $repay->Repay_Date;
                        $outs = $repay->Balance;
                    }

                    if ($mobile <> 0 || preg_match('/^\d{10}$/', $mobile)) {
                        $this->send_on_loan_repayment($request->org_id, $acct, $prn, $intt, $repay_date, $outs, $mobile);
                    }

                    return response()->json([
                        'message' => 'Success',
                        'details' => $message,
                        'data' => $repay_data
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

    public function process_ledger(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_RPT_LOAN_LEDGER(?,?,?);", [$request->Acct_Id, $request->form_date, $request->to_date]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            foreach ($sql as &$row) {

                $row->Result = json_decode($row->Result, true);

                if (isset($row->Result['basic_details']) && is_string($row->Result['basic_details'])) {
                    $row->Result['basic_details'] = json_decode($row->Result['basic_details'], true);
                }

                if (isset($row->Result['transaction_details']) && is_string($row->Result['transaction_details'])) {
                    $row->Result['transaction_details'] = json_decode($row->Result['transaction_details'], true);
                }
            }

            return response()->json([
                'message' => 'Data Found',
                'details' => $sql
            ]);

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

    public function get_secure_prod_list(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_SECURED_PRODUCT(?,?,?);", [$request->date, $request->prod_id, $request->mem_id]);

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

    public function get_loan_sec_prod(Request $request)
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
            $sql = DB::connection('coops')->select("Call USP_GET_LOAN_SECURITY_PROD(?,?);", [$request->date, $request->mem_id]);
            if (empty($sql)) {

                return response()->json([
                    'message' => 'Error Found',
                    'details' => "No Account Found !!",
                ], 200);
            }
            return response()->json([
                'message' => 'Data Found',
                'details' => $sql
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function get_loan_gur_sec(Request $request)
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
            $sec = DB::connection('coops')->select("Call USP_GET_LOAN_GURANTOR_SECURITY(?,?);", [$request->Acct_Id, 2]);

            $gurr = DB::connection('coops')->select("Call USP_GET_LOAN_GURANTOR_SECURITY(?,?);", [$request->Acct_Id, 1]);

            if (empty($sec) && empty($gurr)) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => "No Account Found !!",
                ], 200);
            }

            return response()->json([
                'message' => 'Data Found',
                'details' => ["SecurityDetails" => $sec, "GurrantorDetails" => $gurr]
            ], 200);
        } catch (Exception $ex) {
            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function release_gurantor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id' => 'required',
            'acct_id' => 'required',
            'member_id' => 'required'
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



                $sql = DB::connection('coops')->statement("Call USP_RELEASE_LOAN_GURANTOR(?,?);", [$request->acct_id, $request->member_id]);
                DB::connection('coops')->commit();

                if (!$sql) {
                    throw new Exception('Operation Not Complete !!');
                }

                return response()->json([
                    'message' => 'Success',
                    'details' => 'Guarantor Release Successfully !!'
                ], 200);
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

    public function process_passbook(Request $request)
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

            $trans_date = empty($request->trans_date) ? null : $request->trans_date;
            $trans_sl = empty($request->trans_sl) ? null : $request->trans_sl;

            $sql = DB::connection('coops')->statement("Call USP_RPT_LOAN_PASSBOOK(?,?,?,?,?,@error,@message,@param,@data);", [$request->org_id, $request->account_no, $trans_date, $trans_sl, $request->mode]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => [],
                ], 200);
            }

            $result = DB::connection('coops')->select("Select @error As Error_No,@message As Message,@param As Param,@data As Data;");
            $error = $result[0]->Error_No;
            $message = $result[0]->Message;
            $param = json_decode($result[0]->Param);
            $data = json_decode($result[0]->Data);
            $filter_data = [];

            if (isset($data[0]->Organisation_Name)) {
                $filter_data = [
                    $data[0]->Organisation_Name,
                    $data[0]->Branch_Name,
                    $data[0]->Product_Name,
                    "MEMBER CODE : " . $data[0]->Member_Code,
                    "MEMBER NAME : " . $data[0]->Member_Name,
                    "FATHER / HUSBAND NAME : " . $data[0]->Rel_Name,
                    "ADDRESS : " . $data[0]->Address,
                    "MOBILE NO : " . $data[0]->Mobile_No,
                    "ACCOUNT NO. : " . $data[0]->Account_No,
                    "DISBURSE DATE : " . $data[0]->Opening_Date,
                    "ROI : " . $data[0]->Roi,
                    "DURATION : " . $data[0]->Duration,
                    "REPAY MODE : " . $data[0]->Repay_Mode,
                    "REPAY WITHIN : " . $data[0]->Repay_Within
                ];
            } else {
                $filter_data = $data;
            }

            if ($error < 0) {
                return response()->json([
                    'message' => 'Error Found',
                    'details' => $message,
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Data Found',
                    'details' => [
                        "Parameater" => $param,
                        "Details" => $filter_data
                    ],
                ], 200);
            }
        } catch (Exception $ex) {

            $response = response()->json([
                'message' => 'Error Found',
                'details' => $ex->getMessage(),
            ], 400);

            throw new HttpResponseException($response);
        }
    }

    public function log_last_print(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'org_id' => 'required',
            'acct_id' => 'required',
            'last_date' => 'required',
            'last_line' => 'required',
            'last_trans_sl' => 'required'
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

                $sql = DB::connection('coops')->statement("INSERT INTO log_module_passbook_print (Module_Id,Acct_Id,Last_Date,Last_Line,Last_Trans_Sl,Created_By) VALUES (?,?,?,?,?,?);", [3, $request->acct_id, $request->last_date, $request->last_line, $request->last_trans_sl, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }

                DB::connection('coops')->commit();
                return response()->json([
                    'message' => 'Success',
                    'details' => 'Passbook Log Successfully Created !!',
                ], 200);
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
