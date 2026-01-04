<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class Employees extends BaseController
{
    protected $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    // List
    public function index()
    {
        return view('employees/index', [
            'employees' => $this->employeeModel->findAll()
        ]);
    }

    // Create form
    public function create()
    {
        return view('employees/create');
    }

    // Store
    public function store()
    {
        if (!$this->validate($this->employeeModel->validationRules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->employeeModel->save($this->request->getPost());
        return redirect()->to('/employees');
    }

    // View single
    public function show($id)
    {
        return view('employees/show', [
            'employee' => $this->employeeModel->find($id)
        ]);
    }

    // Edit form
    public function edit($id)
    {
        return view('employees/edit', [
            'employee' => $this->employeeModel->find($id)
        ]);
    }

    // Update
    public function update($id)
    {
        $this->employeeModel->update($id, $this->request->getPost());
        return redirect()->to('/employees');
    }

    // Delete
    public function delete($id)
    {
        $this->employeeModel->delete($id);
        return redirect()->to('/employees');
    }
}
