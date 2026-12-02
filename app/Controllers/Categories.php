<?php

namespace App\Controllers;

use App\Models\categoryModel;
use CodeIgniter\Controller;
use Config\Database;

class Categories extends Controller
{
    protected $categoryModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->categoryModel = new categoryModel();
    }

    public function index()
    {
        $data['title'] = 'Categories List';
       

        // Load Customer Model
        $model = new categoryModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['categories'] = $model->search($searchTerm)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Category';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        // Return the view with the data
        return view('categories/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Category';
        $data['page_name'] = 'Category';

        return view('categories/create', $data);
    }

    public function store()
    {
        $this->categoryModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/categories'))->with('success', 'Category added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit Category';
        $data['category'] = $this->categoryModel->find($id);
        $data['page_name'] = 'Category';

        return view('categories/edit', $data);
    }

    public function update($id)
    {
        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/categories'))->with('success', 'Category updated successfully');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to(base_url('/categories'))->with('success', 'Category deleted successfully');
    }

    public function search()
    {
        return redirect()->to(base_url('/categories?search=' . $this->request->getVar('search')));
    }

     public function fetchCategories()
    {
        $search = $this->request->getVar('search');
        
        if ($search) {
            $data = $this->categoryModel
            ->select('id, name as text')
            ->like('name', $search)
            ->orderBy('name', 'ASC')
            ->findAll();
        } else {
            $data = $this->categoryModel
            ->select('id, name as text')
            ->orderBy('name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }
}
