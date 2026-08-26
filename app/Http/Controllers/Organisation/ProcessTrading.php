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

class ProcessTrading extends Controller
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

    public function process_add_item_unit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_name' => 'required',
            'short_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_UNIT(?,?,?,?,?);", [null, $request->unit_name, $request->short_name, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Unit Successfully Added !!',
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

    public function get_item_unit(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_UNIT_LIST();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_unit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_id' => 'required',
            'unit_name' => 'required',
            'short_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_UNIT(?,?,?,?,?);", [$request->unit_id, $request->unit_name, $request->short_name, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Unit Successfully Updated !!',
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

    public function process_add_item_brand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_BRAND(?,?,?,?);", [null, $request->brand_name, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Brand Successfully Added !!',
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

    public function get_item_brand(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_BRAND();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_brand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand_id' => 'required',
            'brand_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_BRAND(?,?,?,?);", [$request->brand_id, $request->brand_name, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Brand Successfully Updated !!',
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

    public function process_add_item_category(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cat_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_CATAG(?,?,?,?);", [null, $request->cat_name, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Category Successfully Added !!',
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

    public function get_item_category(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_CATAG();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_category(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cat_id' => 'required',
            'cat_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_CATAG(?,?,?,?);", [$request->cat_id, $request->cat_name, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Category Successfully Updated !!',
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

    public function process_add_item_subcategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cat_id' => 'required',
            'cat_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_SUB_CAT(?,?,?,?,?);", [null, $request->cat_name, $request->cat_id, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Sub Category Successfully Added !!',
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

    public function get_item_subcategory(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_SUB_CAT();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_subcategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sub_id' => 'required',
            'cat_id' => 'required',
            'cat_name' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM_SUB_CAT(?,?,?,?,?);", [$request->sub_id, $request->cat_name, $request->cat_id, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Sub Category Successfully Updated !!',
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

    public function process_add_item_warehouse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'whare_name' => 'required',
            'whare_address' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_WHARE_HOUSE(?,?,?,?,?);", [null, $request->whare_name, $request->whare_address, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Warehouse Successfully Added !!',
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

    public function get_item_warehouse(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_WHARE_H();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_warehouse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'whare_id' => 'required',
            'whare_name' => 'required',
            'whare_address' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_WHARE_HOUSE(?,?,?,?,?);", [$request->whare_id, $request->whare_name, $request->whare_address, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Warehouse Successfully Updated !!',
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

    public function get_party_type(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_OPT_OPTIONS(?);", [38]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_add_trading_party(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'party_type' => 'required',
            'party_name' => 'required',
            'party_add' => 'required',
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

                $sql = DB::connection('coops')->select("Call ADD_EDIT_PARTY(?,?,?,?,?,?,?,?,?,?);", [null, $request->party_type, $request->party_name, $request->party_add, $request->party_mob, $request->party_gst, $request->opn_bal, $request->mem_id, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Party Successfully Added !!',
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

    public function get_trading_party(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ALL_PARTY();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_trading_party(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'party_id' => 'required',
            'party_type' => 'required',
            'party_name' => 'required',
            'party_add' => 'required',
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

                $sql = DB::connection('coops')->select("Call ADD_EDIT_PARTY(?,?,?,?,?,?,?,?,?,?);", [$request->party_id, $request->party_type, $request->party_name, $request->party_add, $request->party_mob, $request->party_gst, $request->opn_bal, $request->mem_id, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Party Successfully Updated !!',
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

    public function process_add_item_gst_hsn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hsn_desc' => 'required',
            'hsn_code' => 'required',
            'cgst_rate' => 'required',
            'sgst_rate' => 'required',
            'igst_rate' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_GST_HSN(?,?,?,?,?,?,?,?);", [null, $request->hsn_desc, $request->hsn_code, $request->cgst_rate, $request->sgst_rate, $request->igst_rate, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'GST HSN Successfully Added !!',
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

    public function get_item_gst_hsn(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_GST_HSN();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item_gst_hsn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hsn_id' => 'required',
            'hsn_desc' => 'required',
            'hsn_code' => 'required',
            'cgst_rate' => 'required',
            'sgst_rate' => 'required',
            'igst_rate' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_GST_HSN(?,?,?,?,?,?,?,?);", [$request->hsn_id, $request->hsn_desc, $request->hsn_code, $request->cgst_rate, $request->sgst_rate, $request->igst_rate, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'GST HSN Successfully Updated !!',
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

    public function get_item_catwise_subcat(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_CAT_SUB_CAT(?);", [$request->cat_id]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function get_item_sale_ledger(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_TRADE_LEDGER(?);", [2]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function get_item_purchase_ledger(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_TRADE_LEDGER(?);", [1]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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


    public function process_add_item(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_name' => 'required',
            'item_cat' => 'required',
            'item_sub_cat' => 'required',
            'item_brand' => 'required',
            'item_hsn' => 'required',
            'item_sale_ledg' => 'required',
            'item_pur_ledg' => 'required',
            'item_base_val' => 'required',
            'item_base_uint' => 'required',
            'item_con1_val' => 'required',
            'item_con1_unit' => 'required',
            'item_stock_val' => 'required',
            'item_stock_unit' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);", [null, $request->item_name, $request->item_cat, $request->item_sub_cat, $request->item_brand, $request->item_hsn, $request->item_sale_ledg, $request->item_pur_ledg, $request->item_base_val, $request->item_base_uint, $request->item_con1_val, $request->item_con1_unit, $request->item_con2_val, $request->item_con2_unit, $request->item_con3_val, $request->item_con3_unit, $request->item_stock_unit, $request->item_stock_val, auth()->user()->Id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Item Successfully Added !!',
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

    public function get_item_list(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEM_LIST();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_update_item(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => 'required',
            'item_name' => 'required',
            'item_cat' => 'required',
            'item_sub_cat' => 'required',
            'item_brand' => 'required',
            'item_hsn' => 'required',
            'item_sale_ledg' => 'required',
            'item_pur_ledg' => 'required',
            'item_base_val' => 'required',
            'item_base_uint' => 'required',
            'item_con1_val' => 'required',
            'item_con1_unit' => 'required',
            'item_stock_val' => 'required',
            'item_stock_unit' => 'required',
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

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_ITEM(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);", [$request->item_id, $request->item_name, $request->item_cat, $request->item_sub_cat, $request->item_brand, $request->item_hsn, $request->item_sale_ledg, $request->item_pur_ledg, $request->item_base_val, $request->item_base_uint, $request->item_con1_val, $request->item_con1_unit, $request->item_con2_val, $request->item_con2_unit, $request->item_con3_val, $request->item_con3_unit, $request->item_stock_unit, $request->item_stock_val, auth()->user()->Id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Item Successfully Updated !!',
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

    public function get_itemwise_unit(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ITEMWISE_UNIT(?);", [$request->item_id]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_push_item_opening_stock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'open_date' => 'required',
            'whare_id' => 'required',
            'branch_id' => 'required',
            'item_data' => 'required',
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

                $cash_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempopnstock;");
                $cash_create_table = DB::connection('coops')->statement("Create Temporary Table tempopnstock
                                                    (
                                                        item_id			Int,
                                                        unit_val		Numeric(18,3),
                                                        item_rate		Numeric(18,2),
                                                        item_unit		Int
                                                    );");

                if (is_array($request->item_data)) {
                    $cash_data = $this->convertToObject($request->item_data);

                    foreach ($cash_data as $denom_data) {
                        $meter_insert =  DB::connection('coops')->statement("Insert Into tempopnstock (item_id,unit_val,item_rate,item_unit) Values (?,?,?,?);", [$denom_data->item_id, $denom_data->unit_val, $denom_data->item_rate, $denom_data->item_unit]);
                    }
                }

                $sql = DB::connection('coops')->select("Call USP_PUSH_ITEM_OPN_STOCK(?,?,?,?);", [$request->open_date, $request->whare_id, $request->branch_id, auth()->user()->Id]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => 'Opening Stock Posted Successfully !!',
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

    public function get_typewise_party(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_TYPEWISE_PARTY(?);", [$request->party_type]);

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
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

    public function process_add_chalan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chalan_date' => 'required',
            'ref_chalan_no' => 'required',
            'party_id' => 'required',
            'whare_id' => 'required',
            'branch_id' => 'required',
            'item_data' => 'required',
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

                $cash_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempchalan;");
                $cash_create_table = DB::connection('coops')->statement("Create Temporary Table tempchalan
                                                    (
                                                        item_id			Int,
                                                        unit_val		Numeric(18,3),
                                                        unit_id		Int
                                                    );");

                if (is_array($request->item_data)) {
                    $cash_data = $this->convertToObject($request->item_data);

                    foreach ($cash_data as $denom_data) {
                        $meter_insert =  DB::connection('coops')->statement("Insert Into tempchalan (item_id,unit_val,unit_id) Values (?,?,?);", [$denom_data->item_id, $denom_data->unit_val, $denom_data->unit_id]);
                    }
                }

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_CHALAN(?,?,?,?,?,?,?,?);", [null, $request->chalan_date, $request->ref_chalan_no, $request->party_id, $request->whare_id, auth()->user()->Id, $request->branch_id, 1]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => $error_message,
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

    public function get_chalan_list(Request $request)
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

            $sql = DB::connection('coops')->select("Call USP_GET_ACTIVE_CHALAN_LIST();");

            if (empty($sql)) {
                // Custom validation for no data found
                return response()->json([
                    'message' => 'No Data Found',
                    'details' => "No Data Found",
                ], 200);
            }
            foreach ($sql as $row) {
                $row->Details = $row->Details
                    ? json_decode($row->Details)
                    : [];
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

    public function process_update_chalan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chalan_id' => 'required',
            'chalan_date' => 'required',
            'ref_chalan_no' => 'required',
            'party_id' => 'required',
            'whare_id' => 'required',
            'branch_id' => 'required',
            'item_data' => 'required',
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

                $cash_drop_table = DB::connection('coops')->statement("Drop Temporary Table If Exists tempchalan;");
                $cash_create_table = DB::connection('coops')->statement("Create Temporary Table tempchalan
                                                    (
                                                        item_id			Int,
                                                        unit_val		Numeric(18,3),
                                                        unit_id		Int
                                                    );");

                if (is_array($request->item_data)) {
                    $cash_data = $this->convertToObject($request->item_data);

                    foreach ($cash_data as $denom_data) {
                        $meter_insert =  DB::connection('coops')->statement("Insert Into tempchalan (item_id,unit_val,unit_id) Values (?,?,?);", [$denom_data->item_id, $denom_data->unit_val, $denom_data->unit_id]);
                    }
                }

                $sql = DB::connection('coops')->select("Call USP_ADD_EDIT_CHALAN(?,?,?,?,?,?,?,?);", [$request->chalan_id, $request->chalan_date, $request->ref_chalan_no, $request->party_id, $request->whare_id, auth()->user()->Id, $request->branch_id, 2]);

                if (!$sql) {
                    throw new Exception;
                }


                $error_no = $sql[0]->Error_No;
                $error_message = $sql[0]->Message;

                if ($error_no < 0) {
                    DB::connection('coops')->rollBack();
                    return response()->json([
                        'message' => 'Error Found',
                        'details' => $error_message,
                    ], 200);
                } else {
                    DB::connection('coops')->commit();
                    return response()->json([
                        'message' => 'Success',
                        'details' => $error_message,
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
