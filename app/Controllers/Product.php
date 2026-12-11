<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Controller;

class Product extends Controller
{
    use TenantContextTrait;

    public function index()
    {
        $names = ['Cement', 'Gravel', 'Sand', 'Steel Bar', 'Plywood', 'Paint'];
        return view('products_view', ['names' => $names]);
    }

    public function fetch()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON([]);
        $model = new ProductModel();
        return $this->response->setJSON($model->where('tenant_id', $tenantId)->findAll());
    }

     public function fetchCategories()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['results' => []]);
        $model = new CategoryModel();
        $data = $model->select('id, name as text')->where('tenant_id', $tenantId)->findAll();
        return $this->response->setJSON(['results' => $data]);
    }

    public function saveAll()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid tenant context.']);
        $model = new ProductModel();
        $categoryModel = new CategoryModel();
        $rows = $this->request->getJSON(true);
        if (!is_array($rows)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid product data.']);

        $toInsert = [];
        $toUpdate = [];

        foreach ($rows as $row) {
            $data = [
                'name' => $row['name'],
                'price' => $row['price'],
                'quantity' => $row['quantity'],
                'category_id' => $row['category_id'],
                'tenant_id' => $tenantId
            ];

            $categoryId = (int) ($row['category_id'] ?? 0);
            if ($categoryId > 0 && !$categoryModel->where('tenant_id', $tenantId)->find($categoryId)) {
                return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid category.']);
            }

            if (empty($row['id']) || $row['id'] === '—') {
                $toInsert[] = $data;
            } else {
                $productId = (int) $row['id'];
                if ($productId <= 0 || !$model->where('tenant_id', $tenantId)->find($productId)) {
                    return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Product not found.']);
                }
                $data['id'] = $productId;
                $toUpdate[] = $data;
            }
        }

        if (!empty($toInsert)) $model->insertBatch($toInsert);
        if (!empty($toUpdate)) {
            foreach ($toUpdate as $row) {
                $model->where('tenant_id', $tenantId)->update($row['id'], $row);
            }
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function deleteSelected()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid tenant context.']);
        $model = new ProductModel();
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $ids = array_values(array_filter(array_map('intval', $ids), static fn ($id) => $id > 0));
            if ($ids) $model->where('tenant_id', $tenantId)->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }
}
