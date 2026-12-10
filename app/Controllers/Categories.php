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
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/'))
                ->with('error', 'Invalid tenant context.');
        }

        $data['title'] = 'Categories List';

        $searchTerm = $this->request->getGet('search') ?? '';

        $data['categories'] = $this->categoryModel
            ->search($searchTerm, $tenantId)
            ->paginate(10);

        $data['pager'] = $this->categoryModel->pager;
        $data['page_name'] = 'Category';
        $data['page'] = $this->request->getGet('page') ?? 1;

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
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid tenant context.');
        }

        $this->categoryModel->save([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'tenant_id'   => $tenantId
        ]);

        return redirect()->to(base_url('/categories'))
            ->with('success', 'Category added successfully');
    } 

    public function edit($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Invalid tenant context.');
        }

        $category = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$category) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Category not found.');
        }

        $data['title'] = 'Edit Category';
        $data['category'] = $category;
        $data['page_name'] = 'Category';

        return view('categories/edit', $data);
    }

    public function update($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Invalid tenant context.');
        }

        $category = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$category) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Category not found.');
        }

        $this->categoryModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(base_url('/categories'))
            ->with('success', 'Category updated successfully');
    }

    public function delete($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Invalid tenant context.');
        }

        // Verify category ownership.
        $category = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$category) {
            return redirect()->to(base_url('/categories'))
                ->with('error', 'Category not found.');
        }

        // Check whether this category is being used by any item.
        $itemModel = model(\App\Models\itemModel::class);

        $categoryInUse = $itemModel
            ->where('tenant_id', $tenantId)
            ->where('category_id', $id)
            ->countAllResults() > 0;

        if ($categoryInUse) {
            return redirect()->to(base_url('/categories'))
                ->with(
                    'error',
                    'Cannot delete this category because it is currently being used by one or more items.'
                );
        }

        // Safe to delete.
        $this->categoryModel->delete($id);

        return redirect()->to(base_url('/categories'))
            ->with('success', 'Category deleted successfully');
    }

    public function search()
    {
        return redirect()->to(base_url('/categories?search=' . $this->request->getVar('search')));
    }

    public function fetchCategories()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'results' => [],
                'message' => 'Invalid tenant context.'
            ]);
        }

        $search = $this->request->getGet('search');

        $builder = $this->categoryModel
            ->select('id, name as text')
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }
}
