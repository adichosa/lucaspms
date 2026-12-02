<?php

namespace App\Controllers;

use App\Models\brandModel;
use CodeIgniter\Controller;
use Config\Database;

class Brands extends Controller
{
    protected $brandModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->brandModel = new brandModel();
    }

    public function index()
    {
        $data['title'] = 'Brands List';
       

        // Load Customer Model
        $model = new brandModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['brands'] = $model->search($searchTerm)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Brand';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('brands/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Brand';
        $data['page_name'] = 'Brand';

        return view('brands/create', $data);
    }

    public function store()
    {
        $this->brandModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/brands'))->with('success', 'Brand added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit Brand';
        $data['brand'] = $this->brandModel->find($id);
        $data['page_name'] = 'Brand';
        
        return view('brands/edit', $data);
    }

    public function update($id)
    {
        $this->brandModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/brands'))->with('success', 'Brand updated successfully');
    }

    public function delete($id)
    {
        $this->brandModel->delete($id);
        return redirect()->to(base_url('/brands'))->with('success', 'Brand deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/brands?search=' . $this->request->getVar('search')));
    }
}
