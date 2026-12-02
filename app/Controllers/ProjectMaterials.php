<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Controller;

class ProjectMaterials extends Controller
{
    public function index()
    {
        $names = ['Cement', 'Gravel', 'Sand', 'Steel Bar', 'Plywood', 'Paint'];
        return view('products_view', ['names' => $names]);
    }

    public function fetch()
    {
        $model = new ProductModel();
        return $this->response->setJSON($model->findAll());
    }

     public function fetchCategories()
    {
        $model = new CategoryModel();
        $data = $model->select('id, name as text')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    public function saveAll()
    {
        $model = new ProductModel();
        $rows = $this->request->getJSON(true);

        $toInsert = [];
        $toUpdate = [];

        foreach ($rows as $row) {
            $data = [
                'name' => $row['name'],
                'price' => $row['price'],
                'quantity' => $row['quantity'],
                'category_id' => $row['category_id']
            ];

            if (empty($row['id']) || $row['id'] === '—') {
                $toInsert[] = $data;
            } else {
                $data['id'] = $row['id'];
                $toUpdate[] = $data;
            }
        }

        if (!empty($toInsert)) $model->insertBatch($toInsert);
        if (!empty($toUpdate)) $model->updateBatch($toUpdate, 'id');

        return $this->response->setJSON(['status' => 'success']);
    }

    public function deleteSelected()
    {
        $model = new ProductModel();
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $model->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }
}
