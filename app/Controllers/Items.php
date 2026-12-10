<?php

namespace App\Controllers;

use App\Models\itemModel;
use App\Models\categoryModel;
use App\Models\UnitModel;
use App\Models\brandModel;
use App\Models\modelModel;
use App\Models\inventoryModel;
use App\Models\warehouseModel;
use CodeIgniter\Controller;
use Config\Database;

class Items extends Controller
{
    protected $itemModel;
    protected $categoryModel;
    protected $unitModel;
    protected $brandModel;
    protected $modelModel;
    protected $inventoryModel;
    protected $warehouseModel;
    protected $helpers = ['form', 'url'];

    protected $db;

    public function __construct()
    {
        $this->itemModel = new itemModel();
        $this->categoryModel = new categoryModel();
        $this->unitModel = new UnitModel();
        $this->brandModel = new brandModel();
        $this->modelModel = new modelModel();
        $this->inventoryModel = new inventoryModel();
        // $this->warehouseModel = new warehouseModel();

        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/'))
                ->with('error', 'Invalid tenant context.');
        }

        $data['title'] = 'Item List';

        $searchTerm = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;

        $data['items'] = $this->itemModel
            ->search($searchTerm, $tenantId)
            ->paginate(10);

        foreach ($data['items'] as $key => $value) {

            $data['items'][$key]['category'] = $this->categoryModel
                ->where('tenant_id', $tenantId)
                ->find($value['category_id']);

            $data['items'][$key]['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($value['unit_id']);

            $data['items'][$key]['brand'] = $this->brandModel
                ->find($value['brand_id']);

            $data['items'][$key]['model'] = $this->modelModel
                ->find($value['model_id']);
        }

        $data['pager'] = $this->itemModel->pager;
        $data['page_name'] = 'Item';
        $data['page'] = $page;
        $data['search'] = $searchTerm;

        return view('items/index', $data);
    }

