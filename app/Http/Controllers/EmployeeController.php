<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Employee;


class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageTitle = 'Employee List';


// QUERY BUILDER
$employees = DB::table('employees')
    ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
    ->select(
        'employees.*',
        'employees.id as employee_id',
        'positions.name as position_name'
    )
    ->get();


    return view('employee.index', [
        'pageTitle' => $pageTitle,
        'employees' => $employees
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pageTitle = 'Create Employee';

    // RAW SQL Query
    $positions = DB::table('positions')->get();

    return view('employee.create', compact('pageTitle', 'positions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Get File
    $file = $request->file('cv');

    if ($file != null) {
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();

        // Store File di disk local: storage/app/private/files
        $file->store('files');
    }

    // ELOQUENT
    $employee = New Employee;
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    if ($file != null) {
        $employee->original_filename = $originalFilename;
        $employee->encrypted_filename = $encryptedFilename;
    }

    $employee->save();

    return redirect()->route('employees.index');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $pageTitle = 'Employee Detail';

    // RAW SQL QUERY
    $employee = DB::table('employees')
    ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
    ->select('*', 'employees.id as employee_id', 'positions.name as position_name')
    ->where('employees.id', $id)
    ->first();

    return view('employee.show', compact('pageTitle', 'employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $pageTitle = 'Edit Employee';

    // RAW SQL QUERY
    $employee = DB::table('employees')
        ->where('id', $id)
        ->first();

    $positions = DB::table('positions')->get();

    return view('employee.edit', compact(
        'pageTitle',
        'employee',
        'positions'
    ));
    }

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, string $id)
{
    $employee = DB::table('employees')->where('id', $id)->first();

    $data = [
        'firstname' => $request->firstName,
        'lastname' => $request->lastName,
        'email' => $request->email,
        'age' => $request->age,
        'position_id' => $request->position
    ];

    if ($request->hasFile('cv')) {

        // Hapus CV lama
        if ($employee->encrypted_filename) {
            Storage::delete('files/' . $employee->encrypted_filename);
        }

        // Simpan CV baru
        $file = $request->file('cv');
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();

        $file->storeAs('files', $encryptedFilename);

        $data['original_filename'] = $originalFilename;
        $data['encrypted_filename'] = $encryptedFilename;
    }

    DB::table('employees')
        ->where('id', $id)
        ->update($data);

    return redirect()->route('employees.index');
}


    /**
     * Remove the specified resource from storage.
     */

public function destroy(string $id)
{
    // Ambil data employee
    $employee = DB::table('employees')->where('id', $id)->first();

    // Hapus file CV dari storage
    if ($employee->encrypted_filename) {
        Storage::delete('files/' . $employee->encrypted_filename);
    }

    // Hapus data employee
    DB::table('employees')
        ->where('id', $id)
        ->delete();

    return redirect()->route('employees.index');
}


    public function downloadFile($employeeId)
{
    $employee = Employee::findOrFail($employeeId);

    if ($employee->encrypted_filename == null) {
        abort(404);
    }

    $encryptedFilename = 'files/'.$employee->encrypted_filename;
    $downloadFilename = Str::lower($employee->firstname.'_'.$employee->lastname.'_cv.pdf');

    if (Storage::exists($encryptedFilename)) {
        return Storage::download($encryptedFilename, $downloadFilename);
    }

    abort(404);
}
}
