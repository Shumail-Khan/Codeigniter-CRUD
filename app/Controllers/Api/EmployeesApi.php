<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class EmployeesApi extends ResourceController
{
    protected $modelName = 'App\Models\EmployeeModel';
    protected $format = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        return $this->respond($this->model->find($id));
    }

    public function create()
    {
        $this->model->insert($this->request->getJSON(true));
        return $this->respondCreated(['message' => 'Employee created']);
    }

    public function update($id = null)
    {
        $this->model->update($id, $this->request->getJSON(true));
        return $this->respond(['message' => 'Employee updated']);
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Employee deleted']);
    }
}
