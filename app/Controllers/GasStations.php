<?php

namespace App\Controllers;

use App\Models\gasstationModel;
use CodeIgniter\Controller;
use Config\Database;

class GasStations extends Controller
{
    protected $gasstationModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->gasstationModel = new gasstationModel();
    }

    public function index()
    {
        $data['title'] = 'Gas Stations List';
       

        // Load Customer Model
        $model = new gasstationModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['gasstations'] = $model->search($searchTerm)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Gas Station';

        // Return the view with the data
        return view('gas-stations/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Gas Station';
        $data['page_name'] = 'Gas Station';

        return view('gas-stations/create', $data);
    }

    public function store()
    {
        $this->gasstationModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit Gas Station';
        $data['gasstation'] = $this->gasstationModel->find($id);
        $data['page_name'] = 'Gas Station';
        
        return view('gas-stations/edit', $data);
    }

    public function update($id)
    {
        $this->gasstationModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station updated successfully');
    }

    public function delete($id)
    {
        $this->gasstationModel->delete($id);
        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/gas-stations?search=' . $this->request->getVar('search')));
    }

    public function getGasStations()
    {
        $search = $this->request->getVar('search');
        $gasstationModel = new gasstationModel();

        if ($search) {
            $data = $gasstationModel           
            ->like('name', $search)
            ->findAll();
        } else {
            $data = $gasstationModel         
            ->orderBy('name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
