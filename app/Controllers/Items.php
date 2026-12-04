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

    public function __construct()
    {
        $this->itemModel = new itemModel();
        $this->categoryModel = new categoryModel();
        $this->unitModel = new UnitModel();
        $this->brandModel = new brandModel();
        $this->modelModel = new modelModel();
        $this->inventoryModel = new inventoryModel();
        // $this->warehouseModel = new warehouseModel();
    }

    public function index()
    {
        $data['title'] = 'Item List';
            
        // Load Item Model
        $model = new ItemModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;


        

        // Paginate results, passing search term as filter
        $data['items'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['category'] = $this->categoryModel->find($value['category_id']);
            $data['items'][$key]['unit'] = $this->unitModel->find($value['unit_id']);
            $data['items'][$key]['brand'] = $this->brandModel->find($value['brand_id']);
            $data['items'][$key]['model'] = $this->modelModel->find($value['model_id']);
        }

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Item';
        
        $data['page'] = $page;
        $data['search'] = $searchTerm;

        
        // Return the view with the data
        return view('items/index', $data);
    }

    public function create($page='',$search='')
    {
        $data['title'] = 'Add Item';
        $data['page_name'] = 'Item';
        $data['categories'] = $this->categoryModel
            ->orderBy('name', 'ASC')
            ->findAll();
        $data['units'] = $this->unitModel
            ->orderBy('name', 'ASC')
            ->findAll();

        // $searchTerm = $this->request->getGet('search') ?? '';
        // $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $search;

        $data['brands'] = $this->brandModel
            ->orderBy('name', 'ASC')
            ->findAll();
        $data['models'] = $this->modelModel->findAll();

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
       
        $exists = $this->itemModel->where(['description'=>$this->request->getPost('description')])->countAllResults() > 0;

        if ($exists) {     
            
            // return $this->response->setJSON(['status' => 'error','msg'=>'Document no. and revision no. is already in used! Please select a unique one.']);
            return redirect()->to(base_url('/items'))->with('error', 'Failed to save. Item already exists!');
        } else {

            $this->itemModel->save([
                'name' => $this->request->getPost('name'),          
                'description' => $this->request->getPost('description'),
                'sku' => $this->request->getPost('sku'),
                'category_id' => (int) $this->request->getPost('category'),
                'unit_id' => (int) $this->request->getPost('unit'),
                'model_id' => (int) $this->request->getPost('model'),
                'brand_id' => (int) $this->request->getPost('brand'),
                
                
                // 'brand' => (float) $this->request->getPost('brand'),
                // 'model' => (float) $this->request->getPost('model'),

            ]);

            //create entry to stock_cards table
            $id = $this->itemModel->getInsertID();
            generate([],[
                0=>['id'=>$id,'description'=>$this->request->getPost('description')]
            ]);

            $search = $this->request->getPost('search') ?? '';
            $page = $this->request->getPost('page') ?? 1;

            return redirect()->to(base_url('/items/?page='.$page.'&search='.$search))->with('success', 'Item added successfully');
        }
    }    

    public function edit($id,$page,$search='')
    {
        $data['title'] = 'Edit Item';
        $data['item'] = $this->itemModel->find($id);
        $data['categories'] = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        $data['units'] = $this->unitModel->orderBy('name', 'ASC')->findAll();
        $data['brands'] = $this->brandModel->orderBy('name', 'ASC')->findAll();
        $data['models'] = $this->modelModel->findAll();
        $data['page_name'] = 'Item';
        
        $data['page'] = $page;
        $data['search'] = $search;

        return view('items/edit', $data);
    }

    public function move($id,$page,$search='')
    {
        $res = $this->itemModel->update($id,
            ['type'=>'BOQ']
        );
        
        if ($res){
            return $this->response->setJSON(['status' => 'success']);
        }else{
            return $this->response->setJSON(['status' => 'error']);
        }
    }

    public function update($id)
    {

        // $page = $this->request->getPost('page');
        $this->itemModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description'),
            'sku' => $this->request->getPost('sku'),
            'category_id' => $this->request->getPost('category'),
            'unit_id' => $this->request->getPost('unit'),

            'brand_id' => $this->request->getPost('brand'),
            'model_id' => $this->request->getPost('model'),

                    

            // 'unit_price' => $this->request->getPost('unit_price'),
            // 'selling_price' => $this->request->getPost('selling_price'),
            // 'discount' => $this->request->getPost('discount'),
            // 'vat' => $this->request->getPost('vat')?12:0,
            
        ]);

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        return redirect()->to(base_url('/items?page='.$page.'&search='.$search))->with('success', 'Item updated successfully');
    }

    public function delete($id,$page,$search="")
    {
        if ($search==""){
            $search = $this->request->getGet('search') ?? "";
        }

        $this->itemModel->delete($id);
        return redirect()->to(base_url('/items?page='.$page.'&search='.$search))->with('success', 'Item deleted successfully');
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
        $search = $this->request->getVar('search');
        $itemModel = new itemModel();

        if ($search) {
            $data = $itemModel->like('name', $search)->orderBy('name', 'ASC')->findAll();
        } else {
            $data = $itemModel->orderBy('name', 'ASC')->findAll();
        }
        // Return JSON
        return $this->response->setJSON($data);
    }

    public function fetchItems3()
    {
        $search = $this->request->getVar('search');
        $itemModel = new itemModel();

        if ($search) {
            $data = $itemModel->like('name', $search)->orderBy('name', 'ASC')->findAll();
        } else {
            $data = $itemModel->orderBy('name', 'ASC')->findAll();
        }

        foreach ($data as $key => $value) {
            $data[$key]['category'] = $this->categoryModel->find($value['category_id']);
            $data[$key]['unit'] = $this->unitModel->find($value['unit_id']);

        }

        // Return JSON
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
