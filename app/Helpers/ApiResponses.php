<?php

if (! function_exists('res_success')) {
    function res_success($resource = null, $msg = null, $code = "211")
    {
        return response()->json([
            'status'     => 'success',
            'statusCode' => $code,
            'message'    => $msg ?? "Data retrieved successfully.",
            'data'       => $resource,
        ], 200);
    }
}

if (! function_exists('res_error')) {
    function res_error($resource = null, $msg = null, $code = "001")
    {
        return response()->json([
            'status'     => 'error',
            'statusCode' => $code,
            'message'    => $msg ?? "Something went wrong.",
            'data'       => $resource,
        ], 200);
    }
}

if (! function_exists('res_general_success')) {
    function res_general_success($msg = null, $code = "212")
    {
        return response()->json([
            'status'     => 'success',
            'statusCode' => $code,
            'message'    => $msg ?? "Successfull!.",
        ], 200);
    }
}

if (! function_exists('res_created')) {
    function res_created($record, $msg = null, $code = "201")
    {
        return response()->json([
            'status'     => 'success',
            'statusCode' => $code,
            'message'    => $msg ?? "Record created successfully",
            "data"       => $record,
        ], 200);
    }
}

if (! function_exists('res_not_found')) {
    function res_not_found($msg = null)
    {
        return response()->json([
            'status'     => 'failed',
            'statusCode' => '321',
            'message'    => $msg ?? 'Record not found.',
        ], 404);
    }
}