<?php

namespace App\Controllers;

use App\Models\itemModel;
use App\Models\BoqModel;
use App\Models\categoryModel;
use App\Models\UnitModel;
use App\Models\brandModel;
use App\Models\modelModel;
use App\Models\inventoryModel;
use App\Models\warehouseModel;
use CodeIgniter\Controller;
use Config\Database;

class Boq extends Controller
{
    protected $itemModel;
    protected $boqModel;
    protected $categoryModel;
    protected $unitModel;
    protected $brandModel;
    protected $modelModel;
    protected $inventoryModel;
    protected $warehouseModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->itemModel = new itemModel();
        $this->boqModel = new BoqModel();
        $this->categoryModel = new categoryModel();
        $this->unitModel = new UnitModel();
        $this->brandModel = new brandModel();
        $this->modelModel = new modelModel();
        $this->inventoryModel = new inventoryModel();
        // $this->warehouseModel = new warehouseModel();
    }

    public function index()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $searchTerm = $this->request->getGet('search');

        $model = new BoqModel();

        $data['boq'] = $model
            ->search($searchTerm, $tenantId)
            ->paginate(10);

            // dd($data['boq']);

        
        foreach ($data['boq'] as $key => $value) {

            $data['boq'][$key]['category'] = $this->categoryModel
                ->where('tenant_id', $tenantId)
                ->find($value['category_id']);

            $data['boq'][$key]['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($value['unit_id']);

            $data['boq'][$key]['brand'] = $this->brandModel
                ->where('tenant_id', $tenantId)
                ->find($value['brand_id']);

            $data['boq'][$key]['model'] = $this->modelModel
                ->where('tenant_id', $tenantId)
                ->find($value['model_id']);
        }

        $data['title'] = 'BOQ List';
        $data['page_name'] = "BOQ";
        $data['pager'] = $model->pager;
        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['search'] = $searchTerm;

        return view('boq/index', $data);
    }

    
    public function getOptions()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $data = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $result = [];

        foreach ($data as $row) {
            $result[] = [
                'id' => $row['id'],
                'text' => $row['name']
            ];
        }

        return $this->response->setJSON($result);
    }


    public function test()
    {
        $data['title'] = 'Table Generator';
        $data['page_name'] = 'Table Generator';
        // $data['categories'] = $this->categoryModel->findAll();
        // $data['units'] = $this->unitModel->findAll();
        // $data['brands'] = $this->brandModel->findAll();
        // $data['models'] = $this->modelModel->findAll();


        return view('boq/test', $data);
    }

    public function create()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $data['title'] = 'Create BOQ';
        $data['page_name'] = 'BOQ';

        $data['categories'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['units'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['brands'] = $this->brandModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['models'] = $this->modelModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        return view('boq/create', $data);
    }

  
    function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    }

    
    public function store()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $data = $this->request->getJSON(true);

        $boqData = [];

        foreach ($data as $field) {
            $boqData[$field['name']] = $field['value'];
        }

        $this->boqModel->save([
            'name'           => $boqData['name'] ?? '',
            'description'    => $boqData['description'] ?? '',
            'sku'            => $boqData['sku'] ?? '',
            'category_id'    => $boqData['category'] ?? null,
            'unit_id'        => $boqData['unit'] ?? null,
            'model_id'       => !empty($boqData['model']) ? $boqData['model'] : 0,
            'brand_id'       => !empty($boqData['brand']) ? $boqData['brand'] : 0,
            'components'     => $boqData['components'] ?? '',
            'type'           => 'BOQ',
            'component_cols' => $boqData['component_cols'] ?? 0,
            'tenant_id'      => $tenantId
        ]);

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    public function edit($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $data['boq'] = $this->boqModel
            ->where('tenant_id', $tenantId)
            ->where('type', 'BOQ')
            ->find($id);

        if (!$data['boq']) {
            return redirect()->to('/boq')
                ->with('error', 'BOQ record not found.');
        }

        $data['categories'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['units'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['brands'] = $this->brandModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $data['models'] = $this->modelModel
            ->where('tenant_id', $tenantId)
            ->findAll();
        $data['title'] = 'BOQ';
        $data['page_name'] = "Edit BOQ";

        return view('boq/edit', $data);
    }
    
    public function update($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        // Verify BOQ ownership
        $boq = $this->boqModel
            ->where('tenant_id', $tenantId)
            ->where('type', 'BOQ')
            ->find($id);

        if (!$boq) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'BOQ record not found.'
            ]);
        }

        // Read submitted data
        $data = $this->request->getJSON(true);

        $boqData = [];

        foreach ($data as $field) {
            $boqData[$field['name']] = $field['value'];
        }

        // Validate category
        if (!$this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($boqData['category'] ?? 0)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid category selected.'
            ]);
        }

        // Validate unit
        if (!$this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($boqData['unit'] ?? 0)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid unit selected.'
            ]);
        }

        // Validate optional brand
        $brandId = !empty($boqData['brand']) ? $boqData['brand'] : 0;

        if ($brandId != 0 && !$this->brandModel
            ->where('tenant_id', $tenantId)
            ->find($brandId)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid brand selected.'
            ]);
        }

        // Validate optional model
        $modelId = !empty($boqData['model']) ? $boqData['model'] : 0;

        if ($modelId != 0 && !$this->modelModel
            ->where('tenant_id', $tenantId)
            ->find($modelId)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid model selected.'
            ]);
        }

        // Update BOQ
        $this->boqModel->update($id, [
            'name'           => $boqData['name'] ?? '',
            'description'    => $boqData['description'] ?? '',
            'sku'            => $boqData['sku'] ?? '',
            'category_id'    => $boqData['category'],
            'unit_id'        => $boqData['unit'],
            'brand_id'       => $brandId,
            'model_id'       => $modelId,
            'components'     => $boqData['components'] ?? '',
            'type'           => 'BOQ',
            'component_cols' => $boqData['component_cols'] ?? 0,
            'tenant_id'      => $tenantId
        ]);

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    
    public function delete($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        // Verify BOQ ownership
        $boq = $this->boqModel
            ->where('tenant_id', $tenantId)
            ->where('type', 'BOQ')
            ->find($id);

        if (!$boq) {
            return redirect()->to('/boq')
                ->with('error', 'BOQ record not found.');
        }

        // Delete only the BOQ belonging to the active tenant
        $this->boqModel->delete($id);

        return redirect()->to('/boq')
            ->with('success', 'BOQ deleted successfully.');
    }

    
    public function search()
    {
        return redirect()->to(base_url('/boq?search=' . $this->request->getVar('search')));
    }

        
    public function fetchItems()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getGet('search');

        $builder = $this->itemModel
            ->select('id, description AS text')
            ->where('tenant_id', $tenantId)
            ->groupStart()
                ->where('type !=', 'BOQ')
                ->orWhere('type', null)
            ->groupEnd();

        if (!empty($search)) {
            $builder->like('name', $search)
                    ->orLike('description', $search);
        }

        $data = $builder->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }
    
    public function fetchItems2()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getGet('search');

        $builder = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->groupStart()
                ->where('type !=', 'BOQ')
                ->orWhere('type', null)
            ->groupEnd();

        if (!empty($search)) {
            $builder->like('name', $search)
                    ->orLike('description', $search);
        }

        $data = $builder->findAll();

        return $this->response->setJSON($data);
    }

    
    public function fetchItems3()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getGet('search');

        $builder = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->groupStart()
                ->where('type !=', 'BOQ')
                ->orWhere('type', null)
            ->groupEnd();

        if (!empty($search)) {
            $builder->like('name', $search)
                    ->orLike('description', $search);
        }

        $items = $builder->findAll();

        foreach ($items as $key => $item) {

            $items[$key]['category'] = $this->categoryModel
                ->where('tenant_id', $tenantId)
                ->find($item['category_id']);

            $items[$key]['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($item['unit_id']);
        }

        return $this->response->setJSON($items);
    }


    
    public function fetchItems4()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $id = $this->request->getVar('item_id');

        $data = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->groupStart()
                ->where('type !=', 'BOQ')
                ->orWhere('type', null)
            ->groupEnd()
            ->find($id);

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Item not found.'
            ]);
        }

        $data['category'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($data['category_id']);

        $data['unit'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($data['unit_id']);

        return $this->response->setJSON($data);
    }

    public function fetchItems5()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getVar('search');

        $builder = $this->itemModel
            ->select('id, description AS text')
            ->where('tenant_id', $tenantId)
            ->groupStart()
                ->where('type !=', 'BOQ')
                ->orWhere('type', null)
            ->groupEnd();

        if ($search) {
            $builder->like('description', $search);
        }

        $data = $builder
            ->orderBy('description', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }   
}