    public function create($page = '', $search = '')
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/'))
                ->with('error', 'Invalid tenant context.');
        }

        $data['title'] = 'Add Item';

        $data['categories'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['units'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['brands'] = $this->brandModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['models'] = $this->modelModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['page'] = $page;
        $data['search'] = $search;
        $data['page_name'] = 'Item';

        return view('items/create', $data);
    }

     public function inventory($warehouse_id,$product_id)
    {
        $data['title'] = 'Item Beginning Inventory';
        $data['page_name'] = 'Beginning Inventory';
        $data['inventory'] = $this->inventoryModel->search_2("warehouse_id",$warehouse_id,"product_id",$product_id);
        $data['inventory']['product'] = $this->itemModel->find($product_id);
        $data['inventory']['warehouse'] = $this->warehouseModel->find($warehouse_id);
        $data['products'] = $this->itemModel->findAll();
        $data['warehouse_id'] = session()->get('warehouse_logged_in');

        // echo '<pre><label style="font-size:10px;">';
        // print_r($data['inventory']);
        // echo '</label></pre>';
        // die();

        // $data['units'] = $this->unitModel->findAll();
        // $data['brands'] = $this->brandModel->findAll();
        // $data['models'] = $this->modelModel->findAll();

        return view('inventories/create', $data);
    }

    public function inventory_store()
    {
        // echo '<pre><label style="font-size:10px;">';
        // var_dump($this->request->getPost()); die();
        // echo '</label></pre>';

        $this->inventoryModel->save([
            'warehouse_id' => $this->request->getPost('warehouse_id'),          
            'product_id' => $this->request->getPost('product_id'),
            'movement_type' => $this->request->getPost('movement_type'),
            'reference' => $this->request->getPost('reference'),
            'quantity' => (int) $this->request->getPost('quantity'),
            'critical_level' => (int) $this->request->getPost('critical_level'),
            

        ]);

        return redirect()->to(base_url('/products'))->with('success', 'Product beginning inventory added successfully');
    }  

    
    public function store()
    {
        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        $redirectUrl = base_url('/items/?page=' . $page . '&search=' . urlencode($search));

        if ($tenantId <= 0) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Invalid tenant context.');
        }

        // Get submitted values
        $description = trim($this->request->getPost('description') ?? '');
        $categoryId = (int) $this->request->getPost('category');
        $unitId = (int) $this->request->getPost('unit');
        $modelId = (int) $this->request->getPost('model');
        $brandId = (int) $this->request->getPost('brand');

        // Check duplicate description within the current tenant only
        $exists = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->where('description', $description)
            ->countAllResults() > 0;

        if ($exists) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Failed to save. Item already exists!');
        }

        // Validate category ownership
        $category = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($categoryId);

        // Validate unit ownership
        $unit = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($unitId);

        if (!$category || !$unit) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Invalid category or unit selection.');
        }

        // Validate optional brand ownership
        if ($brandId > 0) {
            $brand = $this->brandModel
                ->where('tenant_id', $tenantId)
                ->find($brandId);

            if (!$brand) {
                return redirect()->to($redirectUrl)
                    ->with('error', 'Invalid brand selection.');
            }
        }

        // Validate optional model ownership
        if ($modelId > 0) {
            $model = $this->modelModel
                ->where('tenant_id', $tenantId)
                ->find($modelId);

            if (!$model) {
                return redirect()->to($redirectUrl)
                    ->with('error', 'Invalid model selection.');
            }
        }

        // Save item
        $saved = $this->itemModel->insert([
            'name' => $this->request->getPost('name'),
            'description' => $description,
            'sku' => $this->request->getPost('sku'),
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'model_id' => $modelId,
            'brand_id' => $brandId,
            'tenant_id' => $tenantId
        ]);

        if (!$saved) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Failed to save item.');
        }

        // Create entry to stock_cards table
        $id = $this->itemModel->getInsertID();

        generate([], [
            0 => [
                'id' => $id,
                'description' => $description
            ]
        ]);

        return redirect()->to($redirectUrl)
            ->with('success', 'Item added successfully');
    }
        

    
    public function edit($id, $page, $search = '')
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/items'))
                ->with('error', 'Invalid tenant context.');
        }

        // Retrieve item belonging to the active tenant
        $item = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$item) {
            return redirect()->to(base_url('/items'))
                ->with('error', 'Item not found or access denied.');
        }

        $data['title'] = 'Edit Item';
        $data['item'] = $item;

        $data['categories'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['units'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['brands'] = $this->brandModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['models'] = $this->modelModel
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data['page_name'] = 'Item';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('items/edit', $data);
    }


    
    public function move($id, $page, $search = '')
    {
        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant context.'
            ]);
        }

        // Verify item ownership
        $item = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$item) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Item not found or access denied.'
            ]);
        }

        // Move item to BOQ
        $res = $this->itemModel->update($id, [
            'type' => 'BOQ'
        ]);

        if ($res) {
            return $this->response->setJSON([
                'status' => 'success'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error'
        ]);
    }


    
    public function update($id)
    {
        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        $redirectUrl = base_url(
            '/items?page=' . $page . '&search=' . urlencode($search)
        );

        if ($tenantId <= 0) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Invalid tenant context.');
        }

        // Verify item ownership
        $item = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$item) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Item not found or access denied.');
        }

        // Get submitted values
        $categoryId = (int) $this->request->getPost('category');
        $unitId = (int) $this->request->getPost('unit');
        $brandId = (int) $this->request->getPost('brand');
        $modelId = (int) $this->request->getPost('model');

        // Validate category
        $category = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($categoryId);

        // Validate unit
        $unit = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($unitId);

        if (!$category || !$unit) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid category or unit selection.');
        }

        // Validate optional brand
        if ($brandId > 0) {
            $brand = $this->brandModel
                ->where('tenant_id', $tenantId)
                ->find($brandId);

            if (!$brand) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid brand selection.');
            }
        }

        // Validate optional model
        if ($modelId > 0) {
            $model = $this->modelModel
                ->where('tenant_id', $tenantId)
                ->find($modelId);

            if (!$model) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid model selection.');
            }
        }

        // Update only the verified tenant-owned item
        $updated = $this->itemModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'sku' => $this->request->getPost('sku'),
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'brand_id' => $brandId,
            'model_id' => $modelId
        ]);

        if (!$updated) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Failed to update item.');
        }

        return redirect()->to($redirectUrl)
            ->with('success', 'Item updated successfully');
    }


    
    public function delete($id, $page, $search = "")
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($search == "") {
            $search = $this->request->getGet('search') ?? "";
        }

        $redirectUrl = base_url(
            '/items?page=' . $page . '&search=' . urlencode($search)
        );

        if ($tenantId <= 0) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Invalid tenant context.');
        }

        // Verify item ownership
        $item = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$item) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Item not found or access denied.');
        }

        // Check active transaction dependencies
        $dependencies = [
            'JO details' => $this->db->table('jo_detail'),
            'Manual details' => $this->db->table('manual_detail'),
            'PO details' => $this->db->table('po_detail'),
            'Project materials' => $this->db->table('project_materials'),
            'RIR details' => $this->db->table('rir_detail'),
            'RS details' => $this->db->table('rs_detail'),
            'Stock cards' => $this->db->table('stock_cards'),
            'WRS details' => $this->db->table('wrs_detail')
        ];

        foreach ($dependencies as $label => $builder) {
            $exists = $builder
                ->where('item_id', $id)
                ->where('tenant_id', $tenantId)
                ->countAllResults() > 0;

            if ($exists) {
                return redirect()->to($redirectUrl)
                    ->with(
                        'error',
                        'Cannot delete item. It is already used in ' . $label . '.'
                    );
            }
        }

        // Delete only the verified tenant-owned item
        if (!$this->itemModel->delete($id)) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Failed to delete item.');
        }

        return redirect()->to($redirectUrl)
            ->with('success', 'Item deleted successfully');
    }
 
    
    public function search()
    {
        return redirect()->to(base_url('/items?search=' . $this->request->getVar('search')));
    }

    // public function fetchItems()
    // {
    //     $search = $this->request->getVar('search');
        
    //     if ($search) {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //         ->like('name', $search)
    //         ->orLike('description', $search)
    //         ->orderBy('name', 'ASC')
    //         ->findAll();
    //     } else {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //         ->orderBy('name', 'ASC')
    //         ->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON(['results'=>$data]);
    // }

    public function fetchItems()
    {
        $search = $this->request->getVar('search');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'results' => [],
                'error' => 'Please select a tenant first.'
            ]);
        }

        // Restrict results to the active tenant
        $builder = $this->itemModel
            ->select('id, description as text')
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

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

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $search = $this->request->getVar('search');

        $itemModel = new \App\Models\ItemModel();

        $builder = $itemModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }
    
    public function fetchItems3()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $search = $this->request->getVar('search');

        $itemModel = new \App\Models\ItemModel();

        $builder = $itemModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        foreach ($data as $key => $value) {

            $data[$key]['category'] = $this->categoryModel
                ->where('tenant_id', $tenantId)
                ->find($value['category_id']);

            $data[$key]['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($value['unit_id']);
        }

        return $this->response->setJSON($data);
    }


    // public function fetchItems4()
    // {
    //     $id = $this->request->getVar('item_id');       
    //     $data = $this->itemModel->find($id);
        
    //     $data['category'] = $this->categoryModel->find(@$data['category_id']);
    //     $data['unit'] = $this->unitModel->find(@$data['unit_id']);

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }


    public function fetchItems4()
    {
        $id = (int) $this->request->getVar('item_id');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || $id <= 0) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'error' => 'Invalid tenant or item.'
                ]);
        }

        // Get item belonging to the active tenant
        $data = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$data) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'error' => 'Item not found.'
                ]);
        }

        // Get tenant-owned category
        $data['category'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($data['category_id']);

        // Get tenant-owned unit
        $data['unit'] = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($data['unit_id']);

        return $this->response->setJSON($data);
    }


    // public function fetchItems5()
    // {
    //     $search = $this->request->getVar('search');        
        
    //     if ($search) {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //             // ->groupStart()
    //             //     ->where('type!=', 'BOQ')
    //             //     ->orWhere('type',NULL) 
    //             // ->groupEnd()    
    //             ->groupStart()
    //                 ->like('description', $search)
    //                 ->orLike('name', $search)
    //             ->groupEnd()             
    //         ->orderBy('description', 'ASC')
    //         ->findAll();
    //     } else {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //         // ->groupStart()
    //         //         ->where('type!=', 'BOQ')
    //         //         ->orWhere('type',NULL) 
    //         //     ->groupEnd()                
    //         ->orderBy('description', 'ASC')
    //         ->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON(['results'=>$data]);
    // }

    public function fetchItems5()
    {
        $search = $this->request->getVar('search');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'results' => [],
                'error' => 'Please select a tenant first.'
            ]);
        }

        // Always restrict items to the active tenant
        $builder = $this->itemModel
            ->select('id, description as text')
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('description', $search)
                ->orLike('name', $search)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('description', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }

    // public function fetchItems6()
    // {
    //     $search = $this->request->getVar('search');
                
    //     if ($search) {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //             // ->groupStart()
    //                 // ->where('type', 'BOQ')
    //                 // ->orWhere('type',NULL) 
    //             // ->groupEnd()    
    //             ->groupStart()
    //                 ->like('description', $search)
    //                 ->orLike('name', $search)
    //             ->groupEnd()             
    //         ->orderBy('description', 'ASC')
    //         ->findAll();
    //     } else {
    //         $data = $this->itemModel
    //         ->select('id, description as text')
    //         // ->groupStart()
    //                 // ->where('type', 'BOQ')
    //                 // ->orWhere('type',NULL) 
    //             // ->groupEnd()                
    //         ->orderBy('description', 'ASC')
    //         ->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON(['results'=>$data]);
    // }

    public function fetchItems6()
    {
        $search = $this->request->getVar('search');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'results' => [],
                'error' => 'Please select a tenant first.'
            ]);
        }

        // Restrict items to the active tenant
        $builder = $this->itemModel
            ->select('id, description as text')
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('description', $search)
                ->orLike('name', $search)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('description', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }
}
