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
        $data['title'] = 'BOQ List';
       
        // Load Item Model
        $model = new BoqModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['boq'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['boq'] as $key => $value) {
            $data['boq'][$key]['category'] = $this->categoryModel->find($value['category_id']);
            $data['boq'][$key]['unit'] = $this->unitModel->find($value['unit_id']);
            $data['boq'][$key]['brand'] = $this->brandModel->find($value['brand_id']);
            $data['boq'][$key]['model'] = $this->modelModel->find($value['model_id']);
        }

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'BOQ';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        $data['search'] = $searchTerm;
        
        // Return the view with the data
        return view('boq/index', $data);
    }

    public function getOptions()
    {
        $model = new UnitModel();

        $data = $model->findAll();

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
        $data['title'] = 'Add BOQ';
        $data['page_name'] = 'BOQ';
        $data['categories'] = $this->categoryModel->findAll();
        $data['units'] = $this->unitModel->findAll();
        $data['brands'] = $this->brandModel->findAll();
        $data['models'] = $this->modelModel->findAll();

        return view('boq/create', $data);
    }

    //  public function inventory($warehouse_id,$product_id)
    // {
    //     $data['title'] = 'Item Beginning Inventory';
    //     $data['page_name'] = 'Beginning Inventory';
    //     $data['inventory'] = $this->inventoryModel->search_2("warehouse_id",$warehouse_id,"product_id",$product_id);
    //     $data['inventory']['product'] = $this->itemModel->find($product_id);
    //     $data['inventory']['warehouse'] = $this->warehouseModel->find($warehouse_id);
    //     $data['products'] = $this->itemModel->findAll();
    //     $data['warehouse_id'] = session()->get('warehouse_logged_in');

    //     // echo '<pre><label style="font-size:10px;">';
    //     // print_r($data['inventory']);
    //     // echo '</label></pre>';
    //     // die();

    //     // $data['units'] = $this->unitModel->findAll();
    //     // $data['brands'] = $this->brandModel->findAll();
    //     // $data['models'] = $this->modelModel->findAll();

    //     return view('inventories/create', $data);
    // }

    // public function inventory_store()
    // {
    //     // echo '<pre><label style="font-size:10px;">';
    //     // var_dump($this->request->getPost()); die();
    //     // echo '</label></pre>';

    //     $this->inventoryModel->save([
    //         'warehouse_id' => $this->request->getPost('warehouse_id'),          
    //         'product_id' => $this->request->getPost('product_id'),
    //         'movement_type' => $this->request->getPost('movement_type'),
    //         'reference' => $this->request->getPost('reference'),
    //         'quantity' => (int) $this->request->getPost('quantity'),
    //         'critical_level' => (int) $this->request->getPost('critical_level'),
            

    //     ]);

    //     return redirect()->to(base_url('/products'))->with('success', 'Product beginning inventory added successfully');
    // }  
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
        
        $data=  $this->request->getJSON(); 
        $this->boqModel->save([
            'name' => $this->getValueByName($data, 'name'),          
            'description' => $this->getValueByName($data, 'description'),
            'sku' => $this->getValueByName($data, 'sku'),
            'category_id' => (int) $this->getValueByName($data, 'category'),
            'unit_id' => (int) $this->getValueByName($data, 'unit'),
            'model_id' => (int) $this->getValueByName($data, 'model'),
            'brand_id' => (int) $this->getValueByName($data, 'brand'),
            'components' => $this->getValueByName($data, 'components'),
            'type'=>'BOQ',
            'component_cols'=>$this->getValueByName($data, 'component_cols'),
        ]);
        
        return $this->response->setJSON(['status' => 'success']);
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit BOQ';
        $data['boq'] = $this->itemModel->find($id);
        $data['categories'] = $this->categoryModel->findAll();
        $data['units'] = $this->unitModel->findAll();
        $data['brands'] = $this->brandModel->findAll();
        $data['models'] = $this->modelModel->findAll();
        $data['page_name'] = 'BOQ';

        return view('boq/edit', $data);
    }

    public function update($id)
    {
        
        
        $data=  $this->request->getJSON();
        
        $this->boqModel->update($id, [
            'name' => $this->getValueByName($data, 'name'),          
            'description' => $this->getValueByName($data, 'description'),
            'sku' => $this->getValueByName($data, 'sku'),
            'category_id' => (int) $this->getValueByName($data, 'category'),
            'unit_id' => (int) $this->getValueByName($data, 'unit'),
            'model_id' => (int) $this->getValueByName($data, 'model'),
            'brand_id' => (int) $this->getValueByName($data, 'brand'),
            'components' => $this->getValueByName($data, 'components'),
            'type'=>'BOQ',
            'component_cols'=>$this->getValueByName($data, 'component_cols'),
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->itemModel->delete($id);
        return redirect()->to(base_url('/boq'))->with('success', 'Item deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/boq?search=' . $this->request->getVar('search')));
    }

    public function fetchItems()
    {
        $search = $this->request->getVar('search');
        
        if ($search) {
            $data = $this->itemModel
            ->select('id, description as text')
            ->like('name', $search)
            ->orderBy('name', 'ASC')
            ->findAll();
        } else {
            $data = $this->itemModel
            ->select('id, description as text')
            ->orderBy('name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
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

    public function fetchItems4()
    {
        $id = $this->request->getVar('item_id');       
        $data = $this->itemModel->find($id);
        
        $data['category'] = $this->categoryModel->find(@$data['category_id']);
        $data['unit'] = $this->unitModel->find(@$data['unit_id']);

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function fetchItems5()
    {
        $search = $this->request->getVar('search');
        
        if ($search) {
            $data = $this->itemModel
            ->select('id, description as text')
            ->like('description', $search)
            ->orderBy('description', 'ASC')
            ->findAll();
        } else {
            $data = $this->itemModel
            ->select('id, description as text')
            ->orderBy('description', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }
}
